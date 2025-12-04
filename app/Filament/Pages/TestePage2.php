<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class TestePage2 extends Page
{
    protected string $view = 'filament.pages.teste-page2';

    protected static string|null|\UnitEnum $navigationGroup = 'Test';
}
