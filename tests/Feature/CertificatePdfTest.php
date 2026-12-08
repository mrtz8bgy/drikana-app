<?php

namespace Tests\Feature;

use App\Models\OriginCertificate;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificatePdfTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_certificate_pdf_download_generates_a_rtl_persian_pdf(): void
    {
        $admin = User::where('email','admin@drikana.test')->firstOrFail();
        $certificate = OriginCertificate::create([
            'origin_id'=>'DRK-THR-001-018-000001',
            'serial'=>'DRK-THR-001-018-000001',
            'karat'=>'18',
            'weight'=>'3.500',
            'status'=>'active',
            'notes'=>'توضیحات فارسی برای شناسنامه',
        ]);

        $html = view('admin.origin.certificates.pdf',['certificate'=>$certificate])->render();
        $this->assertStringContainsString('dir="rtl"',$html);
        $this->assertStringContainsString('font-family: dejavusans',$html);
        $this->assertStringContainsString('توضیحات تکمیلی',$html);

        $response = $this->actingAs($admin)->get(route('origin.certificates.pdf',$certificate));
        $response->assertOk()
            ->assertHeader('Content-Type','application/pdf')
            ->assertHeader('Content-Disposition','attachment; filename="shenasname-'.$certificate->origin_id.'.pdf"');
        $content = $response->getContent();
        $this->assertStringStartsWith('%PDF-', $content);
        $this->assertTrue(str_contains($content,'/FontFile2'),'The PDF should embed its Persian-capable font.');
        $this->assertTrue(str_contains($content,'/ToUnicode'),'The PDF should preserve Unicode character mappings.');
    }

    public function test_certificate_detail_page_renders_ownership_and_transfer_management(): void
    {
        $admin = User::where('email','admin@drikana.test')->firstOrFail();
        $certificate = OriginCertificate::create([
            'origin_id'=>'DRK-THR-001-018-000002',
            'serial'=>'DRK-THR-001-018-000002',
            'karat'=>'18',
            'weight'=>'3.500',
            'status'=>'active',
            'notes'=>'توضیحات تکمیلی',
        ]);

        $this->actingAs($admin)->get(route('origin.certificates.show',$certificate))
            ->assertOk()
            ->assertSee('مشخصات شناسنامه')
            ->assertSee('تاریخچه مالکیت')
            ->assertSee('تاریخچه انتقال')
            ->assertSee('افزودن مالک جدید')
            ->assertSee('انتقال مالکیت');
    }
}
