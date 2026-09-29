<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\SocialService;

use App\Models\SocialService;
use App\MoonShine\Resources\SocialService\Pages\SocialServiceIndexPage;
use App\MoonShine\Resources\SocialService\Pages\SocialServiceFormPage;
use App\MoonShine\Resources\SocialService\Pages\SocialServiceDetailPage;
use App\MoonShine\Resources\Employee\EmployeeResource;
use App\MoonShine\Resources\Group\GroupResource;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Checkbox;
use MoonShine\UI\Fields\Textarea;

class SocialServiceResource extends ModelResource
{
    protected string $model = SocialService::class;
    protected string $title = 'Servicio Social';
    protected string $column = 'activity_name';

    // Permisos
    protected string $viewPermission = 'social_services.view';
protected string $createPermission = 'social_services.create';
protected string $updatePermission = 'social_services.edit';
protected string $deletePermission = 'social_services.delete';
    
    protected function pages(): array
    {
        return [
            SocialServiceIndexPage::class,
            SocialServiceFormPage::class,
            SocialServiceDetailPage::class,
        ];
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Estudiante', 'employee', resource: EmployeeResource::class)
                ->required()
                ->searchable(),
            BelongsTo::make('Grupo', 'group', resource: GroupResource::class)
                ->nullable()
                ->searchable(),
            Text::make('Actividad', 'activity_name')
                ->required()
                ->placeholder('Nombre de la actividad'),
            Textarea::make('Descripción', 'description')
                ->nullable(),
            Number::make('Horas Completadas', 'hours_completed')
                ->min(0)
                ->required(),
            Number::make('Horas Totales', 'hours_total')
                ->min(1)
                ->default(80)
                ->required(),
            Date::make('Fecha Inicio', 'start_date')
                ->required(),
            Date::make('Fecha Fin', 'end_date')
                ->nullable(),
            Select::make('Estado', 'status')
                ->options([
                    'pending' => 'Pendiente',
                    'in_progress' => 'En Progreso',
                    'completed' => 'Completado',
                    'rejected' => 'Rechazado',
                ])
                ->default('pending')
                ->required(),
            Checkbox::make('Aprobado', 'is_approved')
                ->default(false),
            Textarea::make('Observaciones', 'observations')
                ->nullable(),
        ];
    }

    public function filters(): array
    {
        return [
            BelongsTo::make('Estudiante', 'employee', resource: EmployeeResource::class)
                ->nullable()
                ->searchable(),
            Select::make('Estado', 'status')
                ->options([
                    'pending' => 'Pendiente',
                    'in_progress' => 'En Progreso',
                    'completed' => 'Completado',
                    'rejected' => 'Rechazado',
                ])
                ->nullable(),
            Checkbox::make('Aprobado', 'is_approved')
                ->nullable(),
        ];
    }
}