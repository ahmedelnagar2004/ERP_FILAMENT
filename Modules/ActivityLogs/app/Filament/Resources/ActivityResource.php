<?php

namespace Modules\ActivityLogs\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\ActivityLogs\Filament\Resources\ActivityResource\Pages\ListActivities;
use Modules\Core\Support\Concerns\TranslatableResource;
use Spatie\Activitylog\Models\Activity;

class ActivityResource extends Resource
{
    use TranslatableResource;

    protected static ?string $model = Activity::class;

    protected static ?string $navigationLabel = 'Activity Log';

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('When')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('log_name')
                    ->label('Log')
                    ->badge()
                    ->sortable(),
                TextColumn::make('causer.name')
                    ->label('Causer')
                    ->default('System'),
                TextColumn::make('subject_type')
                    ->label('Subject')
                    ->formatStateUsing(fn (?string $state) => $state ? class_basename($state) : null),
                TextColumn::make('event')
                    ->badge(),
                TextColumn::make('description'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->recordActions([]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivities::route('/'),
        ];
    }
}
