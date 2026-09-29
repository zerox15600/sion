<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Degree\Pages;

use App\MoonShine\Resources\Degree\DegreeResource;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Checkbox;

class DegreeFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Nombre', 'name')
                    ->required()
                    ->placeholder('Ej: 11, 10, 9...'),
                Number::make('Nivel', 'level')
                    ->min(1)
                    ->max(13),
                Text::make('Descripción', 'description')
                    ->nullable(),
                Checkbox::make('Activo', 'is_active')
                    ->default(true),
            ]),
        ];
    }
}