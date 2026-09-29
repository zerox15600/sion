<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Employee\Pages;

use App\MoonShine\Resources\Employee\EmployeeResource;
use App\MoonShine\Resources\Degree\DegreeResource;
use App\MoonShine\Resources\Group\GroupResource;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

class EmployeeFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Nombre', 'name')
                    ->required()
                    ->placeholder('Nombre completo del estudiante'),
                BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                    ->required()
                    ->searchable(),
                BelongsTo::make('Grupo', 'group', resource: GroupResource::class)
                    ->required()
                    ->searchable(),
            ]),
        ];
    }
}