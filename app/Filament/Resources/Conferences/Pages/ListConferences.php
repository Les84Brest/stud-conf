<?php

namespace App\Filament\Resources\Conferences\Pages;

use App\Filament\Resources\Conferences\ConferenceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConferences extends ListRecords
{
    protected static string $resource = ConferenceResource::class;
    protected static ?string $title = 'Конференции';
   

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Новая конференция')
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getBreadcrumb(): string
    {
        return 'Список конференций';
    }
}
