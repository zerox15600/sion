<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Grade;

use App\Models\Grade;
use App\MoonShine\Resources\Grade\Pages\GradeIndexPage;
use App\MoonShine\Resources\Grade\Pages\GradeFormPage;
use App\MoonShine\Resources\Grade\Pages\GradeDetailPage;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;

/**
 * @extends ModelResource<Grade, GradeIndexPage, GradeFormPage, GradeDetailPage>
 */
class GradeResource extends ModelResource
{
    protected string $model = Grade::class;
    protected string $title = 'Grades';
    protected string $column = 'grade'; // 👈 Columna que se muestra como título

    /**
     * @return list<PageContract|string>
     */
    protected function pages(): array  // 👈 OBLIGATORIO
    {
        return [
            GradeIndexPage::class,   // Página de listado
            GradeFormPage::class,    // Página de creación/edición
            GradeDetailPage::class,  // Página de detalle
        ];
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Grade', 'grade')
                ->sortable()
                ->required(),
            Number::make('Students Number', 'students_number')
                ->sortable()
                ->min(0),
        ];
    }
}