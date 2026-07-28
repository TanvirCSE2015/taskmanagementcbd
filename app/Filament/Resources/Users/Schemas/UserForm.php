<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('formlabels.user_info'))
                    ->schema([
                    TextInput::make('name')
                        ->label(__('formlabels.name'))
                        ->required(),
                    TextInput::make('email')
                        ->label(__('formlabels.email'))
                        ->email()
                        ->required(),
                    Select::make('position_id')
                        ->label(__('formlabels.position'))
                        ->relationship('position', 'position_name')
                        ->preload()
                        ->searchable()
                        ->required()
                        ->default(null),
                    Select::make('department_id')
                        ->label(__('formlabels.department'))
                        ->relationship('department', 'dept_name')
                        ->preload()
                        ->searchable()
                        ->required()
                        ->default(null),
                    TextInput::make('phone_number')
                        ->label(__('formlabels.phone'))
                        ->tel()
                        ->default(null),
                        // DateTimePicker::make('email_verified_at'),
                    TextInput::make('password')
                        ->label(__('formlabels.password'))
                        ->password()
                        ->required(),
                ])
                ->columnSpanFull()
                ->columns(2),
            ]);
    }
}
