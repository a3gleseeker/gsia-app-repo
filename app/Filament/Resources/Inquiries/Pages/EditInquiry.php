<?php

namespace App\Filament\Resources\Inquiries\Pages;

use App\Filament\Resources\Inquiries\InquiryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInquiry extends EditRecord
{
    protected static string $resource = InquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        if ($this->record->status !== 'scheduled') {
            $newStatus = $this->record->status === 'done' ? 'completed' : 'cancelled';

            $this->record->meetings()->where('status', 'scheduled')->get()
                ->each->update(['status' => $newStatus]);
        }
    }
}
