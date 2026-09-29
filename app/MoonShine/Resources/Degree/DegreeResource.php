<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Degree;

use App\Models\Degree;
use App\MoonShine\Resources\Degree\Pages\DegreeIndexPage;
use App\MoonShine\Resources\Degree\Pages\DegreeFormPage;
use App\MoonShine\Resources\Degree\Pages\DegreeDetailPage;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Checkbox;

class DegreeResource extends ModelResource
{
    protected string $model = Degree::class;
    protected string $title = 'Grados';
    protected string $column = 'name';

    protected string $viewPermission = 'degrees.view';
    protected string $createPermission = 'degrees.create';
    protected string $updatePermission = 'degrees.edit';
    protected string $deletePermission = 'degrees.delete';

    

    protected function pages(): array
    {
        return [
            DegreeIndexPage::class,
            DegreeFormPage::class,
            DegreeDetailPage::class,
        ];
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Nombre', 'name')
                ->required()
                ->sortable()
                ->placeholder('Ej: 11, 10, 9...'),
            Number::make('Nivel', 'level')
                ->min(1)
                ->max(13)
                ->sortable(),
            Text::make('Descripción', 'description')
                ->nullable()
                ->placeholder('Descripción opcional del grado'),
            Checkbox::make('Activo', 'is_active')
                ->default(true),
        ];
    }

    public function filters(): array
    {
        return [
            Checkbox::make('Activo', 'is_active')
                ->nullable(),
        ];
    }
}