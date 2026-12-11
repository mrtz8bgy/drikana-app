<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\IncidentReport;
use App\Models\OriginCertificate;
class CertificateController extends Controller {
    public function show(OriginCertificate $certificate) {
        $certificate->load('ownerships.user','ownerships.store','transfers.fromUser','transfers.toUser','product','variant');
        $activeLostStolenReports=$certificate->incidentReports()
            ->whereIn('status',IncidentReport::PUBLIC_WARNING_STATUSES)
            ->latest('incident_date')
            ->get(['id','incident_type','incident_date','status']);

        return view('customer.certificate.show', compact('certificate','activeLostStolenReports'));
    }
}
