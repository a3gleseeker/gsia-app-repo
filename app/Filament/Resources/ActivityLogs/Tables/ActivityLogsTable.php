<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('user'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime()->sortable(),
                TextColumn::make('user.name')->label('User')->placeholder('Public visitor')->searchable(),
                TextColumn::make('action')->badge()->sortable(),
                TextColumn::make('subject_type')->label('Record')->sortable(),
                TextColumn::make('description')->searchable(),
                TextColumn::make('ip_address')->label('IP address'),
            ])
            ->filters([
                SelectFilter::make('action')->options([
                    'created'       => 'Created',
                    'updated'       => 'Updated',
                    'deleted'       => 'Deleted',
                    'viewed'        => 'Viewed',
                    'downloaded'    => 'Downloaded',
                    'login'         => 'Login',
                    'logout'        => 'Logout',
                    'login_failed'  => 'Failed login',
                    'login_blocked' => 'Blocked login',
                ]),
                SelectFilter::make('subject_type')->label('Record')->options([
                    'Document' => 'Document',
                    'Property' => 'Property',
                    'Client'   => 'Client',
                    'Inquiry'  => 'Inquiry',
                    'Meeting'  => 'Meeting',
                ]),
            ])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
