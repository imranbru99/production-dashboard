<?php

namespace App\Filament\Books\ProductionDashboardRecordResource\Pages;

use App\Filament\Books\ProductionDashboardRecordResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = ProductionDashboardRecordResource::class;
}
