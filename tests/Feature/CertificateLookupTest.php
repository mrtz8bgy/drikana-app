<?php

namespace Tests\Feature;

use App\Models\OriginCertificate;
use App\Models\IncidentReport;
use App\Models\Ownership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CertificateLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_certificate_lookup_is_public_and_shows_only_certificate_details(): void
    {
        $certificate=OriginCertificate::create([
            'origin_id'=>'DRK-THR-025-018-000321',
            'serial'=>'DRK-THR-025-018-000321',
            'status'=>'active',
            'karat'=>'18',
            'weight'=>3.25,
        ]);
        Ownership::create([
            'origin_certificate_id'=>$certificate->id,
            'owned_by_type'=>'user',
            'owned_by_name'=>'مالک خصوصی محرمانه',
            'acquisition_method'=>'purchase',
        ]);

        $this->get('/certificate/lookup')->assertOk()->assertSee('استعلام شناسنامه');
        $this->post('/certificate/lookup',['serial'=>strtolower($certificate->serial)])
            ->assertOk()
            ->assertSee($certificate->serial)
            ->assertSee('فعال')
            ->assertDontSee('مالک خصوصی محرمانه')
            ->assertDontSee('تاریخچه مالکیت')
            ->assertDontSee('تاریخچه انتقال');
    }

    public function test_certificate_lookup_reports_unknown_serial(): void
    {
        $this->post('/certificate/lookup',['serial'=>'NOT-A-REAL-SERIAL'])
            ->assertOk()
            ->assertSee('شناسنامه‌ای با این شماره یا شناسه پیدا نشد');
    }

    public function test_lookup_warns_about_reviewed_lost_or_stolen_reports_without_exposing_reporter(): void
    {
        $certificate=OriginCertificate::create([
            'origin_id'=>'DRK-THR-025-018-000322',
            'serial'=>'DRK-THR-025-018-000322',
            'status'=>'active',
        ]);
        $reporter=User::create([
            'name'=>'نام گزارش‌دهنده محرمانه',
            'email'=>'reporter@example.test',
            'password'=>Hash::make('password'),
            'user_type'=>'customer',
        ]);
        IncidentReport::create([
            'report_number'=>'LST-2026-009999',
            'origin_certificate_id'=>$certificate->id,
            'reporter_id'=>$reporter->id,
            'incident_type'=>'stolen',
            'status'=>'internal_approved',
        ]);

        $this->post('/certificate/lookup',['serial'=>$certificate->serial])
            ->assertOk()
            ->assertSee('برای این کالا گزارش مفقودی یا سرقت ثبت شده است')
            ->assertDontSee('نام گزارش‌دهنده محرمانه')
            ->assertDontSee($reporter->email);
    }

    public function test_lookup_accepts_origin_id_and_warns_for_pending_reports_without_exposing_reporter(): void
    {
        $certificate=OriginCertificate::create([
            'origin_id'=>'DRK-THR-000-018-DEMO03',
            'serial'=>'DEMO-SERIAL-1405-0003',
            'status'=>'active',
        ]);
        $reporter=User::create([
            'name'=>'گزارش‌دهنده محرمانه',
            'email'=>'pending-reporter@example.test',
            'password'=>Hash::make('password'),
            'user_type'=>'customer',
        ]);
        IncidentReport::create([
            'report_number'=>'LST-2026-009998',
            'origin_certificate_id'=>$certificate->id,
            'reporter_id'=>$reporter->id,
            'incident_type'=>'lost',
            'status'=>'pending_review',
        ]);

        $this->post('/certificate/lookup',['serial'=>$certificate->origin_id])
            ->assertOk()
            ->assertSee($certificate->origin_id)
            ->assertSee('برای این کالا گزارش مفقودی یا سرقت ثبت شده است')
            ->assertSee('در انتظار بررسی')
            ->assertDontSee('گزارش‌دهنده محرمانه')
            ->assertDontSee($reporter->email);
    }

    public function test_tracking_hub_is_public_and_lists_customer_actions(): void
    {
        $this->get('/tracking')
            ->assertOk()
            ->assertSee('ثبت مفقودی یا سرقت')
            ->assertSee('ثبت سفارش تعمیر')
            ->assertSee('استعلام شناسنامه');
    }

    public function test_guest_can_open_repair_request_form_from_tracking_services(): void
    {
        $this->get('/repair-request')->assertOk()->assertSee('درخواست تعمیر زیورآلات');
    }
}
