<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Employee;

use App\Models\Employee;
use App\MoonShine\Resources\Employee\Pages\EmployeeIndexPage;
use App\MoonShine\Resources\Employee\Pages\EmployeeFormPage;
use App\MoonShine\Resources\Employee\Pages\EmployeeDetailPage;
use App\MoonShine\Resources\Grade\GradeResource;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

/**
 * @extends ModelResource<Employee, EmployeeIndexPage, EmployeeFormPage, EmployeeDetailPage>
 */
class EmployeeResource extends ModelResource
{
    protected string $model = Employee::class;
    protected string $title = 'Employees';
    
    // Define la columna que se usará como título/representación del modelo
    protected string $column = 'name';

    /**
     * @return list<PageContract|string>
     */
    protected function pages(): array
    {
        return [
            EmployeeIndexPage::class,
            EmployeeFormPage::class,
            EmployeeDetailPage::class,
        ];
    }

    /**
     * Campos por defecto del recurso
     * Estos campos serán usados si no se sobrescriben en las páginas
     */
    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Name', 'name')
                ->sortable()
                ->required(),
            BelongsTo::make('Grade', 'grade', resource: GradeResource::class)
                ->required(),
        ];
    }

    /**
     * Filtros disponibles para el IndexPage
     */
    public function filters(): array
    {
        return [
            BelongsTo::make('Grade', 'grade', resource: GradeResource::class)
                ->nullable()
                ->searchable(),
        ];
    }
}