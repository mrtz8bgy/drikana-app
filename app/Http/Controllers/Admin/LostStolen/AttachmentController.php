<?php
namespace App\Http\Controllers\Admin\LostStolen;
use App\Http\Controllers\Controller;
use App\Models\IncidentReport; use App\Models\IncidentReportAttachment;
use App\Models\User; use Illuminate\Http\Request; use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class AttachmentController extends Controller {
    public function upload(Request $request, IncidentReport $report) {
        $request->validate([
            'files'=>'required|array|min:1|max:10',
            'files.*'=>'file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB
            'attachment_type'=>'required|in:police_report,complaint,judicial_report,product_photos,incident_scene_photos,invoice,certificate_photo,other',
        ]);
        $uploaded = [];
        foreach ($request->file('files') as $file) {
            $content = file_get_contents($file->getRealPath());
            $sha256 = hash('sha256', $content);
            $existing = IncidentReportAttachment::where('sha256_hash',$sha256)->first();
            if ($existing) continue;
            $storedName = 'lst_'.time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
            $path = Storage::putFileAs('private/lost-stolen/'.$report->id, $file, $storedName);
            IncidentReportAttachment::create([
                'incident_report_id'=>$report->id,'original_filename'=>$file->getClientOriginalName(),
                'stored_filename'=>$storedName,'mime_type'=>$file->getMimeType(),
                'file_path'=>$path,'file_size'=>$file->getSize(),'sha256_hash'=>$sha256,
                'uploaded_by'=>auth()->id(),'attachment_type'=>$request->attachment_type,
            ]);
            $uploaded[]=$file->getClientOriginalName();
        }
        Log::channel('stack')->info("Attachments uploaded for report {$report->report_number}",['report_id'=>$report->id,'files'=>$uploaded]);
        return back()->with('success','فایل‌ها بارگذاری شدند.');
    }
    public function download(IncidentReportAttachment $attachment) {
        $attachment->report->logAccess(auth()->user(),'download_attachment','file:'.$attachment->original_filename);
        if (!auth()->user()->hasPermission('lost-stolen.attachments.view') && $attachment->uploaded_by!==auth()->id()) {
            abort(403);
        }
        return Storage::download($attachment->file_path, $attachment->original_filename);
    }
    public function destroy(IncidentReportAttachment $attachment) {
        if (!$attachment->report->reporter_id===auth()->id() && !auth()->user()->hasPermission('lost-stolen.attachments.delete')) abort(403);
        if ($attachment->is_permanent_deletion_blocked && !$attachment->report->reviewed_by) {
            return back()->withErrors('حذف مستندات تأییدشده مجاز نیست.');
        }
        Storage::delete($attachment->file_path);
        $attachment->delete();
        return back()->with('success','پیوست حذف شد.');
    }
}
