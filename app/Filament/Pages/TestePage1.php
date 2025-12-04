<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;

class TestePage1 extends Page
{
    protected string $view = 'filament.pages.teste-page1';

    protected static string|null|\UnitEnum $navigationGroup = 'Test';

}
