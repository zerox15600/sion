<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\MoonShine\Pages\Dashboard;
use App\MoonShine\Resources\Degree\DegreeResource;
use App\MoonShine\Resources\Group\GroupResource;
use App\MoonShine\Resources\Employee\EmployeeResource;
use App\MoonShine\Resources\Grade\GradeResource;
use App\MoonShine\Resources\LunchAttendance\LunchAttendanceResource;
use App\MoonShine\Resources\SocialService\SocialServiceResource;
use App\MoonShine\Resources\Service\ServiceResource;

class MoonShineServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        moonshine()->resources([
            DegreeResource::class,          //  Grado
            GroupResource::class,           //  Grupo
            EmployeeResource::class,        //  Estudiante
            GradeResource::class,           //  Grade (antiguo)
            LunchAttendanceResource::class, //  Asistencia
            SocialServiceResource::class,   //  Servicio Social
            ServiceResource::class,         //  Service 
        ]);
        
        moonshine()->pages([
            Dashboard::class,
        ]);
    }
}