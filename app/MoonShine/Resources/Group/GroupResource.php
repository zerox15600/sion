<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Group;

use App\Models\Group;
use App\MoonShine\Resources\Group\Pages\GroupIndexPage;
use App\MoonShine\Resources\Group\Pages\GroupFormPage;
use App\MoonShine\Resources\Group\Pages\GroupDetailPage;
use App\MoonShine\Resources\Degree\DegreeResource;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Checkbox;

class GroupResource extends ModelResource
{
    protected string $model = Group::class;
    protected string $title = 'Grupos';
    protected string $column = 'name';

    protected string $viewPermission = 'groups.view';
protected string $createPermission = 'groups.create';
protected string $updatePermission = 'groups.edit';
protected string $deletePermission = 'groups.delete';

    protected function pages(): array
    {
        return [
            GroupIndexPage::class,
            GroupFormPage::class,
            GroupDetailPage::class,
        ];
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                ->required()
                ->searchable(),
            Text::make('Nombre', 'name')
                ->required()
                ->sortable()
                ->placeholder('Ej: 11-1, 11-2...'),
            Text::make('Código', 'code')
                ->nullable()
                ->placeholder('Código único'),
            Checkbox::make('Activo', 'is_active')
                ->default(true),
        ];
    }

    public function filters(): array
    {
        return [
            BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                ->nullable()
                ->searchable(),
            Checkbox::make('Activo', 'is_active')
                ->nullable(),
        ];
    }
}