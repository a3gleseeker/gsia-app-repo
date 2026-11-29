<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('reference_number')
                    ->label('Reference')
                    ->disabled(),
                TextInput::make('property_name')
                    ->label('Property')
                    ->disabled(),
                TextInput::make('name')
                    ->label('Client name')
                    ->disabled(),
                TextInput::make('phone')
                    ->disabled(),
                TextInput::make('email')
                    ->label('Email address')
                    ->disabled(),
                Textarea::make('message')
                    ->disabled()
                    ->columnSpanFull(),

                Select::make('status')
                    ->options([
                        'pending'   => 'Pending',
                        'scheduled' => 'Scheduled',
                        'done'      => 'Done',
                    ])
                    ->required(),
                Select::make('assigned_to')
                    ->label('Assigned to')
                    ->relationship('assignee', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }
}