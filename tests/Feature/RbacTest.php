<?php
namespace Tests\Feature;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class RbacTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(RolePermissionSeeder::class); }
    public function test_super_admin_has_all_permissions(): void {
        $admin = User::where('email','admin@drikana.test')->first();
        $this->assertTrue($admin->hasPermission('role.manage'));
        $this->assertTrue($admin->hasRole('super-admin'));
    }
    public function test_customer_cannot_access_admin_roles(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->get('/admin/roles')->assertForbidden();
    }
    public function test_admin_can_create_role_with_permissions(): void {
        $admin = User::where('email','admin@drikana.test')->first();
        $perm = Permission::where('slug','report.view')->first();
        $this->actingAs($admin)->post('/admin/roles',['name'=>'نقش تست','slug'=>'test-role','permissions'=>[$perm->id]])->assertRedirect(route('admin.roles.index'));
        $this->assertDatabaseHas('roles',['slug'=>'test-role']);
        $this->assertTrue(Role::where('slug','test-role')->first()->permissions->contains($perm->id));
    }
    public function test_role_with_users_cannot_be_deleted(): void {
        $admin = User::where('email','admin@drikana.test')->first();
        $role = Role::where('slug','super-admin')->first();
        $this->actingAs($admin)->delete('/admin/roles/'.$role->id)->assertSessionHasErrors('role');
        $this->assertDatabaseHas('roles',['slug'=>'super-admin']);
    }
}
