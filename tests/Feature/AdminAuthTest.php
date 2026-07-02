<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name'     => '管理者',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
    }

    // 正常系：管理者ログインできる
    public function test_管理者がログインできる(): void
    {
        $this->createAdmin();

        $response = $this->post('/admin/login', [
            'email'    => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/dashboard');
    }

    // 異常系：パスワードが違うとログインできない
    public function test_パスワードが違うとログインできない(): void
    {
        $this->createAdmin();

        $response = $this->post('/admin/login', [
            'email'    => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
    }

    // 異常系：未ログインは管理者ダッシュボードに入れない
    public function test_未ログインは管理者ダッシュボードに入れない(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/admin/login');
    }

    // 正常系：管理者ログアウトできる
    public function test_管理者がログアウトできる(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admin')
            ->post('/admin/logout');

        $response->assertRedirect('/admin/login');
    }
}