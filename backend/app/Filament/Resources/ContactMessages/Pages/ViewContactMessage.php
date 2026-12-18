<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewContactMessage extends ViewRecord
{
    protected static string $resource = ContactMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('markAsRead')
                ->label('Marcar como leído')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->visible(fn (ContactMessage $record): bool => ! $record->is_read)
                ->action(fn (ContactMessage $record) => $record->markAsRead())
                ->successNotificationTitle('Mensaje marcado como leído'),
        ];
    }
}
