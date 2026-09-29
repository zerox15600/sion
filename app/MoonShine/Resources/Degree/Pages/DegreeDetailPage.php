<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Degree\Pages;

use App\MoonShine\Resources\Degree\DegreeResource;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Checkbox;

class DegreeDetailPage extends DetailPage
{
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Nombre', 'name'),
            Number::make('Nivel', 'level'),
            Text::make('Descripción', 'description'),
            Checkbox::make('Activo', 'is_active'),
        ];
    }
}