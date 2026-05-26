<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\LunchAttendance;


use Illuminate\Database\Eloquent\Model;
use App\Models\LunchAttendance;
use App\MoonShine\Resources\LunchAttendance\Pages\LunchAttendanceIndexPage;
use App\MoonShine\Resources\LunchAttendance\Pages\LunchAttendanceFormPage;
use App\MoonShine\Resources\LunchAttendance\Pages\LunchAttendanceDetailPage;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Contracts\Core\PageContract;
use App\MoonShine\Resources\Employee\EmployeeResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Checkbox; 
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Components\Layout\Box;

/**
 * @extends ModelResource<LunchAttendance, LunchAttendanceIndexPage, LunchAttendanceFormPage, LunchAttendanceDetailPage>
 */
class LunchAttendanceResource extends ModelResource
{
     protected string $model = LunchAttendance::class;
    protected string $title = 'Lunch Attendance';
    protected string $column = 'date';
    
    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            LunchAttendanceIndexPage::class,
            LunchAttendanceFormPage::class,
            LunchAttendanceDetailPage::class,
        ];
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Employee', 'employee', resource: EmployeeResource::class)
                ->required()
                ->searchable(),
            Date::make('Date', 'date')
                ->required()
                ->default(now()),
            Checkbox::make('Attended', 'attended')  // 👈 Cambiado
                ->default(true),
            Textarea::make('Notes', 'notes')->nullable(),
        ];
    }
}
