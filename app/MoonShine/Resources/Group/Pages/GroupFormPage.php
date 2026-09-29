<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Group\Pages;

use App\MoonShine\Resources\Group\GroupResource;
use App\MoonShine\Resources\Degree\DegreeResource;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Checkbox;

class GroupFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                    ->required()
                    ->searchable(),
                Text::make('Nombre', 'name')
                    ->required()
                    ->placeholder('Ej: 11-1, 11-2...'),
                Text::make('Código', 'code')
                    ->nullable(),
                Checkbox::make('Activo', 'is_active')
                    ->default(true),
            ]),
        ];
    }
}