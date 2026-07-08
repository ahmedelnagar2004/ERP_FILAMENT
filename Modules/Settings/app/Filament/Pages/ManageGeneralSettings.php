<?php

namespace Modules\Settings\Filament\Pages;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Schema;
use Modules\Core\Support\Concerns\TranslatablePage;
use Modules\Settings\Settings\GeneralSettings;

class ManageGeneralSettings extends SettingsPage
{
    use TranslatablePage;

    protected static string $settings = GeneralSettings::class;

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'General Settings';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('site_name')
                ->label(__('Site Name'))
                ->required()
                ->maxLength(255),

            FileUpload::make('site_logo')
                ->label(__('Site Logo'))
                ->image()
                ->disk('public')
                ->directory('settings')
                ->imageEditor()
                ->nullable(),

            Toggle::make('maintenance_mode')
                ->label(__('Maintenance Mode'))
                ->helperText(__('When enabled, the mobile API returns a maintenance response.')),
        ]);
    }
}
