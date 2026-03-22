<?php
namespace App\Filament\Resources\ContactMessageResource\Pages;
use App\Filament\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Resources\Pages\ViewRecord;
class ViewContactMessage extends ViewRecord {
    protected static string $resource = ContactMessageResource::class;
    protected function mutateFormDataBeforeFill(array $data): array {
        ContactMessage::where('id', $this->record->id)->update(['is_read' => true]);
        return $data;
    }
}
