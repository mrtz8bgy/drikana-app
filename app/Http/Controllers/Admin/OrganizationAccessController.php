<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\OrganizationSectionAccess;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class OrganizationAccessController extends Controller
{
    /**
     * All available sections with Persian labels.
     */
    protected function sections(): array
    {
        return [
            'lost-stolen' => 'گزارش‌های verlorان و مسروقه',
            'origin-certificates' => 'شناسنامه‌های کالا (Origin Certificates)',
            'production' => 'تولید و تعمیرات',
            'repairs' => 'سفارش‌های تعمیر',
            'marketplace' => 'بازار و محصولات',
            'audit-logs' => 'لاگ‌های حساس (Audit Logs)',
            'reports' => 'گزارش‌های مدیریت',
            'settings' => 'تنظیمات سیستم',
        ];
    }

    public function index()
    {
        $organizations = Organization::with('sectionAccess')->latest()->get();
        $sections = $this->sections();

        // Build matrix: org -> section -> access
        $matrix = [];
        foreach ($organizations as $org) {
            $access = [];
            foreach ($org->sectionAccess as $a) {
                $access[$a->section] = $a;
            }
            $matrix[$org->id] = [
                'org' => $org,
                'access' => $access,
            ];
        }

        return view('admin.organizations.access', compact('matrix', 'sections', 'organizations'));
    }

    public function update(Request $request, Organization $organization)
    {
        $request->validate([
            'sections' => 'nullable|array',
            'sections.*.can_view' => 'boolean',
            'sections.*.can_edit' => 'boolean',
            'sections.*.can_export' => 'boolean',
            'sections.*.status' => 'nullable|in:active,suspended',
        ]);

        $sections = $request->input('sections', []);
        $oldAccess = [];

        foreach ($organization->sectionAccess as $a) {
            $oldAccess[$a->section] = $a;
        }

        foreach ($this->sections() as $section => $label) {
            $input = $sections[$section] ?? ['can_view' => false, 'can_edit' => false, 'can_export' => false, 'status' => 'suspended'];
            $data = [
                'can_view' => $input['can_view'] ?? false,
                'can_edit' => $input['can_edit'] ?? false,
                'can_export' => $input['can_export'] ?? false,
                'status' => $input['status'] ?? 'suspended',
            ];

            if (isset($oldAccess[$section])) {
                $oldAccess[$section]->update($data);
                unset($oldAccess[$section]);
            } else {
                OrganizationSectionAccess::create(array_merge($data, [
                    'organization_id' => $organization->id,
                    'section' => $section,
                ]));
            }
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_section_access',
            'module' => 'organizations',
            'record_type' => 'organization',
            'record_id' => $organization->id,
            'new_values' => json_encode($sections, JSON_UNESCAPED_UNICODE),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'دسترسی‌های بخش‌ای سازمان به‌روزرسانی شد.');
    }
}
