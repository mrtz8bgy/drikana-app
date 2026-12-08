<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\OriginCertificate;
class CertificateController extends Controller {
    public function show(OriginCertificate $certificate) {
        $certificate->load('ownerships.user','ownerships.store','transfers.fromUser','transfers.toUser','product','variant');
        return view('customer.certificate.show', compact('certificate'));
    }
}
