<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PersonalWatchlistTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        $this->assertSame('sqlite', $connection->getDriverName());
        $this->assertSame(':memory:', $connection->getDatabaseName());
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/watchlist')
            ->assertRedirect(route('login'));
    }

    public function test_user_sees_only_their_own_films(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        DB::table('watchlist_items')->insert([
            [
                'user_id' => $owner->id,
                'title' => 'My private film',
                'watched' => false,
            ],
            [
                'user_id' => $otherUser->id,
                'title' => 'Another users private film',
                'watched' => false,
            ],
            [
                'user_id' => null,
                'title' => 'Old shared film',
                'watched' => false,
            ],
        ]);

        $this->actingAs($owner)
            ->get('/watchlist')
            ->assertOk()
            ->assertSee('My private film')
            ->assertDontSee('Another users private film')
            ->assertDontSee('Old shared film');
    }

    public function test_saving_uses_the_signed_in_owner_and_personal_count(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        DB::table('watchlist_items')->insert([
            'user_id' => $otherUser->id,
            'title' => 'Another users film',
            'watched' => false,
        ]);

        $response = $this->actingAs($owner)
            ->postJson(route('watchlist.store'), [
                'title' => 'Interstellar',
                'tmdb_id' => 157336,
                'user_id' => $otherUser->id,
                'watched' => true,
            ]);

        $response->assertCreated()
            ->assertJson(['unwatched_count' => 1]);

        $this->assertDatabaseHas('watchlist_items', [
            'id' => $response->json('id'),
            'title' => 'Interstellar',
            'user_id' => $owner->id,
            'watched' => false,
        ]);
    }

    public function test_guest_cannot_save_a_film(): void
    {
        $this->postJson(route('watchlist.store'), [
            'title' => 'Interstellar',
            'tmdb_id' => 157336,
        ])->assertUnauthorized();

        $this->assertDatabaseCount('watchlist_items', 0);
    }

    public function test_user_cannot_access_another_users_saved_poster(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $filmId = DB::table('watchlist_items')->insertGetId([
            'user_id' => $owner->id,
            'title' => 'Interstellar',
            'tmdb_id' => 157336,
            'watched' => false,
        ]);

        $this->actingAs($otherUser)
            ->get(route('watchlist.poster', ['item' => $filmId]))
            ->assertNotFound();
    }
}