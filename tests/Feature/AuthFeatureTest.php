<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Kiểm thử đăng nhập thành công
     */
    public function test_login_success()
    {
        // Tạo user giả
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Gửi request POST tới route login
        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        // Kiểm tra redirect về dashboard (hoặc /)
        $response->assertStatus(302);
        $response->assertRedirect('/dashboard');

        // Xác nhận người dùng đã đăng nhập
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Kiểm thử đăng nhập thất bại
     */
    public function test_login_fail()
    {
        // Tạo user
        User::factory()->create([
            'email' => 'wrong@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Gửi request với mật khẩu sai
        $response = $this->post('/login', [
            'email' => 'wrong@example.com',
            'password' => 'sai_mat_khau',
        ]);

        // Kỳ vọng redirect lại về /login (HTTP 302)
        $response->assertStatus(302);
        $response->assertRedirect('/login');

        // Kiểm tra người dùng vẫn chưa đăng nhập
        $this->assertGuest();
    }

    /**
     * Kiểm thử truy cập route bảo vệ (middleware auth)
     */
    public function test_protected_route_redirects_to_login_if_guest()
    {
        // Người dùng chưa đăng nhập truy cập dashboard
        $response = $this->get('/dashboard');

        // Laravel sẽ redirect tới /login
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    /**
     * Kiểm thử truy cập route bảo vệ khi đã đăng nhập
     */
    public function test_protected_route_access_when_authenticated()
    {
        $user = User::factory()->create();

        // Đăng nhập giả lập
        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
    }
}
