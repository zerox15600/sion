<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Degree\Pages;

use App\MoonShine\Resources\Degree\DegreeResource;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Checkbox;

class DegreeIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Nombre', 'name')->sortable(),
            Number::make('Nivel', 'level')->sortable(),
            Checkbox::make('Activo', 'is_active')->sortable(),
        ];
    }
}