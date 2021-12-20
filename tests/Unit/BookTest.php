<?php

namespace Tests\Unit;

use App\Models\Book;
use App\Models\User;
use Tests\TestCase;

class BookTest extends TestCase
{
    /**
     * A basic unit test example.
     *
     * @return void
     */
    public function test_example()
    {
        $this->assertTrue(true);
    }
    public function test_user_index_books()
    {
        $user = User::factory()->createOne();
        $book = Book::factory()->has(\App\Models\Image::factory()->count(5))->createOne();
        $this->actingAs($user)->get(route('books.index'))->assertOk();
    }

    public function test_user_creates_author()
    {
        $user = User::factory()->createOne();
        $book = Book::factory()->has(\App\Models\Image::factory()->count(5))->createOne();
        $this->actingAs($user)->post(route ('books.store'), $book->toArray() )->assertRedirect(route('books.index'));
    }

    public function test_non_user_should_login_to_create_author()
    {
        $book = Book::factory()->has(\App\Models\Image::factory()->count(5))->createOne();
        $this->post(route ('books.store'), $book->toArray() )->assertRedirect(route('login'));
    }

    public function test_owner_could_delete_author()
    {
        $user = User::factory()->createOne();
        $book = Book::factory()->has(\App\Models\Image::factory()->count(5))->createOne(['user_id'=>$user->id]);
        $this->actingAs($user)->delete(route ('books.destroy', $book->id) )->assertRedirect(route('books.index'));
    }
    public function test_non_owner_could_delete_author()
    {
        $book = Book::factory()->has(\App\Models\Image::factory()->count(5))->createOne();
        $user = User::factory()->createOne();
        $this->actingAs($user)->delete(route ('books.destroy', $book->id) )->assertStatus(403);
    }
}
