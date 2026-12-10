<?php
// app/Filament/Resources/Criterias/Pages/CreateCriteria.php

namespace App\Filament\Resources\Criterias\Pages;

use App\Filament\Resources\Criterias\CriteriaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCriteria extends CreateRecord
{
    protected static string $resource = CriteriaResource::class;
    protected static ?string $title = 'Создание критерия';

    public function getBreadcrumb(): string
    {
        return 'Создание критерия';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Критерий создан успешно';
    }
}