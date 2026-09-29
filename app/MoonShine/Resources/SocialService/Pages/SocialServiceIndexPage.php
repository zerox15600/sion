<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\SocialService\Pages;

use App\MoonShine\Resources\SocialService\SocialServiceResource;
use App\MoonShine\Resources\Employee\EmployeeResource;
use App\MoonShine\Resources\Group\GroupResource;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Checkbox;

class SocialServiceIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Estudiante', 'employee', resource: EmployeeResource::class)
                ->sortable(),
            Text::make('Actividad', 'activity_name')->sortable(),
            Number::make('Horas', 'hours_completed')->sortable(),
            Select::make('Estado', 'status')
                ->options([
                    'pending' => 'Pendiente',
                    'in_progress' => 'En Progreso',
                    'completed' => 'Completado',
                    'rejected' => 'Rechazado',
                ])
                ->sortable()
                ->badge(function(string $value) {
                    return match($value) {
                        'completed' => 'green',
                        'in_progress' => 'blue',
                        'pending' => 'yellow',
                        'rejected' => 'red',
                        default => 'gray',
                    };
                }),
            Checkbox::make('Aprobado', 'is_approved')->sortable(),
        ];
    }
}