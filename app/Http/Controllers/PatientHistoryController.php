<?php

namespace App\Http\Controllers;

use App\Models\PatientQueue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientHistoryController extends Controller
{
    /**
     * Show patient history dashboard - INCLUDES SERVED PATIENTS
     */
    public function index(Request $request)
    {
        // Default to today's date if no date specified
        $startDate = $request->get('start_date', date('Y-m-d'));
        $endDate = $request->get('end_date', date('Y-m-d'));
        $search = $request->get('search', '');
        $status = $request->get('status', 'all'); // 'all', 'waiting', 'served'
        
        // Build query - Use withTrashed() to include served (soft deleted) patients
        $query = PatientQueue::withTrashed();
        
        // Apply date range filter
        $query->whereBetween('created_at', [
            $startDate . ' 00:00:00',
            $endDate . ' 23:59:59'
        ]);
        
        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('patient_name', 'LIKE', "%{$search}%")
                  ->orWhere('queue_number', 'LIKE', "%{$search}%");
            });
        }
        
        // Apply status filter
        if ($status === 'waiting') {
            $query->whereNull('deleted_at'); // Only waiting patients
        } elseif ($status === 'served') {
            $query->whereNotNull('deleted_at'); // Only served patients
        }
        // 'all' includes both waiting and served
        
        // Get paginated results
        $history = $query->orderBy('created_at', 'desc')
                        ->paginate(20)
                        ->appends($request->all());
        
        // Get summary statistics - INCLUDING SERVED PATIENTS
        $totalPatients = PatientQueue::withTrashed()
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])->count();
            
        $waitingPatients = PatientQueue::whereNull('deleted_at')
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])->count();
            
        $servedPatients = PatientQueue::whereNotNull('deleted_at')
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])->count();
        
        $summary = [
            'total_patients' => $totalPatients,
            'waiting_patients' => $waitingPatients,
            'served_patients' => $servedPatients,
            'unique_patients' => PatientQueue::withTrashed()
                ->whereBetween('created_at', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59'
                ])->distinct('patient_name')->count('patient_name'),
        ];
        
        // Get unique departments for filter dropdown
        $departments = PatientQueue::withTrashed()
            ->select('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');
        
        return view('history.index', compact(
            'history',
            'summary',
            'startDate',
            'endDate',
            'search',
            'status',
            'departments'
        ));
    }
    
    /**
     * Show individual patient history - INCLUDES SERVED VISITS
     */
    public function showPatient($patientName)
    {
        // Get patient history - INCLUDING SERVED VISITS
        $history = PatientQueue::withTrashed()
            ->where('patient_name', $patientName)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        if ($history->isEmpty()) {
            return redirect()->route('history.index')
                ->with('error', 'Patient not found: ' . $patientName);
        }
        
        // Get patient statistics - INCLUDING SERVED VISITS
        $stats = PatientQueue::withTrashed()
            ->where('patient_name', $patientName)
            ->select([
                DB::raw('COUNT(*) as total_visits'),
                DB::raw('COUNT(DISTINCT department) as departments_visited'),
                DB::raw('MIN(created_at) as first_visit'),
                DB::raw('MAX(created_at) as last_visit'),
                DB::raw('SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as waiting_visits'),
                DB::raw('SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as served_visits')
            ])
            ->first();
        
        return view('history.patient', compact(
            'patientName',
            'history',
            'stats'
        ));
    }
    
    /**
     * Export history to CSV - INCLUDES SERVED PATIENTS
     */
    public function export(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-d'));
        $endDate = $request->get('end_date', date('Y-m-d'));
        
        $data = PatientQueue::withTrashed()
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])
            ->select([
                'patient_name',
                'queue_number',
                'department',
                'age',
                'gender',
                'case_details',
                'created_at',
                'deleted_at'
            ])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $filename = "patient_history_{$startDate}_to_{$endDate}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\""
        ];
        
        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, [
                'Patient Name',
                'Queue Number',
                'Department',
                'Age',
                'Gender',
                'Case Details',
                'Arrival Time',
                'Served Time',
                'Status',
                'Date'
            ]);
            
            foreach ($data as $row) {
                $status = $row->deleted_at ? 'Served' : 'Waiting';
                $servedTime = $row->deleted_at ? $row->deleted_at->format('Y-m-d H:i:s') : '';
                
                fputcsv($file, [
                    $row->patient_name,
                    $row->queue_number,
                    $row->department,
                    $row->age,
                    $row->gender,
                    $row->case_details,
                    $row->created_at->format('Y-m-d H:i:s'),
                    $servedTime,
                    $status,
                    $row->created_at->format('Y-m-d')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Get daily statistics chart data - INCLUDES SERVED PATIENTS
     */
    public function getDailyChartData(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-d', strtotime('-7 days')));
        $endDate = $request->get('end_date', date('Y-m-d'));
        
        $data = PatientQueue::withTrashed()
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])
            ->select(
                DB::raw('CAST(created_at AS DATE) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as waiting'),
                DB::raw('SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as served')
            )
            ->groupBy(DB::raw('CAST(created_at AS DATE)'))
            ->orderBy('date')
            ->get();
        
        return response()->json([
            'labels' => $data->pluck('date')->map(function($date) {
                return \Carbon\Carbon::parse($date)->format('M d');
            }),
            'datasets' => [
                [
                    'label' => 'Total Patients',
                    'data' => $data->pluck('total'),
                    'backgroundColor' => '#1a73e8',
                ],
                [
                    'label' => 'Served',
                    'data' => $data->pluck('served'),
                    'backgroundColor' => '#34a853',
                ],
                [
                    'label' => 'Waiting',
                    'data' => $data->pluck('waiting'),
                    'backgroundColor' => '#ea4335',
                ]
            ]
        ]);
    }
    
    /**
     * Get department statistics - INCLUDES SERVED PATIENTS
     */
    public function getDepartmentStats(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-d'));
        $endDate = $request->get('end_date', date('Y-m-d'));
        
        $data = PatientQueue::withTrashed()
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])
            ->select(
                'department',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as waiting'),
                DB::raw('SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as served')
            )
            ->groupBy('department')
            ->orderBy('total', 'desc')
            ->get();
        
        return response()->json($data);
    }
    
    /**
     * Search patients - INCLUDES SERVED PATIENTS
     */
    public function search(Request $request)
    {
        $search = $request->get('q', '');
        
        $patients = PatientQueue::withTrashed()
            ->where('patient_name', 'LIKE', "%{$search}%")
            ->select('patient_name', DB::raw('COUNT(*) as visit_count'))
            ->groupBy('patient_name')
            ->orderBy('visit_count', 'desc')
            ->limit(10)
            ->get();
        
        return response()->json($patients);
    }
}