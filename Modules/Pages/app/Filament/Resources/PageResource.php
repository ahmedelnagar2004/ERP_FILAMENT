<?php

namespace Modules\Pages\Filament\Resources;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Core\Support\Concerns\TranslatableResource;
use Modules\Pages\Enums\PageEnum;
use Modules\Pages\Filament\Resources\PageResource\Pages\CreatePage;
use Modules\Pages\Filament\Resources\PageResource\Pages\EditPage;
use Modules\Pages\Filament\Resources\PageResource\Pages\ListPages;
use Modules\Pages\Models\Page;

class PageResource extends Resource
{
    use TranslatableResource;

    protected static ?string $model = Page::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('key')
                ->label(__('Key'))
                ->options(PageEnum::class)
                ->required()
                ->unique(ignoreRecord: true)
                ->helperText(__('Used by the mobile app to fetch this page, e.g. about-us.'))
                ->columnSpanFull(),

            Tabs::make('translations')
                ->columnSpanFull()
                ->tabs([
                    Tab::make(__('Arabic'))
                        ->schema([
                            TextInput::make('title.ar')->label(__('Title'))->required(),
                            RichEditor::make('content.ar')->label(__('Content'))->required(),
                        ]),
                    Tab::make(__('English'))
                        ->schema([
                            TextInput::make('title.en')->label(__('Title'))->required(),
                            RichEditor::make('content.en')->label(__('Content'))->required(),
                        ]),
                ]),

            Toggle::make('is_active')
                ->label(__('Active'))
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->label(__('Key'))->searchable(),
                TextColumn::make('title')->label(__('Title'))
                    ->state(fn (Page $record): string => $record->getTranslation('title', app()->getLocale())),
                IconColumn::make('is_active')->label(__('Active'))->boolean(),
                TextColumn::make('updated_at')->label(__('Updated At'))->dateTime()->sortable(),
            ])
            ->defaultSort('key');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
