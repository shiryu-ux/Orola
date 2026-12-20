<?php

namespace App\Filament\Resources\Movies\Pages;

use App\Filament\Resources\Movies\MovieResource;
use App\Models\Movie;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageMovies extends ManageRecords
{
    protected static string $resource = MovieResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->createAnother(false)
                ->using(fn (array $data): Movie => auth()->user()->movies()->create($data)),
        ];
    }
}
