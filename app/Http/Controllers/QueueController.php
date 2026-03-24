<?php

namespace App\Http\Controllers;

use App\Models\PatientQueue;
use App\Models\QueueCounter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class QueueController extends Controller
{
    /**
     * Home page - shows all departments dashboard
     */
    public function home()
    {
        $today = date('Y-m-d');
        
        // Get all unique departments that have queues today
        try {
            $departments = PatientQueue::select('department')
                ->whereDate('created_at', $today)
                ->whereNull('deleted_at')
                ->distinct()
                ->orderBy('department')
                ->pluck('department');
        } catch (\Illuminate\Database\QueryException $e) {
            $departments = PatientQueue::select('department')
                ->whereDate('created_at', $today)
                ->distinct()
                ->orderBy('department')
                ->pluck('department');
        }
        
        // Get statistics for each department
        $departmentStats = [];
        foreach ($departments as $dept) {
            try {
                $waitingCount = PatientQueue::where('department', $dept)
                    ->whereDate('created_at', $today)
                    ->whereNull('deleted_at')
                    ->count();
                
                try {
                    $servedCount = PatientQueue::where('department', $dept)
                        ->whereDate('created_at', $today)
                        ->whereNotNull('deleted_at')
                        ->count();
                } catch (\Illuminate\Database\QueryException $e) {
                    $servedCount = 0;
                }
            } catch (\Illuminate\Database\QueryException $e) {
                $waitingCount = PatientQueue::where('department', $dept)
                    ->whereDate('created_at', $today)
                    ->count();
                $servedCount = 0;
            }
            
            $totalCount = $waitingCount + $servedCount;
            
            try {
                $currentPatient = PatientQueue::where('department', $dept)
                    ->whereDate('created_at', $today)
                    ->whereNull('deleted_at')
                    ->orderBy('created_at', 'asc')
                    ->first();
            } catch (\Illuminate\Database\QueryException $e) {
                $currentPatient = PatientQueue::where('department', $dept)
                    ->whereDate('created_at', $today)
                    ->orderBy('created_at', 'asc')
                    ->first();
            }
            
            $serviceRate = $totalCount > 0 ? round(($servedCount / $totalCount) * 100, 1) : 0;
            
            $departmentStats[] = [
                'name' => $dept,
                'display_name' => $this->formatDepartmentName($dept),
                'waiting_count' => $waitingCount,
                'served_count' => $servedCount,
                'total_count' => $totalCount,
                'service_rate' => $serviceRate,
                'current_patient' => $currentPatient ? [
                    'queue_number' => $currentPatient->queue_number,
                    'patient_name' => $currentPatient->patient_name,
                    'arrival_time' => $currentPatient->created_at->format('h:i A')
                ] : null
            ];
        }
        
        try {
            $totalWaiting = PatientQueue::whereDate('created_at', $today)
                ->whereNull('deleted_at')
                ->count();
            
            $totalServed = PatientQueue::whereDate('created_at', $today)
                ->whereNotNull('deleted_at')
                ->count();
        } catch (\Illuminate\Database\QueryException $e) {
            $totalWaiting = PatientQueue::whereDate('created_at', $today)->count();
            $totalServed = 0;
        }
        
        $todayCount = $totalWaiting + $totalServed;
        $overallServiceRate = $todayCount > 0 ? round(($totalServed / $todayCount) * 100, 1) : 0;
        
        return view('home', compact('departmentStats', 'totalWaiting', 'totalServed', 'todayCount', 'overallServiceRate'));
    }

    /**
     * Format department name for display
     */
    private function formatDepartmentName($deptName)
    {
        $formattedNames = [
            'registration' => 'Registration',
            'triage' => 'Triage',
            'doctor' => 'Doctor Consultation',
            'pharmacy' => 'Pharmacy',
            'laboratory' => 'Laboratory',
            'radiology' => 'Radiology',
            'billing' => 'Billing & Payment',
            'animalbite' => 'Animal Bite Treatment',
            'animal bite' => 'Animal Bite Treatment',
            'emergency' => 'Emergency',
            'cardiology' => 'Cardiology',
            'pediatrics' => 'Pediatrics',
            'orthopedics' => 'Orthopedics',
        ];
        
        $key = strtolower($deptName);
        return $formattedNames[$key] ?? ucwords(str_replace('_', ' ', $deptName));
    }

    /**
     * Display queue for a specific department
     */
    public function department($department)
    {
        $today = date('Y-m-d');
        
        try {
            $queues = PatientQueue::where('department', $department)
                ->whereDate('created_at', $today)
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'asc')
                ->get();
                
            try {
                $servedPatients = PatientQueue::where('department', $department)
                    ->whereDate('created_at', $today)
                    ->whereNotNull('deleted_at')
                    ->orderBy('deleted_at', 'asc')
                    ->get();
            } catch (\Illuminate\Database\QueryException $e) {
                $servedPatients = collect([]);
            }
        } catch (\Illuminate\Database\QueryException $e) {
            $queues = PatientQueue::where('department', $department)
                ->whereDate('created_at', $today)
                ->orderBy('created_at', 'asc')
                ->get();
            $servedPatients = collect([]);
        }
        
        $waitingCount = $queues->count();
        $servedCount = $servedPatients->count();
        $totalCount = $waitingCount + $servedCount;
        
        $estimatedWaitTimes = [];
        foreach ($queues as $index => $patient) {
            $position = $index + 1;
            $estimatedWaitTimes[$patient->id] = $position * 15;
        }
        
        try {
            $departments = PatientQueue::select('department')
                ->whereDate('created_at', $today)
                ->whereNull('deleted_at')
                ->distinct()
                ->orderBy('department')
                ->pluck('department');
        } catch (\Illuminate\Database\QueryException $e) {
            $departments = PatientQueue::select('department')
                ->whereDate('created_at', $today)
                ->distinct()
                ->orderBy('department')
                ->pluck('department');
        }
        
        return view('queues.department', compact(
            'queues', 
            'servedPatients',
            'department', 
            'waitingCount',
            'servedCount',
            'totalCount',
            'departments',
            'estimatedWaitTimes'
        ));
    }

    /**
     * Store a new patient in queue
     * PERMANENT SEQUENTIAL QUEUE NUMBERS - NEVER REUSED
     * Using a dedicated counter table for reliability
     */
    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'patient_name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0|max:120',
            'gender' => 'nullable|string|in:M,F,O',
            'case_details' => 'nullable|string|max:500',
            'department' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $today = date('Y-m-d');

        // Check if patient already has an active queue for today
        $existing = PatientQueue::where('patient_name', $request->patient_name)
            ->where('department', $request->department)
            ->whereDate('created_at', $today)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->with('error', 'Patient already in queue today: ' . $existing->queue_number)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // ✅ FIXED: Use a dedicated counter table with locking to prevent duplicates
            $counter = QueueCounter::where('counter_name', 'global_queue')->lockForUpdate()->first();
            
            if (!$counter) {
                $counter = QueueCounter::create([
                    'counter_name' => 'global_queue',
                    'last_number' => 0
                ]);
            }
            
            // Increment the counter
            $nextNumber = $counter->last_number + 1;
            $counter->last_number = $nextNumber;
            $counter->save();

            // Create the queue record with current timestamp
            $queue = PatientQueue::create([
                'patient_name' => $request->patient_name,
                'age' => $request->age,
                'gender' => $request->gender,
                'case_details' => $request->case_details,
                'department' => $request->department,
                'queue_number' => $nextNumber,
                'created_at' => Carbon::now(),
            ]);

            DB::commit();

            return redirect()->route('queues.department', ['department' => $request->department])
                ->with('success', 'Patient added successfully! Queue Number: ' . $queue->queue_number)
                ->with('print_ticket', $queue->queue_number);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error adding patient: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Mark patient as served (soft delete)
     */
    public function destroy($id)
    {
        try {
            $queue = PatientQueue::findOrFail($id);
            $department = $queue->department;
            $queueNumber = $queue->queue_number;
            
            try {
                // Soft delete - set deleted_at timestamp
                $queue->deleted_at = now();
                $queue->save();
                
                $message = 'Patient ' . $queueNumber . ' marked as served.';
            } catch (\Exception $e) {
                $queue->delete();
                $message = 'Patient ' . $queueNumber . ' removed from queue.';
            }
            
            return redirect()->route('queues.department', ['department' => $department])
                ->with('success', $message)
                ->with('served_patient', $queueNumber);
            
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error marking patient as served: ' . $e->getMessage());
        }
    }

    /**
     * Transfer patient to another department - KEEPS THE SAME QUEUE NUMBER
     */
    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patient_queues,id',
            'to_department' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();
            
            $queue = PatientQueue::findOrFail($validated['patient_id']);

            if ($queue->department === $validated['to_department']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Patient is already in ' . $queue->department
                ], 400);
            }

            $oldDept = $queue->department;
            $originalQueueNumber = $queue->queue_number;
            
            $latestPatient = PatientQueue::where('department', $validated['to_department'])
                ->whereDate('created_at', date('Y-m-d'))
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($latestPatient) {
                $newTimestamp = $latestPatient->created_at->copy()->addSecond();
            } else {
                $newTimestamp = Carbon::now();
            }
            
            $queue->department = $validated['to_department'];
            $queue->transferred_from = $oldDept;
            $queue->transferred_at = Carbon::now();
            $queue->created_at = $newTimestamp;
            $queue->save();

            DB::commit();

            $newPosition = PatientQueue::where('department', $validated['to_department'])
                ->whereDate('created_at', date('Y-m-d'))
                ->whereNull('deleted_at')
                ->where('created_at', '<=', $newTimestamp)
                ->count();

            $totalWaiting = PatientQueue::where('department', $validated['to_department'])
                ->whereDate('created_at', date('Y-m-d'))
                ->whereNull('deleted_at')
                ->count();

            return response()->json([
                'success' => true,
                'message' => "Patient {$queue->patient_name} transferred from {$oldDept} to {$queue->department} keeping the same queue number {$originalQueueNumber}",
                'data' => [
                    'patient_id' => $queue->id,
                    'patient_name' => $queue->patient_name,
                    'old_department' => $oldDept,
                    'new_department' => $queue->department,
                    'queue_number' => $queue->queue_number,
                    'new_position' => $newPosition,
                    'total_waiting' => $totalWaiting,
                    'is_at_end' => ($newPosition == $totalWaiting),
                    'new_timestamp' => $newTimestamp->format('h:i:s A')
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Transfer error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error transferring patient: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Transfer patient with page redirect
     */
    public function transferPatient($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'new_department' => 'required|string|max:50',
            'transfer_reason' => 'nullable|string|max:255',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Please select a valid department');
        }
        
        try {
            DB::beginTransaction();
            
            $queue = PatientQueue::findOrFail($id);
            $oldDepartment = $queue->department;
            $originalQueueNumber = $queue->queue_number;
            
            $latestPatient = PatientQueue::where('department', $request->new_department)
                ->whereDate('created_at', date('Y-m-d'))
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($latestPatient) {
                $newTimestamp = $latestPatient->created_at->copy()->addSecond();
            } else {
                $newTimestamp = Carbon::now();
            }
            
            $queue->department = $request->new_department;
            $queue->transferred_from = $oldDepartment;
            $queue->transferred_at = Carbon::now();
            $queue->transfer_reason = $request->transfer_reason;
            $queue->created_at = $newTimestamp;
            $queue->save();
            
            DB::commit();
            
            $position = PatientQueue::where('department', $request->new_department)
                ->whereDate('created_at', date('Y-m-d'))
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'asc')
                ->get()
                ->search(function($item) use ($queue) {
                    return $item->id === $queue->id;
                }) + 1;
            
            $totalInQueue = PatientQueue::where('department', $request->new_department)
                ->whereDate('created_at', date('Y-m-d'))
                ->whereNull('deleted_at')
                ->count();
            
            return redirect()->route('queues.department', ['department' => $request->new_department])
                ->with('success', 'Patient ' . $originalQueueNumber . ' transferred from ' . 
                       $this->formatDepartmentName($oldDepartment) . ' to ' . 
                       $this->formatDepartmentName($request->new_department) . 
                       ' keeping the same queue number');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error transferring patient: ' . $e->getMessage());
        }
    }

    /**
     * Get detailed patient information
     */
    public function show($id)
    {
        $queue = PatientQueue::findOrFail($id);
        return view('queues.show', compact('queue'));
    }

    /**
     * Statistics page
     */
    public function statistics()
    {
        return redirect()->route('statistics');
    }

    /**
     * Get current queues for monitor display
     */
    public function monitor()
    {
        $today = date('Y-m-d');
        
        try {
            $departments = PatientQueue::select('department')
                ->whereDate('created_at', $today)
                ->whereNull('deleted_at')
                ->distinct()
                ->orderBy('department')
                ->pluck('department');
        } catch (\Illuminate\Database\QueryException $e) {
            $departments = PatientQueue::select('department')
                ->whereDate('created_at', $today)
                ->distinct()
                ->orderBy('department')
                ->pluck('department');
        }
        
        $queues = [];
        $estimatedWaitTimes = [];
        
        foreach ($departments as $dept) {
            try {
                $queues[$dept] = PatientQueue::where('department', $dept)
                    ->whereDate('created_at', $today)
                    ->whereNull('deleted_at')
                    ->orderBy('created_at', 'asc')
                    ->get();
                    
                foreach ($queues[$dept] as $index => $patient) {
                    if (!isset($estimatedWaitTimes[$dept])) {
                        $estimatedWaitTimes[$dept] = [];
                    }
                    $estimatedWaitTimes[$dept][$patient->id] = ($index + 1) * 15;
                }
            } catch (\Illuminate\Database\QueryException $e) {
                $queues[$dept] = PatientQueue::where('department', $dept)
                    ->whereDate('created_at', $today)
                    ->orderBy('created_at', 'asc')
                    ->get();
            }
        }
        
        return view('queues.monitor', compact('queues', 'estimatedWaitTimes'));
    }

    /**
     * Get real-time queue data for AJAX requests
     */
    public function getQueueData(Request $request)
    {
        $today = date('Y-m-d');
        $department = $request->get('department');
        
        if ($department) {
            try {
                $queues = PatientQueue::where('department', $department)
                    ->whereDate('created_at', $today)
                    ->whereNull('deleted_at')
                    ->orderBy('created_at', 'asc')
                    ->get()
                    ->map(function($queue, $index) {
                        return [
                            'id' => $queue->id,
                            'patient_name' => $queue->patient_name,
                            'queue_number' => $queue->queue_number,
                            'age' => $queue->age,
                            'gender' => $queue->gender,
                            'case_details' => $queue->case_details,
                            'position' => $index + 1,
                            'arrival_time' => $queue->created_at->format('h:i A'),
                            'arrival_timestamp' => $queue->created_at->timestamp,
                            'wait_time_minutes' => ($index + 1) * 15,
                            'time_in_queue' => $queue->created_at->diffForHumans(),
                            'transferred_from' => $queue->transferred_from,
                            'transferred_at' => $queue->transferred_at ? $queue->transferred_at->format('h:i A') : null
                        ];
                    });
            } catch (\Illuminate\Database\QueryException $e) {
                $queues = PatientQueue::where('department', $department)
                    ->whereDate('created_at', $today)
                    ->orderBy('created_at', 'asc')
                    ->get()
                    ->map(function($queue, $index) {
                        return [
                            'id' => $queue->id,
                            'patient_name' => $queue->patient_name,
                            'queue_number' => $queue->queue_number,
                            'age' => $queue->age,
                            'gender' => $queue->gender,
                            'case_details' => $queue->case_details,
                            'position' => $index + 1,
                            'arrival_time' => $queue->created_at->format('h:i A'),
                            'arrival_timestamp' => $queue->created_at->timestamp,
                            'wait_time_minutes' => ($index + 1) * 15,
                            'time_in_queue' => $queue->created_at->diffForHumans()
                        ];
                    });
            }
            
            return response()->json([
                'success' => true,
                'department' => $department,
                'queues' => $queues,
                'waiting_count' => $queues->count(),
                'last_updated' => now()->format('h:i:s A')
            ]);
        }
        
        try {
            $departments = PatientQueue::select('department')
                ->whereDate('created_at', $today)
                ->whereNull('deleted_at')
                ->distinct()
                ->get();
        } catch (\Illuminate\Database\QueryException $e) {
            $departments = PatientQueue::select('department')
                ->whereDate('created_at', $today)
                ->distinct()
                ->get();
        }
        
        $data = [];
        foreach ($departments as $dept) {
            try {
                $waitingPatients = PatientQueue::where('department', $dept->department)
                    ->whereDate('created_at', $today)
                    ->whereNull('deleted_at')
                    ->orderBy('created_at', 'asc')
                    ->get();
                
                $count = $waitingPatients->count();
                $current = $waitingPatients->first();
            } catch (\Illuminate\Database\QueryException $e) {
                $waitingPatients = PatientQueue::where('department', $dept->department)
                    ->whereDate('created_at', $today)
                    ->orderBy('created_at', 'asc')
                    ->get();
                    
                $count = $waitingPatients->count();
                $current = $waitingPatients->first();
            }
            
            $data[] = [
                'department' => $dept->department,
                'display_name' => $this->formatDepartmentName($dept->department),
                'waiting_count' => $count,
                'current_patient' => $current ? [
                    'queue_number' => $current->queue_number,
                    'patient_name' => $current->patient_name,
                    'arrival_time' => $current->created_at->format('h:i A')
                ] : null,
                'next_patients' => $waitingPatients->slice(1, 3)->map(function($p) {
                    return [
                        'queue_number' => $p->queue_number,
                        'patient_name' => $p->patient_name
                    ];
                })
            ];
        }
        
        return response()->json([
            'success' => true,
            'departments' => $data,
            'last_updated' => now()->format('h:i:s A')
        ]);
    }

    /**
     * Get queue position for a specific patient
     */
    public function getPatientPosition($id)
    {
        $patient = PatientQueue::findOrFail($id);
        $today = date('Y-m-d');
        
        $position = PatientQueue::where('department', $patient->department)
            ->whereDate('created_at', $today)
            ->whereNull('deleted_at')
            ->where('created_at', '<', $patient->created_at)
            ->count() + 1;
            
        $totalWaiting = PatientQueue::where('department', $patient->department)
            ->whereDate('created_at', $today)
            ->whereNull('deleted_at')
            ->count();
            
        $isLast = ($position == $totalWaiting);
            
        return response()->json([
            'success' => true,
            'patient_id' => $patient->id,
            'patient_name' => $patient->patient_name,
            'queue_number' => $patient->queue_number,
            'department' => $patient->department,
            'arrival_time' => $patient->created_at->format('h:i A'),
            'position' => $position,
            'total_waiting' => $totalWaiting,
            'is_last' => $isLast,
            'transferred_from' => $patient->transferred_from,
            'transferred_at' => $patient->transferred_at ? $patient->transferred_at->format('h:i A') : null,
            'estimated_wait_minutes' => $position * 15
        ]);
   
        }
       
}