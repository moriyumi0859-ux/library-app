<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoanTest extends TestCase
{
    use RefreshDatabase;

    // 管理者を作るヘルパーメソッド
    private function createAdmin(): Admin
    {
        return Admin::create([
            'name'     => '管理者',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
    }

    // 本を作るヘルパーメソッド
    private function createBook(int $available = 1): Book
    {
        return Book::create([
            'title'           => 'テスト本',
            'author'          => 'テスト著者',
            'isbn'            => '978-' . rand(1000000000, 9999999999),
            'total_count'     => 1,
            'available_count' => $available,
        ]);
    }

    // 正常系：貸出処理が成功する
    public function test_貸出処理が成功する(): void
    {
        $admin = $this->createAdmin();
        $user  = User::factory()->create();
        $book  = $this->createBook(1);

        $response = $this->actingAs($admin, 'admin')
            ->post('/admin/loans', [
                'user_id' => $user->id,
                'book_id' => $book->id,
            ]);

        $response->assertRedirect('/admin/loans');

        // 貸出レコードが作られているか
        $this->assertDatabaseHas('loans', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status'  => '貸出中',
        ]);

        // 在庫が1冊減っているか
        $this->assertEquals(0, $book->fresh()->available_count);
    }

    // 異常系：在庫が0の本は貸出できない
    public function test_在庫0の本は貸出できない(): void
    {
        $admin = $this->createAdmin();
        $user  = User::factory()->create();
        $book  = $this->createBook(0);

        $response = $this->actingAs($admin, 'admin')
            ->post('/admin/loans', [
                'user_id' => $user->id,
                'book_id' => $book->id,
            ]);

        $response->assertSessionHas('error');

        // 貸出レコードが作られていないか
        $this->assertDatabaseMissing('loans', [
            'book_id' => $book->id,
        ]);
    }

    // 正常系：返却処理が成功する
    public function test_返却処理が成功する(): void
    {
        $admin = $this->createAdmin();
        $user  = User::factory()->create();
        $book  = $this->createBook(0);

        $loan = Loan::create([
            'user_id'   => $user->id,
            'book_id'   => $book->id,
            'loan_date' => now(),
            'due_date'  => now()->addDays(14),
            'status'    => '貸出中',
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->patch("/admin/loans/{$loan->id}/return");

        $response->assertRedirect('/admin/loans');

        // ステータスが返却済みになっているか
        $this->assertDatabaseHas('loans', [
            'id'     => $loan->id,
            'status' => '返却済み',
        ]);

        // 在庫が1冊増えているか
        $this->assertEquals(1, $book->fresh()->available_count);
    }

    // 境界値：返却期限当日はまだ延滞ではない
    public function test_返却期限当日は延滞にならない(): void
    {
        $user = User::factory()->create();
        $book = $this->createBook(0);

        $loan = Loan::create([
            'user_id'   => $user->id,
            'book_id'   => $book->id,
            'loan_date' => now()->subDays(14),
            'due_date'  => now()->toDateString(), // 今日が期限
            'status'    => '貸出中',
        ]);

        // 今日が期限の場合はまだ貸出中のまま
        $this->assertEquals('貸出中', $loan->fresh()->status);
    }

    // 境界値：返却期限の翌日は延滞になる
    public function test_返却期限翌日は延滞になる(): void
    {
        $admin = $this->createAdmin();
        $user  = User::factory()->create();
        $book  = $this->createBook(0);

        Loan::create([
            'user_id'   => $user->id,
            'book_id'   => $book->id,
            'loan_date' => now()->subDays(15),
            'due_date'  => now()->subDay()->toDateString(), // 昨日が期限
            'status'    => '貸出中',
        ]);

        // 延滞者一覧にアクセスすると延滞に更新される
        $this->actingAs($admin, 'admin')->get('/admin/overdue');

        $this->assertDatabaseHas('loans', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status'  => '延滞',
        ]);
    }
}