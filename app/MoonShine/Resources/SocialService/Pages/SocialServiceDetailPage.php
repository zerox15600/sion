<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\SocialService\Pages;

use App\MoonShine\Resources\SocialService\SocialServiceResource;
use App\MoonShine\Resources\Employee\EmployeeResource;
use App\MoonShine\Resources\Group\GroupResource;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Checkbox;
use MoonShine\UI\Fields\Textarea;

class SocialServiceDetailPage extends DetailPage
{
    protected function fields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('Estudiante', 'employee', resource: EmployeeResource::class),
            BelongsTo::make('Grupo', 'group', resource: GroupResource::class),
            Text::make('Actividad', 'activity_name'),
            Textarea::make('Descripción', 'description'),
            Number::make('Horas Completadas', 'hours_completed'),
            Number::make('Horas Totales', 'hours_total'),
            Date::make('Fecha Inicio', 'start_date'),
            Date::make('Fecha Fin', 'end_date'),
            Select::make('Estado', 'status')
                ->options([
                    'pending' => 'Pendiente',
                    'in_progress' => 'En Progreso',
                    'completed' => 'Completado',
                    'rejected' => 'Rechazado',
                ]),
            Checkbox::make('Aprobado', 'is_approved'),
            Textarea::make('Observaciones', 'observations'),
        ];
    }
}