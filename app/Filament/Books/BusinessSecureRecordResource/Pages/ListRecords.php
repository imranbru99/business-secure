<?php

namespace App\Filament\Books\BusinessSecureRecordResource\Pages;

use App\Filament\Books\BusinessSecureRecordResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = BusinessSecureRecordResource::class;
}
