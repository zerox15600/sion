<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Employee;

use App\Models\Employee;
use App\MoonShine\Resources\Employee\Pages\EmployeeIndexPage;
use App\MoonShine\Resources\Employee\Pages\EmployeeFormPage;
use App\MoonShine\Resources\Employee\Pages\EmployeeDetailPage;
use App\MoonShine\Resources\Degree\DegreeResource;
use App\MoonShine\Resources\Group\GroupResource;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

class EmployeeResource extends ModelResource
{
    protected string $model = Employee::class;
    protected string $title = 'Estudiantes';
    protected string $column = 'name';

    protected string $viewPermission = 'employees.view';
protected string $createPermission = 'employees.create';
protected string $updatePermission = 'employees.edit';
protected string $deletePermission = 'employees.delete';

    protected function pages(): array
    {
        return [
            EmployeeIndexPage::class,
            EmployeeFormPage::class,
            EmployeeDetailPage::class,
        ];
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Nombre', 'name')
                ->sortable()
                ->required(),
            BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                ->required()
                ->searchable(),
            BelongsTo::make('Grupo', 'group', resource: GroupResource::class)
                ->required()
                ->searchable(),
        ];
    }

    public function filters(): array
    {
        return [
            BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                ->nullable()
                ->searchable(),
            BelongsTo::make('Grupo', 'group', resource: GroupResource::class)
                ->nullable()
                ->searchable(),
        ];
    }
}