<?php

namespace App\Filament\Desk\PdfJobResource\Pages;

use App\Filament\Desk\PdfJobResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = PdfJobResource::class;
}
