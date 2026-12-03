<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WatchlistRemovalTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        $this->assertSame('sqlite', $connection->getDriverName());
        $this->assertSame(':memory:', $connection->getDatabaseName());
    }

    public function test_owner_can_remove_their_film(): void
    {
        $owner = User::factory()->create();

        $filmId = DB::table('watchlist_items')->insertGetId([
            'user_id' => $owner->id,
            'title' => 'Dune',
            'watched' => false,
        ]);

        $this->actingAs($owner)
            ->delete(route('watchlist.destroy', ['item' => $filmId]))
            ->assertRedirect('/watchlist');

        $this->assertDatabaseMissing('watchlist_items', [
            'id' => $filmId,
        ]);
    }

    public function test_another_user_cannot_remove_the_film(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $filmId = DB::table('watchlist_items')->insertGetId([
            'user_id' => $owner->id,
            'title' => 'Dune',
            'watched' => false,
        ]);

        $this->actingAs($otherUser)
            ->delete(route('watchlist.destroy', ['item' => $filmId]))
            ->assertNotFound();

        $this->assertDatabaseHas('watchlist_items', [
            'id' => $filmId,
            'user_id' => $owner->id,
        ]);
    }

    public function test_guest_cannot_remove_a_film(): void
    {
        $owner = User::factory()->create();

        $filmId = DB::table('watchlist_items')->insertGetId([
            'user_id' => $owner->id,
            'title' => 'Dune',
            'watched' => false,
        ]);

        $this->deleteJson(
            route('watchlist.destroy', ['item' => $filmId]),
        )->assertUnauthorized();

        $this->assertDatabaseHas('watchlist_items', [
            'id' => $filmId,
        ]);
    }
}