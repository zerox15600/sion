<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\SocialService\Pages;

use App\MoonShine\Resources\SocialService\SocialServiceResource;
use App\MoonShine\Resources\Employee\EmployeeResource;
use App\MoonShine\Resources\Group\GroupResource;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Layout\Grid;
use MoonShine\UI\Components\Layout\Column;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Checkbox;
use MoonShine\UI\Fields\Textarea;

class SocialServiceFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [
            Box::make('Registro de Servicio Social', [
                ID::make(),
                Grid::make([
                    Column::make([
                        BelongsTo::make('Estudiante', 'employee', resource: EmployeeResource::class)
                            ->required()
                            ->searchable(),
                    ]),
                    Column::make([
                        BelongsTo::make('Grupo', 'group', resource: GroupResource::class)
                            ->nullable()
                            ->searchable(),
                    ]),
                ]),
                Grid::make([
                    Column::make([
                        Text::make('Actividad', 'activity_name')
                            ->required(),
                    ]),
                    Column::make([
                        Select::make('Estado', 'status')
                            ->options([
                                'pending' => 'Pendiente',
                                'in_progress' => 'En Progreso',
                                'completed' => 'Completado',
                                'rejected' => 'Rechazado',
                            ])
                            ->default('pending'),
                    ]),
                ]),
                Grid::make([
                    Column::make([
                        Number::make('Horas Completadas', 'hours_completed')
                            ->min(0)
                            ->default(0),
                    ]),
                    Column::make([
                        Number::make('Horas Totales', 'hours_total')
                            ->min(1)
                            ->default(80),
                    ]),
                ]),
                Grid::make([
                    Column::make([
                        Date::make('Fecha Inicio', 'start_date')
                            ->required(),
                    ]),
                    Column::make([
                        Date::make('Fecha Fin', 'end_date')
                            ->nullable(),
                    ]),
                ]),
                Textarea::make('Descripción', 'description')
                    ->nullable(),
                Checkbox::make('Aprobado', 'is_approved')
                    ->default(false),
                Textarea::make('Observaciones', 'observations')
                    ->nullable(),
            ]),
        ];
    }
}