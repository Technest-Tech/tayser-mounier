<?php

namespace App\Filament\Resources\CourseRequestResource\Pages;

use App\Filament\Resources\CourseRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCourseRequest extends EditRecord
{
    protected static string $resource = CourseRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('whatsapp')
                ->label(__('admin.contact_whatsapp'))
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('success')
                ->url(fn () => 'https://wa.me/'.$this->record->whatsappNumber())
                ->openUrlInNewTab()
                ->visible(fn () => $this->record->whatsappNumber() !== ''),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
