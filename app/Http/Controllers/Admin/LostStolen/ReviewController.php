<?php
namespace App\Http\Controllers\Admin\LostStolen;
use App\Http\Controllers\Controller;
use App\Models\IncidentReport; use App\Models\IncidentReportReview;
use Illuminate\Http\Request;
class ReviewController extends Controller {
    public function index(Request $request) {
        $reviews = IncidentReportReview::with('report.originCertificate','reviewer')
            ->where('result','pending')->latest()->paginate(15);
        return view('admin.lost-stolen.reviews.index', compact('reviews'));
    }
    public function update(Request $request, IncidentReportReview $review) {
        $request->validate(['result'=>'required|in:approved,rejected,needs_documents','comments'=>'nullable|string']);
        $review->update(['result'=>$request->result,'comments'=>$request->comments]);
        $report=$review->report;
        if ($request->result==='approved') $report->changeStatus('internal_approved',auth()->user(),$request->comments);
        elseif ($request->result==='rejected') $report->changeStatus('rejected',auth()->user(),$request->comments);
        else $report->changeStatus('needs_documents',auth()->user(),$request->comments);
        return back()->with('success','بررسی گزارش انجام شد.');
    }
}
