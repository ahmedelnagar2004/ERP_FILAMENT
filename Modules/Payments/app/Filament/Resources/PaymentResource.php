<?php

namespace Modules\Payments\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Payments\Filament\Resources\PaymentResource\Pages\ListPayments;
use Modules\Core\Support\Concerns\TranslatableResource;
use Modules\Payments\Models\Payment;

class PaymentResource extends Resource
{
    use TranslatableResource;

    protected static ?string $model = Payment::class;

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id'),
                TextColumn::make('payable_type')->formatStateUsing(fn (?string $state) => $state ? class_basename($state) : null),
                TextColumn::make('gateway')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('amount')->money(fn ($record) => $record->currency, divideBy: 100),
                TextColumn::make('transaction_id'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
        ];
    }
}
