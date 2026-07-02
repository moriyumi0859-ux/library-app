<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    // 正常系：蔵書一覧が表示される
    public function test_蔵書一覧が表示される(): void
    {
        Book::create([
            'title'           => 'テスト本',
            'author'          => 'テスト著者',
            'isbn'            => '978-0000000001',
            'total_count'     => 1,
            'available_count' => 1,
        ]);

        $response = $this->get('/books');

        $response->assertStatus(200);
        $response->assertSee('テスト本');
    }

    // 正常系：タイトルで検索できる
    public function test_タイトルで検索できる(): void
    {
        Book::create([
            'title'           => 'Laravel入門',
            'author'          => '山田太郎',
            'isbn'            => '978-0000000002',
            'total_count'     => 1,
            'available_count' => 1,
        ]);

        Book::create([
            'title'           => 'PHP実践',
            'author'          => '鈴木花子',
            'isbn'            => '978-0000000003',
            'total_count'     => 1,
            'available_count' => 1,
        ]);

        $response = $this->get('/books?keyword=Laravel');

        $response->assertStatus(200);
        $response->assertSee('Laravel入門');
        $response->assertDontSee('PHP実践');
    }

    // 正常系：本の詳細が表示される
    public function test_本の詳細が表示される(): void
    {
        $book = Book::create([
            'title'           => 'MySQL基礎',
            'author'          => '田中一郎',
            'isbn'            => '978-0000000004',
            'total_count'     => 1,
            'available_count' => 1,
        ]);

        $response = $this->get("/books/{$book->id}");

        $response->assertStatus(200);
        $response->assertSee('MySQL基礎');
        $response->assertSee('田中一郎');
    }

    // 正常系：在庫ありの本は「貸出は窓口で」と表示される
    public function test_在庫ありの本は予約ボタンが表示されない(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title'           => '在庫あり本',
            'author'          => 'テスト',
            'isbn'            => '978-0000000005',
            'total_count'     => 1,
            'available_count' => 1,
        ]);

        $response = $this->actingAs($user)->get("/books/{$book->id}");

        $response->assertSee('貸出は窓口でお申し込みください');
        $response->assertDontSee('予約する');
    }

    // 正常系：在庫なしの本は予約ボタンが表示される
    public function test_在庫なしの本は予約ボタンが表示される(): void
    {
        $user = User::factory()->create();
        $book = Book::create([
            'title'           => '在庫なし本',
            'author'          => 'テスト',
            'isbn'            => '978-0000000006',
            'total_count'     => 1,
            'available_count' => 0,
        ]);

        $response = $this->actingAs($user)->get("/books/{$book->id}");

        $response->assertSee('予約する');
    }
}