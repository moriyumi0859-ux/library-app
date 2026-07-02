<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    private function createBook(int $available = 0): Book
    {
        return Book::create([
            'title'           => 'テスト本',
            'author'          => 'テスト著者',
            'isbn'            => '978-' . rand(1000000000, 9999999999),
            'total_count'     => 1,
            'available_count' => $available,
        ]);
    }

    // 正常系：予約できる
    public function test_在庫なしの本を予約できる(): void
    {
        $user = User::factory()->create();
        $book = $this->createBook(0);

        $response = $this->actingAs($user)
            ->post('/reservations', [
                'book_id' => $book->id,
            ]);

        $response->assertRedirect('/mypage');

        $this->assertDatabaseHas('reservations', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status'  => '予約中',
        ]);
    }

    // 異常系：同じ本を二重予約できない
    public function test_同じ本を二重予約できない(): void
    {
        $user = User::factory()->create();
        $book = $this->createBook(0);

        // 1回目の予約
        $this->actingAs($user)->post('/reservations', ['book_id' => $book->id]);

        // 2回目の予約
        $response = $this->actingAs($user)->post('/reservations', ['book_id' => $book->id]);

        $response->assertSessionHas('error');

        // 予約が1件だけであることを確認
        $this->assertEquals(1, Reservation::where('user_id', $user->id)->count());
    }

    // 正常系：予約キャンセルできる
    public function test_予約をキャンセルできる(): void
    {
        $user = User::factory()->create();
        $book = $this->createBook(0);

        $reservation = Reservation::create([
            'user_id'     => $user->id,
            'book_id'     => $book->id,
            'reserved_at' => now(),
            'status'      => '予約中',
        ]);

        $response = $this->actingAs($user)
            ->delete("/reservations/{$reservation->id}");

        $response->assertRedirect('/mypage');

        $this->assertDatabaseHas('reservations', [
            'id'     => $reservation->id,
            'status' => 'キャンセル',
        ]);
    }

    // 異常系：未ログインは予約できない
    public function test_未ログインは予約できない(): void
    {
        $book = $this->createBook(0);

        $response = $this->post('/reservations', ['book_id' => $book->id]);

        $response->assertRedirect('/login');
    }
}