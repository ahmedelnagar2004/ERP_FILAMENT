<?php

namespace Modules\AdminNotifications\Filament\Pages;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Notification;
use Modules\Core\Support\Concerns\TranslatablePage;
use Modules\UserNotifications\Notifications\GenericNotification;
use Modules\Users\Models\User;

class SendNotification extends Page
{
    use TranslatablePage;

    protected string $view = 'adminnotifications::filament.pages.send-notification';

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Send Notification';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(['target' => 'all']);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('translations')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make(__('Arabic'))
                            ->schema([
                                TextInput::make('title.ar')->label(__('Title'))->required()->maxLength(255),
                                Textarea::make('body.ar')->label(__('Body'))->required()->rows(4),
                            ]),
                        Tab::make(__('English'))
                            ->schema([
                                TextInput::make('title.en')->label(__('Title'))->required()->maxLength(255),
                                Textarea::make('body.en')->label(__('Body'))->required()->rows(4),
                            ]),
                    ]),

                Select::make('target')
                    ->label(__('Send To'))
                    ->options([
                        'all' => __('All Users'),
                        'user' => __('Specific User'),
                    ])
                    ->default('all')
                    ->required()
                    ->live(),

                Select::make('user_id')
                    ->label(__('User'))
                    ->options(fn () => User::query()->pluck('name', 'id'))
                    ->searchable()
                    ->required(fn ($get) => $get('target') === 'user')
                    ->visible(fn ($get) => $get('target') === 'user'),
            ]);
    }

    public function send(): void
    {
        $data = $this->form->getState();

        $notification = new GenericNotification($data['title'], $data['body']);

        if ($data['target'] === 'user') {
            User::findOrFail($data['user_id'])->notify($notification);
        } else {
            Notification::send(User::query()->cursor(), $notification);
        }

        FilamentNotification::make()
            ->success()
            ->title(__('Notification sent successfully.'))
            ->send();

        $this->form->fill(['target' => 'all']);
    }
}
