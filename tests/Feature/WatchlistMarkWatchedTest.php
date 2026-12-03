<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WatchlistMarkWatchedTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        $this->assertSame('sqlite', $connection->getDriverName());
        $this->assertSame(':memory:', $connection->getDatabaseName());
    }

    public function test_owner_can_mark_their_film_as_watched(): void
    {
        $owner = User::factory()->create();

        $filmId = DB::table('watchlist_items')->insertGetId([
            'user_id' => $owner->id,
            'title' => 'Interstellar',
            'watched' => false,
        ]);

        $this->actingAs($owner)
            ->patchJson(
                route('watchlist.mark-watched', ['item' => $filmId]),
            )
            ->assertOk()
            ->assertJson(['watched' => true]);

        $this->assertDatabaseHas('watchlist_items', [
            'id' => $filmId,
            'user_id' => $owner->id,
            'watched' => true,
        ]);
    }

    public function test_another_user_cannot_mark_the_film_as_watched(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $filmId = DB::table('watchlist_items')->insertGetId([
            'user_id' => $owner->id,
            'title' => 'Interstellar',
            'watched' => false,
        ]);

        $this->actingAs($otherUser)
            ->patchJson(
                route('watchlist.mark-watched', ['item' => $filmId]),
            )
            ->assertNotFound();

        $this->assertDatabaseHas('watchlist_items', [
            'id' => $filmId,
            'user_id' => $owner->id,
            'watched' => false,
        ]);
    }

    public function test_guest_cannot_mark_a_film_as_watched(): void
    {
        $owner = User::factory()->create();

        $filmId = DB::table('watchlist_items')->insertGetId([
            'user_id' => $owner->id,
            'title' => 'Interstellar',
            'watched' => false,
        ]);

        $this->patchJson(
            route('watchlist.mark-watched', ['item' => $filmId]),
        )->assertUnauthorized();

        $this->assertDatabaseHas('watchlist_items', [
            'id' => $filmId,
            'watched' => false,
        ]);
    }
}