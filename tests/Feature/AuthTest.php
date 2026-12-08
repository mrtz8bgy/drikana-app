<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class AuthTest extends TestCase {
    use RefreshDatabase;
    public function test_guest_can_see_home_and_login(): void {
        $this->get('/')->assertOk()->assertSee('DRIKANA');
        $this->get('/login')->assertOk();
    }
    public function test_user_can_register_and_login(): void {
        $this->post('/register',['name'=>'کاربر تست','email'=>'t@test.com','mobile'=>'09120000001','password'=>'password123','password_confirmation'=>'password123'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users',['email'=>'t@test.com']);
    }
    public function test_user_can_login_and_logout(): void {
        $u = User::factory()->create(['password'=>bcrypt('password123')]);
        $this->post('/login',['email'=>$u->email,'password'=>'password123'])->assertRedirect(route('dashboard'));
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }
    public function test_wrong_password_is_rejected(): void {
        $u = User::factory()->create(['password'=>bcrypt('password123')]);
        $this->post('/login',['email'=>$u->email,'password'=>'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
