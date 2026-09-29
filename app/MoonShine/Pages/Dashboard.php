<?php

declare(strict_types=1);

namespace App\MoonShine\Pages;

use App\Models\Employee;
use App\Models\Group;
use App\Models\Degree;
use App\Models\LunchAttendance;
use MoonShine\Laravel\Pages\Page;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\UI\Components\Metrics\Wrapped\ValueMetric;
use MoonShine\Apexcharts\Components\DonutChartMetric;
use MoonShine\Apexcharts\Components\LineChartMetric;
use MoonShine\UI\Components\Layout\Grid;
use MoonShine\UI\Components\Layout\Column;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;

#[\MoonShine\MenuManager\Attributes\SkipMenu]
class Dashboard extends Page
{
    public function getBreadcrumbs(): array
    {
        return ['#' => $this->getTitle()];
    }

    public function getTitle(): string
    {
        return $this->title ?: 'Dashboard';
    }

    protected function components(): iterable
    {
        return [
            // 📊 SECCIÓN 1: Estadísticas Generales
            Box::make('Estadísticas Generales ', [
                Grid::make([
                    Column::make([
                        ValueMetric::make('Estudiantes')
                            ->value($this->getTotalStudents()),
                    ]),
                    
                    Column::make([
                        ValueMetric::make('Grupos Activos')
                            ->value($this->getTotalGroups()),
                    ]),
                    
                    Column::make([
                        ValueMetric::make('Grados')
                            ->value($this->getTotalDegrees()),
                    ]),
                    
                    Column::make([
                        ValueMetric::make('Asistencia del Día')
                            ->value($this->getAttendanceRate() . '%')
                            ->progress($this->getAttendanceRate()),
                    ]),
                ]),
            ]),
            
            // 🍩 SECCIÓN 2: Gráficos de Dona
            Box::make('📈 Resumen Visual', [
                Grid::make([
                    Column::make([
                        DonutChartMetric::make('Asistencia de Hoy')
                            ->values([
                                'Asistieron' => $this->getAttendedToday(),
                                'Ausentes' => $this->getAbsentToday(),
                            ]),
                    ]),
                    
                    Column::make([
                        DonutChartMetric::make('Estudiantes por Grado')
                            ->values($this->getStudentsByDegree()),
                    ]),
                ]),
            ]),
            
            // 📋 SECCIÓN 3: Tabla Detallada
            Box::make('📋 Asistencia por Grado Hoy', [
                TableBuilder::make()
                    ->items($this->getAttendanceByDegree())
                    ->fields([
                        Text::make('Grado', 'name'),
                        Number::make('Presentes', 'attended'),
                        Number::make('Ausentes', 'absent'),
                        Text::make('% Asistencia', 'rate')
                            ->badge(function($value) {
                                $num = (float) str_replace('%', '', $value);
                                return match(true) {
                                    $num >= 80 => 'green',
                                    $num >= 50 => 'yellow',
                                    default => 'red',
                                };
                            }),
                    ]),
            ]),
        ];
    }
    
    // ===== MÉTODOS DE DATOS =====
    
    protected function getTotalStudents(): int
    {
        return Employee::count();
    }
    
    protected function getTotalGroups(): int
    {
        return Group::where('is_active', true)->count();
    }
    
    protected function getTotalDegrees(): int
    {
        return Degree::where('is_active', true)->count();
    }
    
    protected function getAttendedToday(): int
    {
        return LunchAttendance::whereDate('date', today())
            ->where('attended', true)
            ->count();
    }
    
    protected function getAbsentToday(): int
    {
        return LunchAttendance::whereDate('date', today())
            ->where('attended', false)
            ->count();
    }
    
    protected function getAttendanceRate(): float
    {
        $attended = $this->getAttendedToday();
        $absent = $this->getAbsentToday();
        $total = $attended + $absent;
        
        return $total > 0 ? round(($attended / $total) * 100, 1) : 0;
    }
    
    protected function getStudentsByDegree(): array
    {
        return Degree::all()
            ->mapWithKeys(function ($degree) {
                $count = Employee::whereHas('group', function ($query) use ($degree) {
                    $query->where('degree_id', $degree->id);
                })->count();
                
                return [$degree->name => $count];
            })
            ->filter(fn($count) => $count > 0)
            ->toArray();
    }
    
    protected function getWeeklyTrend(): array
    {
        $data = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            
            $attended = LunchAttendance::whereDate('date', $date)
                ->where('attended', true)
                ->count();
            
            $data[$date->format('d/m')] = $attended;
        }
        
        return $data;
    }
    
    protected function getAttendanceByDegree(): array
    {
        $today = now()->format('Y-m-d');
        
        return Degree::with(['groups.employees'])
            ->get()
            ->map(function ($degree) use ($today) {
                $employeeIds = $degree->groups
                    ->flatMap(fn($group) => $group->employees->pluck('id'))
                    ->toArray();
                
                $attended = LunchAttendance::whereIn('employee_id', $employeeIds)
                    ->whereDate('date', $today)
                    ->where('attended', true)
                    ->count();
                
                $absent = LunchAttendance::whereIn('employee_id', $employeeIds)
                    ->whereDate('date', $today)
                    ->where('attended', false)
                    ->count();
                
                $total = $attended + $absent;
                $rate = $total > 0 ? round(($attended / $total) * 100, 1) . '%' : '0%';
                
                return [
                    'name' => $degree->name,
                    'attended' => $attended,
                    'absent' => $absent,
                    'rate' => $rate,
                ];
            })
            ->toArray();
    }
}