<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Group\Pages;

use App\MoonShine\Resources\Group\GroupResource;
use App\MoonShine\Resources\Degree\DegreeResource;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Checkbox;

class GroupIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                ->sortable(),
            Text::make('Nombre', 'name')->sortable(),
            Checkbox::make('Activo', 'is_active')->sortable(),
        ];
    }
}