<?php
// app/Filament/Resources/Users/Pages/ViewUser.php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;
    protected static ?string $title = 'Просмотр пользователя';

    public function getBreadcrumb(): string
    {
        return 'Просмотр пользователя';
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->label('Редактировать'),
        ];
    }
}