<?php
namespace App\Http\Controllers\Admin\LostStolen;
use App\Http\Controllers\Controller;
use App\Models\IncidentReport; use App\Models\OriginCertificate; use App\Models\User;
use App\Models\IncidentReportAttachment; use App\Models\IncidentReportNotification;
use App\Models\IncidentReportReview;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log; use Illuminate\Support\Facades\Storage;
class IncidentReportController extends Controller {
    public function index(Request $request) {
        $filter=$request->validate(['filter'=>'nullable|in:active,found,all'])['filter'] ?? 'active';
        $query = IncidentReport::with('originCertificate','reporter','attachments');
        if ($request->filled('search')) {
            $s=$request->search;
            $query->where(function($q)use($s){
                $q->where('report_number','like',"%{$s}%")
                  ->orWhere('incident_type','like',"%{$s}%")
                  ->orWhere('status','like',"%{$s}%")
                  ->orWhereHas('originCertificate',function($oq)use($s){
                    $oq->where('origin_id','like',"%{$s}%")->orWhere('serial','like',"%{$s}%");
                  });
            });
        }
        if ($request->filled('status')) {
            $query->where('status',$request->status);
        } elseif ($filter==='active') {
            $query->whereNotIn('status',['found','closed','rejected']);
        } elseif ($filter==='found') {
            $query->where('status','found');
        }
        if ($request->filled('incident_type')) $query->where('incident_type',$request->incident_type);
        $reports = $query->latest()->paginate(15)->withQueryString();
        foreach ($reports as $r) $r->logAccess(auth()->user(),'view');
        return view('admin.lost-stolen.reports.index', compact('reports','filter'));
    }
    public function create() {
        $certs = OriginCertificate::with('product')->get();
        return view('admin.lost-stolen.reports.create', compact('certs'));
    }
    public function store(Request $request) {
        $d=$request->validate([
            'origin_certificate_id'=>'required|exists:origin_certificates,id',
            'incident_type'=>'required|in:lost,stolen',
            'incident_date'=>'required|date',
            'incident_time'=>'required',
            'province'=>'required|string',
            'city'=>'required|string',
            'area'=>'nullable|string',
            'exact_address'=>'required|string',
            'incident_description'=>'required|string',
            'circumstances'=>'nullable|string',
            'last_seen_location'=>'nullable|string',
            'approximate_value'=>'nullable|numeric|min:0',
            'reporter_name'=>'required|string',
            'reporter_phone'=>'required|string',
            'police_station'=>'nullable|string',
            'police_report_number'=>'nullable|string',
            'additional_notes'=>'nullable|string',
            'is_draft'=>'boolean',
        ]);
        // Duplicate check: same origin + same incident date + not closed
        $exists = IncidentReport::where('origin_certificate_id',$d['origin_certificate_id'])
            ->where('incident_date',$d['incident_date'])
            ->whereNotIn('status',['closed','rejected'])
            ->exists();
        if ($exists) return back()->withErrors('برای این کالا در همین تاریخ گزارش فعال ثبت شده است.')->withInput();
        $number = IncidentReport::generateReportNumber();
        $report = IncidentReport::create(array_merge($d, [
            'report_number'=>$number,'reporter_id'=>auth()->id(),
            'is_draft'=>$request->boolean('is_draft'),
            'status'=>$request->boolean('is_draft')?'draft':'pending_review',
        ]));
        IncidentReportNotification::create([
            'incident_report_id'=>$report->id,'user_id'=>auth()->id(),
            'type'=>'new_report','title'=>'گزارش جدید ثبت شد',
            'message'=>'گزارش '.$number.' ثبت شد و در انتظار بررسی است.','channel'=>'panel'
        ]);
        Log::channel('stack')->info("Incident report created: {$number}",['report_id'=>$report->id,'user_id'=>auth()->id()]);
        return redirect()->route('admin.lost-stolen.reports.show',$report)->with('success','گزارش با شماره '.$number.' ثبت شد.');
    }
    public function show(IncidentReport $incidentReport) {
        $incidentReport->load('originCertificate.product','originCertificate.variant','reporter','attachments.uploader','statusHistories.changer','reviews.reviewer','locations','accessLogs.user');
        $incidentReport->logAccess(auth()->user(),'view');
        $canViewSensitive = auth()->user()->hasPermission('lost-stolen.view-sensitive');
        return view('admin.lost-stolen.reports.show', compact('incidentReport','canViewSensitive'));
    }
    public function edit(IncidentReport $incidentReport) {
        if ($incidentReport->status!=='draft' && !$incidentReport->reporter_id===auth()->id() && !auth()->user()->hasPermission('lost-stolen.edit-all')) {
            abort(403);
        }
        return view('admin.lost-stolen.reports.edit', compact('incidentReport'));
    }
    public function update(Request $request, IncidentReport $incidentReport) {
        $d=$request->validate([
            'incident_type'=>'sometimes|in:lost,stolen','incident_date'=>'sometimes|date',
            'incident_time'=>'sometimes','province'=>'sometimes|string','city'=>'sometimes|string',
            'area'=>'sometimes|string','exact_address'=>'sometimes|string',
            'incident_description'=>'sometimes|string','circumstances'=>'sometimes|string',
            'last_seen_location'=>'sometimes|string','approximate_value'=>'sometimes|numeric|min:0',
            'reporter_name'=>'sometimes|string','reporter_phone'=>'sometimes|string',
            'police_station'=>'sometimes|string','police_report_number'=>'sometimes|string',
            'additional_notes'=>'sometimes|string','is_draft'=>'boolean',
        ]);
        $incidentReport->update($d);
        return back()->with('success','گزارش بروزرسانی شد.');
    }
    public function destroy(IncidentReport $incidentReport) {
        if (!$incidentReport->reporter_id===auth()->id() && !auth()->user()->hasPermission('lost-stolen.edit-all')) abort(403);
        $incidentReport->delete();
        return redirect()->route('admin.lost-stolen.reports.index')->with('success','گزارش حذف شد.');
    }
    public function review(Request $request, IncidentReport $incidentReport) {
        abort_if(in_array($incidentReport->status,['found','delivered_to_verified_owner','closed','rejected'],true),409,'پروندهٔ بسته‌شده قابل بررسی مجدد نیست.');
        $request->validate(['result'=>'required|in:approved,rejected,needs_documents','comments'=>'nullable|string']);
        IncidentReportReview::create([
            'incident_report_id'=>$incidentReport->id,
            'reviewer_id'=>auth()->id(),'review_type'=>'internal','result'=>$request->result,
            'comments'=>$request->comments
        ]);
        if ($request->result==='approved') {
            $incidentReport->changeStatus('internal_approved',auth()->user(),$request->comments);
            IncidentReportNotification::create([
                'incident_report_id'=>$incidentReport->id,'user_id'=>$incidentReport->reporter_id,
                'type'=>'approved','title'=>'گزارش تأیید شد',
                'message'=>'گزارش '.$incidentReport->report_number.' تأیید Internal شد.','channel'=>'panel'
            ]);
        } elseif ($request->result==='rejected') {
            $incidentReport->changeStatus('rejected',auth()->user(),$request->comments);
            IncidentReportNotification::create([
                'incident_report_id'=>$incidentReport->id,'user_id'=>$incidentReport->reporter_id,
                'type'=>'rejected','title'=>'گزارش رد شد',
                'message'=>'گزارش '.$incidentReport->report_number.' رد شد.','channel'=>'panel'
            ]);
        } else {
            $incidentReport->changeStatus('needs_documents',auth()->user(),$request->comments);
            IncidentReportNotification::create([
                'incident_report_id'=>$incidentReport->id,'user_id'=>$incidentReport->reporter_id,
                'type'=>'needs_docs','title'=>'نیاز به تکمیل مدارک',
                'message'=>'گزارش '.$incidentReport->report_number.' به‌ماکمل‌سازی مدارک نیاز دارد.','channel'=>'panel'
            ]);
        }
        return back()->with('success','بررسی گزارش انجام شد.');
    }
    public function markFound(Request $request, IncidentReport $incidentReport) {
        $data=$request->validate(['reason'=>'nullable|string|max:1000']);
        abort_unless($incidentReport->canBeMarkedFound(),409,'وضعیت این گزارش قابل تغییر به «پیدا شده» نیست.');

        $reason=$data['reason'] ?? 'وضعیت کالا توسط مدیریت به‌روزرسانی شد.';
        $incidentReport->changeStatus('found',auth()->user(),$reason);
        $incidentReport->logAccess(auth()->user(),'mark_found',$reason);
        IncidentReportNotification::create([
            'incident_report_id'=>$incidentReport->id,
            'user_id'=>$incidentReport->reporter_id,
            'type'=>'found',
            'title'=>'وضعیت کالا به‌روزرسانی شد',
            'message'=>'وضعیت گزارش '.$incidentReport->report_number.' به «پیدا شده» تغییر کرد.',
            'channel'=>'panel',
        ]);

        return back()->with('success','گزارش به وضعیت «پیدا شده» تغییر کرد.');
    }
    public function dashboard(Request $request) {
        $stats = [
            'total_lost'=>IncidentReport::where('incident_type','lost')->count(),
            'total_stolen'=>IncidentReport::where('incident_type','stolen')->count(),
            'pending_review'=>IncidentReport::where('status','pending_review')->count(),
            'internal_approved'=>IncidentReport::where('status','internal_approved')->count(),
            'in_progress'=>IncidentReport::where('status','in_progress')->count(),
            'found'=>IncidentReport::where('status','found')->count(),
            'closed'=>IncidentReport::where('status','closed')->count(),
            'delivered'=>IncidentReport::where('status','delivered_to_verified_owner')->count(),
            'with_police_docs'=>IncidentReport::whereNotNull('police_report_number')->count(),
        ];
        $recent = IncidentReport::with('originCertificate','reporter')->latest()->limit(10)->get();
        foreach ($recent as $r) $r->logAccess(auth()->user(),'dashboard_view');
        return view('admin.lost-stolen.dashboard.index', compact('stats','recent'));
    }
}
