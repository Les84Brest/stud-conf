<?php
// app/Filament/Resources/Events/Pages/CreateEvent.php

namespace App\Filament\Resources\Events\Pages;

use App\Filament\Resources\Events\EventResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEvent extends CreateRecord
{
    protected static string $resource = EventResource::class;
    protected static ?string $title = 'Создание мероприятия';

    public function getBreadcrumb(): string
    {
        return 'Создание мероприятия';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Мероприятие создано успешно';
    }
}