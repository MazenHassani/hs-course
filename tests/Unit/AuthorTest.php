<?php

namespace Tests\Unit;

use App\Models\Author;
use App\Models\User;
use Tests\TestCase;

class AuthorTest extends TestCase
{
    /**
     * A basic unit test example.
     *
     * @return void
     */
    public function test_user_index_authors()
    {
        $user = User::factory()->createOne();
        $author = Author::factory()->createOne();
        $this->actingAs($user)->get(route('authors.index'))->assertOk();
    }

    public function test_user_creates_author()
    {
        $user = User::factory()->createOne();
        $author = Author::factory()->createOne();
        $this->actingAs($user)->post(route ('authors.store'), $author->toArray() )->assertRedirect(route('authors.index'));
    }

    public function test_non_user_should_login_to_create_author()
    {
        $author = Author::factory()->createOne();
        $this->post(route ('authors.store'), $author->toArray() )->assertRedirect(route('login'));
    }

    public function test_owner_could_delete_author()
    {
        $user = User::factory()->createOne();
        $author = Author::factory()->createOne(['user_id'=>$user->id]);
        $this->actingAs($user)->delete(route ('authors.destroy', $author->id) )->assertRedirect(route('authors.index'));
    }
    public function test_non_owner_could_delete_author()
    {
        $author = Author::factory()->createOne();
        $user = User::factory()->createOne();
        $this->actingAs($user)->delete(route ('authors.destroy', $author->id) )->assertStatus(403);
    }
}
