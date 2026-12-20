<?php

namespace App\Filament\Resources\Movies;

use App\Filament\Resources\Movies\Pages\ManageMovies;
use App\Models\Movie;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MovieResource extends Resource
{
    protected static ?string $model = Movie::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFilm;

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            Select::make('genre_id')->label('Genre')
                ->options(fn (): array => auth()->user()->genres()->orderBy('name')->pluck('name', 'id')->all())
                ->createOptionForm([TextInput::make('name')->required()->maxLength(255)])
                ->createOptionUsing(fn (array $data): int => auth()->user()->genres()->create($data)->id),
            Select::make('platform_id')->label('Platform')
                ->options(fn (): array => auth()->user()->platforms()->orderBy('name')->pluck('name', 'id')->all())
                ->createOptionForm([TextInput::make('name')->required()->maxLength(255)])
                ->createOptionUsing(fn (array $data): int => auth()->user()->platforms()->create($data)->id),
            DatePicker::make('watch_date'),
            Toggle::make('watched')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->defaultSort('created_at', 'desc')
            ->contentGrid(['md' => 2, 'xl' => 3, '2xl' => 4])
            ->columns([
                Stack::make([
                    ImageColumn::make('poster')->disk('local')->visibility('private')
                        ->defaultImageUrl(fn (Movie $record): ?string => $record->defaultPosterUrl())
                        ->alt(fn (Movie $record): string => $record->title.' poster')
                        ->imageWidth('100%')->imageHeight('auto')
                        ->extraImgAttributes(['loading' => 'lazy', 'style' => 'aspect-ratio: 2 / 3; object-fit: cover; border-radius: 0.75rem;']),
                    Split::make([
                        TextColumn::make('genre.name')->color('gray')->weight('medium')->wrap(),
                        TextColumn::make('watched')->label('Status')->badge()->sortable()->grow(false)
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Watched' : 'To watch')
                            ->color(fn (bool $state): string => $state ? 'success' : 'primary')
                            ->icon(fn (bool $state): Heroicon => $state ? Heroicon::OutlinedCheckCircle : Heroicon::OutlinedClock),
                    ]),
                    TextColumn::make('title')->size('lg')->weight('bold')->wrap()->searchable()->sortable(),
                    Split::make([
                        TextColumn::make('platform.name')->icon(Heroicon::OutlinedTv)->wrap(),
                        TextColumn::make('watch_date')->icon(Heroicon::OutlinedCalendarDays)
                            ->date('M j, Y')->sortable()->grow(false),
                    ])->from('sm'),
                ])->space(3),
            ])
            ->filters([
                TernaryFilter::make('watched')->placeholder('All movies')
                    ->trueLabel('Watched')->falseLabel('To watch'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMovies::route('/'),
        ];
    }
}
