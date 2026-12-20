<?php

use App\Filament\Resources\Genres\Pages\ManageGenres;
use App\Filament\Resources\Movies\Pages\ManageMovies;
use App\Filament\Resources\Platforms\Pages\ManagePlatforms;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\Genre;
use App\Models\Movie;
use App\Models\Platform;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['app.env' => 'local']);
});

test('movies are the home page after login', function () {
    $this->get('/admin/movies')->assertRedirect('/admin/login');
    $this->actingAs(User::factory()->create());
    $this->get('/')->assertRedirect('/admin/movies');

    foreach (['movies', 'genres', 'platforms', 'users'] as $page) {
        $this->get("/admin/$page")->assertOk();
    }
});

test('a viewer can organize, watch and remove a movie', function () {
    $this->actingAs($viewer = User::factory()->create());

    Livewire::test(ManageGenres::class)->callAction('create', data: ['name' => 'Comedy'])->assertHasNoActionErrors();
    Livewire::test(ManagePlatforms::class)->callAction('create', data: ['name' => 'Cinema'])->assertHasNoActionErrors();

    $genre = $viewer->genres()->sole();
    $platform = $viewer->platforms()->sole();
    $list = Livewire::test(ManageMovies::class)
        ->callAction('create', data: [
            'title' => 'Paddington',
            'genre_id' => $genre->id,
            'platform_id' => $platform->id,
            'watch_date' => '2026-12-20',
        ])->assertHasNoActionErrors()->assertSee('Comedy')->assertSee('Cinema');

    $movie = $viewer->movies()->sole();
    expect($movie->watched)->toBeFalsy();
    $list->callTableAction('edit', $movie, data: ['watched' => true])->assertHasNoTableActionErrors();
    expect($movie->refresh()->watched)->toBeTruthy();
    $list->filterTable('watched', false)->assertCanNotSeeTableRecords([$movie])->resetTableFilters();

    Livewire::test(ManageGenres::class)->callTableAction('delete', $genre);
    Livewire::test(ManagePlatforms::class)->callTableAction('delete', $platform);
    $this->assertDatabaseHas('movies', ['id' => $movie->id, 'genre_id' => null, 'platform_id' => null]);
    $list->callTableAction('delete', $movie);
    $this->assertModelMissing($movie);
});

test('saved notes stay hidden on movie cards and forms', function () {
    $this->actingAs($viewer = User::factory()->create());
    $movie = Movie::factory()->for($viewer)->create(['title' => 'Interstellar', 'notes' => 'Family night']);

    Livewire::test(ManageMovies::class)
        ->assertSee('Interstellar')->assertTableColumnDoesNotExist('poster')->assertDontSee('Family night')
        ->mountTableAction('edit', $movie)->assertFormFieldDoesNotExist('notes');
    Livewire::test(ManageMovies::class)->mountAction('create')->assertFormFieldDoesNotExist('notes');
});

test('the watchlist and account details stay private', function () {
    $other = User::factory()->create();
    $movie = Movie::factory()->for($other)->create();
    $genre = Genre::factory()->for($other)->create();
    $platform = Platform::factory()->for($other)->create();
    $this->actingAs($viewer = User::factory()->create());

    Livewire::test(ManageUsers::class)->assertCanNotSeeTableRecords([$other])
        ->callTableAction('edit', $viewer, data: ['name' => 'Alex'])->assertHasNoTableActionErrors();
    expect($viewer->refresh()->name)->toBe('Alex');
    Livewire::test(ManageGenres::class)->assertCanNotSeeTableRecords([$genre]);
    Livewire::test(ManagePlatforms::class)->assertCanNotSeeTableRecords([$platform]);
    Livewire::test(ManageMovies::class)->assertCanNotSeeTableRecords([$movie])
        ->callAction('create', data: ['title' => '', 'genre_id' => $genre->id, 'platform_id' => $platform->id])
        ->assertHasActionErrors(['title', 'genre_id', 'platform_id']);
    $this->assertDatabaseCount('movies', 1);
});
