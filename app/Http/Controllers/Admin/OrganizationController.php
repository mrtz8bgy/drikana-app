<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::withCount('users')->latest()->paginate(15);
        return view('admin.organizations.index', compact('organizations'));
    }

    public function create()
    {
        return view('admin.organizations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:police,central-bank,gold-union,other',
            'national_id' => 'nullable|string|max:50|unique:organizations',
            'registration_no' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'manager_name' => 'nullable|string|max:255',
            'status' => 'required|in:pending,active,suspended',
        ]);

        $org = Organization::create($data);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'module' => 'organizations',
            'record_type' => 'organization',
            'record_id' => $org->id,
            'new_values' => json_encode($data, JSON_UNESCAPED_UNICODE),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.organizations.index')->with('success', 'سازمان با موفقیت ثبت شد.');
    }

    public function show(Organization $organization)
    {
        $organization->load(['users', 'sectionAccess', 'mockAdapterLogs' => function ($q) {
            $q->latest()->limit(10);
        }]);
        $availableUsers = User::whereDoesntHave('organizations')->get();
        return view('admin.organizations.show', compact('organization', 'availableUsers'));
    }

    public function edit(Organization $organization)
    {
        return view('admin.organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:police,central-bank,gold-union,other',
            'national_id' => 'nullable|string|max:50|unique:organizations,national_id,' . $organization->id,
            'registration_no' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'manager_name' => 'nullable|string|max:255',
            'status' => 'required|in:pending,active,suspended',
        ]);

        $old = $organization->getOriginal();
        $organization->update($data);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'organizations',
            'record_type' => 'organization',
            'record_id' => $organization->id,
            'old_values' => json_encode($old, JSON_UNESCAPED_UNICODE),
            'new_values' => json_encode($data, JSON_UNESCAPED_UNICODE),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.organizations.show', $organization)->with('success', 'سازمان به‌روزرسانی شد.');
    }

    public function destroy(Request $request, Organization $organization)
    {
        if ($organization->users()->exists()) {
            return back()->with('error', 'نمی‌توان سازمانی که کاربر عضو آن است را حذف کرد.');
        }
        $organization->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'module' => 'organizations',
            'record_type' => 'organization',
            'record_id' => $organization->id,
            'old_values' => json_encode($organization->getOriginal(), JSON_UNESCAPED_UNICODE),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.organizations.index')->with('success', 'سازمان حذف شد.');
    }

    /**
     * Attach a user to an organization.
     */
    public function attachUser(Request $request, Organization $organization)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_in_org' => 'required|in:officer,member,manager,auditor',
        ]);

        if ($organization->users()->where('users.id', $request->user_id)->exists()) {
            return back()->with('error', 'این کاربر قبلاً به سازمان attached شده است.');
        }

        $organization->users()->attach($request->user_id, [
            'role_in_org' => $request->role_in_org,
            'joined_at' => now(),
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'attach_user',
            'module' => 'organizations',
            'record_type' => 'organization',
            'record_id' => $organization->id,
            'new_values' => json_encode(['user_id' => $request->user_id, 'role_in_org' => $request->role_in_org], JSON_UNESCAPED_UNICODE),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'کاربر به سازمان افزوده شد.');
    }

    public function detachUser(Organization $organization, User $user)
    {
        $organization->users()->detach($user->id);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'detach_user',
            'module' => 'organizations',
            'record_type' => 'organization',
            'record_id' => $organization->id,
            'new_values' => json_encode(['user_id' => $user->id], JSON_UNESCAPED_UNICODE),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', 'کاربر از سازمان حذف شد.');
    }
}
