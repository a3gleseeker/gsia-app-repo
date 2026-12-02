<?php

namespace App\Filament\Resources\Inquiries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

use App\Models\Inquiry;
use App\Models\Meeting;
use App\Models\User;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use Filament\Actions\ViewAction;

class InquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('assignee'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference_number')
                    ->label('Reference')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('name')
                    ->label('Client')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable()
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('property_name')
                    ->label('Property')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'pending'   => 'warning',
                        'scheduled' => 'info',
                        'done'      => 'success',
                        default     => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('assignee.name')
                    ->label('Assigned to')
                    ->placeholder('Unassigned'),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending'   => 'Pending',
                    'scheduled' => 'Scheduled',
                    'done'      => 'Done',
                ]),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('schedule')
                    ->label('Schedule')
                    ->icon('heroicon-o-calendar-days')
                    ->visible(fn (Inquiry $record) => $record->status === 'pending')
                    ->schema([
                        DateTimePicker::make('starts_at')
                            ->label('Date and time')
                            ->required()
                            ->minDate(now())
                            ->seconds(false),
                        Select::make('duration')
                            ->options([30 => '30 minutes', 60 => '1 hour', 90 => '1.5 hours', 120 => '2 hours'])
                            ->default(60)
                            ->required(),
                        Select::make('mode')
                            ->options(['in_person' => 'In person', 'online' => 'Online'])
                            ->default('in_person')
                            ->required(),
                        TextInput::make('location')
                            ->label('Location or meeting link')
                            ->required(),
                        Select::make('broker_id')
                            ->label('Broker / agent')
                            ->options(fn () => User::orderBy('name')->pluck('name', 'id'))
                            ->default(fn () => auth()->id())
                            ->disabled(fn () => ! auth()->user()->isManager())
                            ->dehydrated()
                            ->required(),
                        Textarea::make('notes'),
                    ])
                    ->action(function (array $data, Inquiry $record, Action $action) {
                        $start    = Carbon::parse($data['starts_at']);
                        $end      = $start->copy()->addMinutes((int) $data['duration']);
                        $brokerId = auth()->user()->isManager() ? (int) $data['broker_id'] : auth()->id();

                        if (Meeting::conflicting($brokerId, $start, $end)->exists()) {
                            Notification::make()
                                ->title('Schedule conflict')
                                ->body('That broker already has a meeting in this time slot. Choose another time or broker.')
                                ->danger()
                                ->send();

                            $action->halt(); // keeps the form open
                        }

                        $meeting = DB::transaction(function () use ($data, $record, $brokerId, $start, $end) {
                            $meeting = Meeting::create([
                                'inquiry_id'   => $record->id,
                                'broker_id'    => $brokerId,
                                'scheduled_by' => auth()->id(),
                                'starts_at'    => $start,   
                                'ends_at'      => $end,
                                'mode'         => $data['mode'],
                                'location'     => $data['location'],
                                'notes'        => $data['notes'] ?? null,
                            ]);

                            $record->update(['status' => 'scheduled', 'assigned_to' => $brokerId]);

                            return $meeting;
                        });

                        $when = $start->format('M d, Y g:i A');
                        $body = "Viewing for {$record->property_name} on {$when} ({$data['location']}). Ref: {$record->reference_number}.";

                        if ($record->email) {
                            Mail::raw("Hello {$record->name}, your appointment is confirmed. {$body}",
                                fn ($m) => $m->to($record->email)->subject('Appointment confirmed'));
                        }

                        Mail::raw("New meeting assigned to you. {$body}",
                            fn ($m) => $m->to($meeting->broker->email)->subject('Meeting assigned'));

                        Notification::make()->title('Meeting scheduled')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}