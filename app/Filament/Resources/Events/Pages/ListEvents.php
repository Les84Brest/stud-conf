<?php
// app/Filament/Resources/Events/Pages/ListEvents.php

namespace App\Filament\Resources\Events\Pages;

use App\Filament\Resources\Events\EventResource;
use Filament\Resources\Pages\ListRecords;

class ListEvents extends ListRecords
{
    protected static string $resource = EventResource::class;
    protected static ?string $title = 'Мероприятия';
    protected static ?string $navigationLabel = 'Мероприятия';
    

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make()
                ->label('Новое мероприятие')
                ->icon('heroicon-o-plus'),
        ];
    }
    
    public function getBreadcrumb(): string
    {
        return 'Список мероприятий';
    }
}