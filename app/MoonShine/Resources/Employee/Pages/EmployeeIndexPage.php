<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Employee\Pages;

use App\MoonShine\Resources\Employee\EmployeeResource;
use App\MoonShine\Resources\Degree\DegreeResource;
use App\MoonShine\Resources\Group\GroupResource;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

class EmployeeIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Nombre', 'name')->sortable(),
            BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                ->sortable(),
            BelongsTo::make('Grupo', 'group', resource: GroupResource::class)
                ->sortable(),
        ];
    }
}