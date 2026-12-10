<?php
// app/Filament/Resources/Assessments/Pages/CreateAssessment.php

namespace App\Filament\Resources\Assessments\Pages;

use App\Filament\Resources\Assessments\AssessmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAssessment extends CreateRecord
{
    protected static string $resource = AssessmentResource::class;
    protected static ?string $title = 'Создание оценки';

    public function getBreadcrumb(): string
    {
        return 'Создание оценки';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Оценка создана успешно';
    }
}