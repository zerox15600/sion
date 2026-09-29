<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\ColorManager\ColorManager;
use MoonShine\Contracts\ColorManager\ColorManagerContract;
use App\MoonShine\Resources\Service\ServiceResource;
use MoonShine\MenuManager\MenuItem;
use App\MoonShine\Resources\Employee\EmployeeResource;
use App\MoonShine\Resources\Grade\GradeResource;
use App\MoonShine\Resources\LunchAttendance\LunchAttendanceResource;
use App\MoonShine\Resources\SocialService\SocialServiceResource;
use App\MoonShine\Resources\Degree\DegreeResource;
use App\MoonShine\Resources\Group\GroupResource;

final class MoonShineLayout extends AppLayout
{
    protected function assets(): array
    {
        return [
            ...parent::assets(),
        ];
    }

    protected function menu(): array
    {
        return [
            MenuItem::make(ServiceResource::class, 'Almuerzos','cake'),
            MenuItem::make(DegreeResource::class, 'Grados', 'queue-list'),
            MenuItem::make(GroupResource::class, 'Grupos', 'table-cells'),
            MenuItem::make(EmployeeResource::class, 'Estudiantes', 'face-smile'),
            MenuItem::make(LunchAttendanceResource::class, 'Asistencias al Almuerzo', 'clipboard'),
            MenuItem::make(SocialServiceResource::class, 'Servicio Social', 'users'),
        ];
    }

    /**
     * @param ColorManager $colorManager
     */
    protected function colors(ColorManagerContract $colorManager): void
    {
        // 🎨 TEMA BLANCO Y AZUL
        
        $colorManager
            // Colores principales
            ->primary('30, 90, 180')       // Azul institucional
            ->secondary('70, 130, 200')    // Azul claro
            ->body('255, 255, 255')        // Fondo blanco
            
            // Estados
            ->successBg('34, 197, 94')
            ->successText('255, 255, 255')
            ->warningBg('250, 204, 21')
            ->warningText('113, 63, 18')
            ->errorBg('239, 68, 68')
            ->errorText('255, 255, 255')
            ->infoBg('59, 130, 246')
            ->infoText('255, 255, 255')
            
            // Tema claro (blanco)
            ->background('255, 255, 255')
            ->content('255, 255, 255')
            ->tableRow('249, 250, 251')
            ->borders('229, 231, 235')
            ->dropdowns('255, 255, 255')
            ->buttons('30, 90, 180')
            ->dividers('229, 231, 235')
            
            // Tema oscuro
            ->bulkAssign([
                'primary' => '70, 130, 200',
                'secondary' => '100, 160, 220',
            ], dark: true);
    }

    protected function getFooterCopyright(): string
    {
        return 'Almuerzo Escolar - Todos los derechos reservados © ' . date('Y');
    }

    protected function getFooterMenu(): array
    {
        return [
            'https://tu-sitio.com/privacidad' => 'Privacidad',
            'https://tu-sitio.com/soporte'    => 'Soporte',
        ];
    }
}