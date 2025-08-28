<?php

namespace App\Filament\Resources\Examples\Pages;

use App\Filament\Resources\Examples\ExampleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageExamples extends ManageRecords
{
    protected static string $resource = ExampleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
