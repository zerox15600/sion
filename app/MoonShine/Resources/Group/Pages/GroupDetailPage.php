<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Group\Pages;

use App\MoonShine\Resources\Group\GroupResource;
use App\MoonShine\Resources\Degree\DegreeResource;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Checkbox;

class GroupDetailPage extends DetailPage
{
    protected function fields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('Grado', 'degree', resource: DegreeResource::class),
            Text::make('Nombre', 'name'),
            Text::make('Código', 'code'),
            Checkbox::make('Activo', 'is_active'),
        ];
    }
}