<?php
namespace App\Http\Controllers\Customer\LostStolen;
use App\Http\Controllers\Controller;
use App\Models\IncidentReport; use App\Models\OriginCertificate;
use Illuminate\Http\Request;
class IncidentReportController extends Controller {
    public function index(Request $request) {
        $reports = IncidentReport::where('reporter_id',auth()->id())
            ->with('originCertificate','attachments')->latest()->paginate(10);
        foreach ($reports as $r) $r->logAccess(auth()->user(),'view_own');
        return view('customer.lost-stolen.reports.index', compact('reports'));
    }
    public function create() {
        $certs = OriginCertificate::get();
        return view('customer.lost-stolen.reports.create', compact('certs'));
    }
    public function store(Request $request) {
        $d=$request->validate([
            'origin_certificate_id'=>'required|exists:origin_certificates,id',
            'incident_type'=>'required|in:lost,stolen',
            'incident_date'=>'required|date','incident_time'=>'required',
            'province'=>'required|string','city'=>'required|string',
            'exact_address'=>'required|string','incident_description'=>'required|string',
            'reporter_name'=>'required|string','reporter_phone'=>'required|string',
            'is_draft'=>'boolean',
        ]);
        $exists = IncidentReport::where('origin_certificate_id',$d['origin_certificate_id'])
            ->whereDate('incident_date',$d['incident_date'])
            ->whereNotIn('status',['closed','rejected'])->exists();
        if ($exists) return back()->withErrors('برای این کالا در همین تاریخ گزارش فعال ثبت شده است.')->withInput();
        $number = IncidentReport::generateReportNumber();
        $report = IncidentReport::create(array_merge($d,[
            'report_number'=>$number,'reporter_id'=>auth()->id(),
            'is_draft'=>$request->boolean('is_draft'),
            'status'=>$request->boolean('is_draft')?'draft':'pending_review',
        ]));
        return redirect()->route('customer.lost-stolen.reports.show',$report)->with('success','گزارش '.$number.' ثبت شد.');
    }
    public function show(IncidentReport $incidentReport) {
        if ($incidentReport->reporter_id!==auth()->id()) abort(403);
        $incidentReport->load('originCertificate','attachments','statusHistories','reviews','locations');
        $incidentReport->logAccess(auth()->user(),'view_own');
        return view('customer.lost-stolen.reports.show', compact('incidentReport'));
    }
}
