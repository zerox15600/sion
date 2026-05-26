<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\ColorManager\Palettes\GreenPalette;
use MoonShine\ColorManager\ColorManager;
use MoonShine\Contracts\ColorManager\ColorManagerContract;
use MoonShine\Contracts\ColorManager\PaletteContract;
use App\MoonShine\Resources\Service\ServiceResource;
use MoonShine\MenuManager\MenuItem;
use App\MoonShine\Resources\Employee\EmployeeResource;
use App\MoonShine\Resources\Grade\GradeResource;
use App\MoonShine\Resources\LunchAttendance\LunchAttendanceResource;

final class MoonShineLayout extends AppLayout
{
    /**
     * @var null|class-string<PaletteContract>
     */
    protected ?string $palette = GreenPalette::class;

    protected function assets(): array
    {
        return [
            ...parent::assets(),
        ];
    }

    protected function menu(): array
    {
        return [
            ...parent::menu(),
            MenuItem::make(ServiceResource::class, 'Services'),
            MenuItem::make(GradeResource::class, 'Grades'),
            MenuItem::make(EmployeeResource::class, 'Employees'),
            MenuItem::make(LunchAttendanceResource::class, 'LunchAttendances'),
        ];
    }

    /**
     * @param ColorManager $colorManager
     */
    protected function colors(ColorManagerContract $colorManager): void
    {
        parent::colors($colorManager);

        // $colorManager->primary('#00000');
    }
}
