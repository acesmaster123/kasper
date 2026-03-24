<?php

namespace App\Http\Controllers;

use App\Models\PatientQueue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        // Get parameters or set defaults
        $range = $request->get('range', 'monthly');
        $selectedDate = $request->get('date', date('Y-m'));
        
        // Determine date range based on selected range
        list($startDate, $endDate, $periodLabel, $daysInPeriod) = $this->getDateRange($range, $selectedDate);
        
        // Get statistics for ALL patients (including served)
        $stats = $this->getStatistics($startDate, $endDate, $daysInPeriod);
        
        // Get table statistics for departments
        $tableStats = $this->getDepartmentStats($startDate, $endDate, $daysInPeriod);
        
        // Get trend data
        $trendData = $this->getTrendData($range, $startDate, $endDate);
        
        // Get peak analysis
        $peakAnalysis = $this->getPeakAnalysis($startDate, $endDate);
        
        return view('statistics.index', compact(
            'range',
            'selectedDate',
            'startDate',
            'endDate',
            'periodLabel',
            'daysInPeriod',
            'stats',
            'tableStats',
            'trendData',
            'peakAnalysis'
        ));
    }
    
    private function getDateRange($range, $selectedDate)
    {
        $carbonDate = null;
        $startDate = null;
        $endDate = null;
        $periodLabel = '';
        $daysInPeriod = 0;
        
        switch ($range) {
            case 'daily':
                // For daily, selectedDate should be YYYY-MM-DD
                // If only year-month provided, use first day
                if (count(explode('-', $selectedDate)) === 2) {
                    $selectedDate .= '-01';
                }
                
                try {
                    $carbonDate = Carbon::parse($selectedDate);
                    $startDate = $carbonDate->copy()->startOfDay();
                    $endDate = $carbonDate->copy()->endOfDay();
                    $periodLabel = 'Daily - ' . $startDate->format('F d, Y');
                    $daysInPeriod = 1;
                } catch (\Exception $e) {
                    // Default to today
                    $startDate = Carbon::today()->startOfDay();
                    $endDate = Carbon::today()->endOfDay();
                    $periodLabel = 'Daily - ' . Carbon::today()->format('F d, Y');
                    $daysInPeriod = 1;
                    $selectedDate = Carbon::today()->format('Y-m-d');
                }
                break;
                
            case 'monthly':
                // For monthly, selectedDate is YYYY-MM, convert to full dates
                if (!str_contains($selectedDate, '-')) {
                    $selectedDate = date('Y-m');
                }
                
                try {
                    $carbonDate = Carbon::parse($selectedDate . '-01');
                    $startDate = $carbonDate->copy()->startOfMonth();
                    $endDate = $carbonDate->copy()->endOfMonth();
                    $periodLabel = 'Monthly - ' . $startDate->format('F Y');
                    $daysInPeriod = $startDate->daysInMonth;
                } catch (\Exception $e) {
                    // Default to current month
                    $startDate = Carbon::now()->startOfMonth();
                    $endDate = Carbon::now()->endOfMonth();
                    $periodLabel = 'Monthly - ' . Carbon::now()->format('F Y');
                    $daysInPeriod = $startDate->daysInMonth;
                    $selectedDate = Carbon::now()->format('Y-m');
                }
                break;
                
            case 'quarterly':
                // For quarterly, use YYYY-MM format and determine quarter
                if (!str_contains($selectedDate, '-')) {
                    $selectedDate = date('Y-m');
                }
                
                try {
                    $carbonDate = Carbon::parse($selectedDate . '-01');
                    $quarter = ceil($carbonDate->month / 3);
                    
                    $startDate = $carbonDate->copy()->month(($quarter * 3) - 2)->startOfMonth();
                    $endDate = $carbonDate->copy()->month($quarter * 3)->endOfMonth();
                    $periodLabel = 'Quarterly - Q' . $quarter . ' ' . $carbonDate->year;
                    $daysInPeriod = $startDate->diffInDays($endDate) + 1;
                } catch (\Exception $e) {
                    // Default to current quarter
                    $currentDate = Carbon::now();
                    $quarter = ceil($currentDate->month / 3);
                    $startDate = $currentDate->copy()->month(($quarter * 3) - 2)->startOfMonth();
                    $endDate = $currentDate->copy()->month($quarter * 3)->endOfMonth();
                    $periodLabel = 'Quarterly - Q' . $quarter . ' ' . $currentDate->year;
                    $daysInPeriod = $startDate->diffInDays($endDate) + 1;
                    $selectedDate = $currentDate->format('Y-m');
                }
                break;
                
            case 'semi':
                // Half-year (6 months)
                if (!str_contains($selectedDate, '-')) {
                    $selectedDate = date('Y-m');
                }
                
                try {
                    $carbonDate = Carbon::parse($selectedDate . '-01');
                    $halfYear = ($carbonDate->month <= 6) ? 1 : 2;
                    
                    if ($halfYear == 1) {
                        $startDate = $carbonDate->copy()->month(1)->startOfMonth();
                        $endDate = $carbonDate->copy()->month(6)->endOfMonth();
                    } else {
                        $startDate = $carbonDate->copy()->month(7)->startOfMonth();
                        $endDate = $carbonDate->copy()->month(12)->endOfMonth();
                    }
                    
                    $periodLabel = 'Half-Year - H' . $halfYear . ' ' . $carbonDate->year;
                    $daysInPeriod = $startDate->diffInDays($endDate) + 1;
                } catch (\Exception $e) {
                    // Default to current half-year
                    $currentDate = Carbon::now();
                    $halfYear = ($currentDate->month <= 6) ? 1 : 2;
                    
                    if ($halfYear == 1) {
                        $startDate = $currentDate->copy()->month(1)->startOfMonth();
                        $endDate = $currentDate->copy()->month(6)->endOfMonth();
                    } else {
                        $startDate = $currentDate->copy()->month(7)->startOfMonth();
                        $endDate = $currentDate->copy()->month(12)->endOfMonth();
                    }
                    
                    $periodLabel = 'Half-Year - H' . $halfYear . ' ' . $currentDate->year;
                    $daysInPeriod = $startDate->diffInDays($endDate) + 1;
                    $selectedDate = $currentDate->format('Y-m');
                }
                break;
                
            case 'annual':
                // Annual - selectedDate should be YYYY
                if (str_contains($selectedDate, '-')) {
                    $selectedDate = explode('-', $selectedDate)[0];
                }
                
                try {
                    $year = intval($selectedDate);
                    if ($year < 2000 || $year > 2100) {
                        $year = date('Y');
                        $selectedDate = $year;
                    }
                    
                    $startDate = Carbon::create($year, 1, 1)->startOfDay();
                    $endDate = Carbon::create($year, 12, 31)->endOfDay();
                    $periodLabel = 'Annual - ' . $year;
                    $daysInPeriod = 365 + ($startDate->isLeapYear() ? 1 : 0);
                } catch (\Exception $e) {
                    // Default to current year
                    $year = date('Y');
                    $startDate = Carbon::create($year, 1, 1)->startOfDay();
                    $endDate = Carbon::create($year, 12, 31)->endOfDay();
                    $periodLabel = 'Annual - ' . $year;
                    $daysInPeriod = 365 + ($startDate->isLeapYear() ? 1 : 0);
                    $selectedDate = $year;
                }
                break;
                
            default:
                // Default to monthly
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                $periodLabel = 'Monthly - ' . $startDate->format('F Y');
                $daysInPeriod = $startDate->daysInMonth;
                $selectedDate = Carbon::now()->format('Y-m');
                $range = 'monthly';
        }
        
        // Format dates for the view
        $startDateStr = $startDate->format('Y-m-d H:i:s');
        $endDateStr = $endDate->format('Y-m-d H:i:s');
        
        return [$startDateStr, $endDateStr, $periodLabel, $daysInPeriod];
    }
    
    private function getStatistics($startDate, $endDate, $daysInPeriod)
    {
        // Parse dates
        $startDateTime = Carbon::parse($startDate);
        $endDateTime = Carbon::parse($endDate);
        
        // Get TOTAL patients (including served) within date range
        $totalPatients = PatientQueue::withTrashed()
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->count();
        
        // Get served patients count (deleted_at is NOT null)
        $servedPatients = PatientQueue::withTrashed()
            ->whereNotNull('deleted_at')
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->count();
        
        // Get waiting patients count (deleted_at IS null)
        $waitingPatients = PatientQueue::whereNull('deleted_at')
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->count();
        
        // Calculate daily average
        $averageDaily = $daysInPeriod > 0 ? round($totalPatients / $daysInPeriod, 1) : 0;
        
        // Calculate service rate
        $serviceRate = $totalPatients > 0 ? round(($servedPatients / $totalPatients) * 100, 1) : 0;
        
        // Get unique patients (by patient_name)
        $uniquePatients = PatientQueue::withTrashed()
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->distinct('patient_name')
            ->count('patient_name');
        
        return [
            'total_patients' => $totalPatients,
            'served_patients' => $servedPatients,
            'waiting_patients' => $waitingPatients,
            'average_daily' => $averageDaily,
            'service_rate' => $serviceRate,
            'unique_patients' => $uniquePatients,
            'days_in_period' => $daysInPeriod
        ];
    }
    
    private function getDepartmentStats($startDate, $endDate, $daysInPeriod)
    {
        // Parse dates
        $startDateTime = Carbon::parse($startDate);
        $endDateTime = Carbon::parse($endDate);
        
        // Get department statistics using raw SQL for SQL Server compatibility
        $departmentStats = PatientQueue::withTrashed()
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->select(
                'department',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as waiting'),
                DB::raw('SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as served')
            )
            ->groupBy('department')
            ->orderBy('total', 'desc')
            ->get();
        
        // Calculate daily average and add trend analysis
        foreach ($departmentStats as $stat) {
            // Calculate daily average
            $stat->daily_avg = $daysInPeriod > 0 ? round($stat->total / $daysInPeriod, 1) : 0;
            
            // Get previous period stats for comparison
            $prevStartDate = $startDateTime->copy()->subDays($daysInPeriod);
            $prevEndDate = $startDateTime->copy()->subDay();
            
            $prevStats = PatientQueue::withTrashed()
                ->where('department', $stat->department)
                ->whereBetween('created_at', [$prevStartDate, $prevEndDate])
                ->count();
            
            // Determine trend
            if ($prevStats == 0 && $stat->total > 0) {
                $stat->trend = 'new';
            } elseif ($stat->total > $prevStats) {
                $stat->trend = 'up';
            } elseif ($stat->total < $prevStats) {
                $stat->trend = 'down';
            } else {
                $stat->trend = 'stable';
            }
            
            // Get peak day for this department
            $peakDay = PatientQueue::withTrashed()
                ->where('department', $stat->department)
                ->whereBetween('created_at', [$startDateTime, $endDateTime])
                ->select(DB::raw('CAST(created_at AS DATE) as date'), DB::raw('COUNT(*) as count'))
                ->groupBy(DB::raw('CAST(created_at AS DATE)'))
                ->orderBy('count', 'desc')
                ->first();
            
            $stat->peak_day = $peakDay ? Carbon::parse($peakDay->date)->format('M d, Y') . ' (' . $peakDay->count . ' patients)' : 'N/A';
        }
        
        return $departmentStats;
    }
    
    private function getTrendData($range, $startDate, $endDate)
    {
        // Parse dates
        $startDateTime = Carbon::parse($startDate);
        $endDateTime = Carbon::parse($endDate);
        
        $trendData = collect();
        
        switch ($range) {
            case 'daily':
                // Hourly trend for daily view (0-23 hours)
                for ($hour = 0; $hour < 24; $hour++) {
                    $hourStart = $startDateTime->copy()->addHours($hour);
                    $hourEnd = $hourStart->copy()->addHour();
                    
                    $total = PatientQueue::withTrashed()
                        ->whereBetween('created_at', [$hourStart, $hourEnd])
                        ->count();
                    
                    $served = PatientQueue::withTrashed()
                        ->whereBetween('created_at', [$hourStart, $hourEnd])
                        ->whereNotNull('deleted_at')
                        ->count();
                    
                    $waiting = PatientQueue::whereBetween('created_at', [$hourStart, $hourEnd])
                        ->whereNull('deleted_at')
                        ->count();
                    
                    $trendData->push((object) [
                        'label' => sprintf('%02d:00', $hour),
                        'count' => $total,
                        'served' => $served,
                        'waiting' => $waiting
                    ]);
                }
                break;
                
            case 'monthly':
                // Daily trend for monthly view
                $currentDate = $startDateTime->copy();
                while ($currentDate <= $endDateTime) {
                    $dayStart = $currentDate->copy()->startOfDay();
                    $dayEnd = $currentDate->copy()->endOfDay();
                    
                    $total = PatientQueue::withTrashed()
                        ->whereBetween('created_at', [$dayStart, $dayEnd])
                        ->count();
                    
                    $served = PatientQueue::withTrashed()
                        ->whereBetween('created_at', [$dayStart, $dayEnd])
                        ->whereNotNull('deleted_at')
                        ->count();
                    
                    $waiting = PatientQueue::whereBetween('created_at', [$dayStart, $dayEnd])
                        ->whereNull('deleted_at')
                        ->count();
                    
                    $trendData->push((object) [
                        'label' => $currentDate->format('d M'),
                        'count' => $total,
                        'served' => $served,
                        'waiting' => $waiting
                    ]);
                    
                    $currentDate->addDay();
                }
                break;
                
            case 'annual':
                // Monthly trend for annual view
                for ($month = 1; $month <= 12; $month++) {
                    $monthStart = Carbon::create($startDateTime->year, $month, 1)->startOfMonth();
                    $monthEnd = $monthStart->copy()->endOfMonth();
                    
                    $total = PatientQueue::withTrashed()
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->count();
                    
                    $served = PatientQueue::withTrashed()
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->whereNotNull('deleted_at')
                        ->count();
                    
                    $waiting = PatientQueue::whereBetween('created_at', [$monthStart, $monthEnd])
                        ->whereNull('deleted_at')
                        ->count();
                    
                    $trendData->push((object) [
                        'label' => $monthStart->format('M'),
                        'count' => $total,
                        'served' => $served,
                        'waiting' => $waiting
                    ]);
                }
                break;
                
            default:
                // For quarterly, semi-annual, etc. use weekly aggregation
                $weeks = $startDateTime->diffInWeeks($endDateTime);
                if ($weeks < 1) $weeks = 1;
                
                for ($week = 0; $week < $weeks; $week++) {
                    $weekStart = $startDateTime->copy()->addWeeks($week)->startOfWeek();
                    $weekEnd = $weekStart->copy()->endOfWeek();
                    if ($weekEnd > $endDateTime) $weekEnd = $endDateTime;
                    
                    $total = PatientQueue::withTrashed()
                        ->whereBetween('created_at', [$weekStart, $weekEnd])
                        ->count();
                    
                    $served = PatientQueue::withTrashed()
                        ->whereBetween('created_at', [$weekStart, $weekEnd])
                        ->whereNotNull('deleted_at')
                        ->count();
                    
                    $waiting = PatientQueue::whereBetween('created_at', [$weekStart, $weekEnd])
                        ->whereNull('deleted_at')
                        ->count();
                    
                    $trendData->push((object) [
                        'label' => 'Week ' . ($week + 1),
                        'count' => $total,
                        'served' => $served,
                        'waiting' => $waiting
                    ]);
                }
        }
        
        return $trendData;
    }
    
    private function getPeakAnalysis($startDate, $endDate)
    {
        // Parse dates
        $startDateTime = Carbon::parse($startDate);
        $endDateTime = Carbon::parse($endDate);
        
        // Get peak hour for daily view
        $peakHour = null;
        $peakHourData = PatientQueue::withTrashed()
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->select(DB::raw('DATEPART(HOUR, created_at) as hour'), DB::raw('COUNT(*) as count'))
            ->groupBy(DB::raw('DATEPART(HOUR, created_at)'))
            ->orderBy('count', 'desc')
            ->first();
        
        if ($peakHourData) {
            $peakHour = sprintf('%02d:00 (%d patients)', $peakHourData->hour, $peakHourData->count);
        }
        
        // Get busiest day
        $busiestDay = null;
        $busiestDayData = PatientQueue::withTrashed()
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->select(DB::raw('CAST(created_at AS DATE) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy(DB::raw('CAST(created_at AS DATE)'))
            ->orderBy('count', 'desc')
            ->first();
        
        if ($busiestDayData) {
            $busiestDay = Carbon::parse($busiestDayData->date)->format('M d, Y') . ' (' . $busiestDayData->count . ' patients)';
        }
        
        return [
            'peak_hour' => $peakHour ?? 'N/A',
            'busiest_day' => $busiestDay ?? 'N/A',
            'peak_hour_raw' => $peakHourData->hour ?? null,
            'busiest_day_raw' => $busiestDayData->date ?? null
        ];
    }
    
    public function export(Request $request)
    {
        $range = $request->get('range', 'monthly');
        $selectedDate = $request->get('date', date('Y-m'));
        
        list($startDate, $endDate, $periodLabel, $daysInPeriod) = $this->getDateRange($range, $selectedDate);
        $stats = $this->getStatistics($startDate, $endDate, $daysInPeriod);
        $tableStats = $this->getDepartmentStats($startDate, $endDate, $daysInPeriod);
        
        $filename = "statistics_{$range}_{$selectedDate}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\""
        ];
        
        $callback = function() use ($stats, $tableStats, $periodLabel, $selectedDate, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, ['Hospital Queue System Statistics Report']);
            fputcsv($file, ["Period: {$periodLabel}"]);
            fputcsv($file, ["Date Range: " . Carbon::parse($startDate)->format('Y-m-d') . " to " . Carbon::parse($endDate)->format('Y-m-d')]);
            fputcsv($file, ["Generated: " . date('Y-m-d H:i:s')]);
            fputcsv($file, []); // Empty row
            
            // Summary Statistics
            fputcsv($file, ['SUMMARY STATISTICS']);
            fputcsv($file, ['Metric', 'Value']);
            fputcsv($file, ['Total Patients', $stats['total_patients']]);
            fputcsv($file, ['Served Patients', $stats['served_patients']]);
            fputcsv($file, ['Waiting Patients', $stats['waiting_patients']]);
            fputcsv($file, ['Average Daily', $stats['average_daily']]);
            fputcsv($file, ['Service Rate', $stats['service_rate'] . '%']);
            fputcsv($file, ['Unique Patients', $stats['unique_patients']]);
            fputcsv($file, []); // Empty row
            
            // Department Statistics
            fputcsv($file, ['DEPARTMENT STATISTICS']);
            fputcsv($file, ['Department', 'Total Patients', 'Served', 'Waiting', 'Daily Average', 'Service Rate']);
            
            foreach ($tableStats as $dept) {
                $deptServiceRate = $dept->total > 0 ? round(($dept->served / $dept->total) * 100, 1) : 0;
                fputcsv($file, [
                    $dept->department,
                    $dept->total,
                    $dept->served,
                    $dept->waiting,
                    round($dept->daily_avg, 1),
                    $deptServiceRate . '%'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}