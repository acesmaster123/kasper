<?php
// app/Models/PatientQueue.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class PatientQueue extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'patient_queues';
    
    protected $fillable = [
        'patient_name',
        'department',
        'queue_number',
        'age',
        'gender',
        'case_details',
        'transferred_from',  // ADD THIS
        'transferred_at',    // ADD THIS
        'transfer_reason'    // ADD THIS
    ];

    protected $casts = [
        'age' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'transferred_at' => 'datetime'  // ADD THIS
    ];

    /**
     * Scope: Get only waiting (not served) patients
     */
    public function scopeWaiting($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Scope: Get only served patients
     */
    public function scopeServed($query)
    {
        return $query->whereNotNull('deleted_at');
    }

    /**
     * Scope: Get all patients including served
     */
    public function scopeWithServed($query)
    {
        return $query->withTrashed();
    }

    /**
     * Generate a queue number for a department
     */
    public static function generateQueueNumber($department)
    {
        $deptCode = strtoupper(substr($department, 0, 3));
        $today = date('Y-m-d');
        
        // Count all patients (including served) for today
        $count = self::withTrashed()
                    ->where('department', $department)
                    ->whereDate('created_at', $today)
                    ->count();
        
        $nextNumber = $count + 1;
        
        return $deptCode . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Alternative: Generate based on count for MSSQL compatibility
     */
    public static function generateQueueNumberByCount($department)
    {
        $deptCode = strtoupper(substr($department, 0, 3));
        $today = date('Y-m-d');
        
        // Count today's patients in this department (including served)
        $count = self::withTrashed()
                    ->where('department', $department)
                    ->whereDate('created_at', $today)
                    ->count();
        
        $nextNumber = $count + 1;
        
        return $deptCode . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Check if patient already has a queue number for today (waiting only)
     */
    public static function patientExistsToday($patientName, $department)
    {
        $today = date('Y-m-d');
        
        return self::where('patient_name', $patientName)
                  ->where('department', $department)
                  ->whereDate('created_at', $today)
                  ->whereNull('deleted_at') // Only check waiting patients
                  ->exists();
    }

    /**
     * Get patient's queue number if they already have one today (waiting only)
     */
    public static function getPatientQueueNumberToday($patientName, $department)
    {
        $today = date('Y-m-d');
        
        $queue = self::where('patient_name', $patientName)
                    ->where('department', $department)
                    ->whereDate('created_at', $today)
                    ->whereNull('deleted_at') // Only waiting patients
                    ->first();
        
        return $queue ? $queue->queue_number : null;
    }

    /**
     * Scope: Get today's waiting queues for a department
     */
    public function scopeToday($query, $department = null)
    {
        $today = date('Y-m-d');
        $query->whereDate('created_at', $today)
              ->whereNull('deleted_at'); // Only waiting
        
        if ($department) {
            $query->where('department', $department);
        }
        
        return $query->orderBy('created_at');
    }

    /**
     * Scope: Get today's queues including served
     */
    public function scopeTodayWithServed($query, $department = null)
    {
        $today = date('Y-m-d');
        $query->withTrashed()
              ->whereDate('created_at', $today);
        
        if ($department) {
            $query->where('department', $department);
        }
        
        return $query->orderBy('created_at');
    }

    /**
     * Scope: Get queues by date range (including served)
     */
    public function scopeDateRange($query, $startDate, $endDate = null)
    {
        if (!$endDate) {
            $endDate = $startDate;
        }
        
        return $query->withTrashed()->whereBetween('created_at', [
            $startDate . ' 00:00:00',
            $endDate . ' 23:59:59'
        ]);
    }

    /**
     * Scope: Get queues by department
     */
    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    /**
     * Scope: Get queues with queue number
     */
    public function scopeWithQueueNumber($query)
    {
        return $query->whereNotNull('queue_number');
    }

    /**
     * Scope: Get transferred patients
     */
    public function scopeTransferred($query)
    {
        return $query->whereNotNull('transferred_from');
    }

    /**
     * Get comprehensive statistics for a department
     */
    public static function getDepartmentStats($department = null, $startDate = null, $endDate = null)
    {
        $query = self::withTrashed(); // Include served patients
        
        if ($department) {
            $query->where('department', $department);
        }
        
        if ($startDate) {
            if (!$endDate) {
                $endDate = $startDate;
            }
            $query->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ]);
        }
        
        return $query->select(
            DB::raw('COUNT(*) as total_patients'),
            DB::raw('SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as waiting_count'),
            DB::raw('SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as served_count'),
            DB::raw('AVG(age) as avg_age'),
            DB::raw("SUM(CASE WHEN gender = 'M' THEN 1 ELSE 0 END) as male_count"),
            DB::raw("SUM(CASE WHEN gender = 'F' THEN 1 ELSE 0 END) as female_count"),
            DB::raw("SUM(CASE WHEN gender = 'O' THEN 1 ELSE 0 END) as other_count"),
            DB::raw('SUM(CASE WHEN transferred_from IS NOT NULL THEN 1 ELSE 0 END) as transferred_count'),
            DB::raw('CASE WHEN COUNT(*) > 0 THEN 
                ROUND((SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) * 100.0 / COUNT(*)), 2) 
                ELSE 0 END as service_rate'
            )
        )->first();
    }

    /**
     * Get daily counts for statistics (including served)
     */
    public static function getDailyCounts($days = 30)
    {
        $startDate = date('Y-m-d', strtotime("-$days days"));
        
        return self::withTrashed()
            ->select(
                DB::raw('CAST(created_at AS DATE) as date'),
                DB::raw('department'),
                DB::raw('COUNT(*) as total_count'),
                DB::raw('SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as waiting_count'),
                DB::raw('SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as served_count'),
                DB::raw('SUM(CASE WHEN transferred_from IS NOT NULL THEN 1 ELSE 0 END) as transferred_count')
            )
            ->whereDate('created_at', '>=', $startDate)
            ->groupBy(DB::raw('CAST(created_at AS DATE)'), 'department')
            ->orderBy('date', 'desc')
            ->get();
    }

    /**
     * Get hourly statistics for today
     */
    public static function getHourlyStats($department = null)
    {
        $today = date('Y-m-d');
        $query = self::withTrashed()
                    ->whereDate('created_at', $today);
        
        if ($department) {
            $query->where('department', $department);
        }
        
        return $query->select(
            DB::raw('DATEPART(HOUR, created_at) as hour'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as waiting'),
            DB::raw('SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as served'),
            DB::raw('SUM(CASE WHEN transferred_from IS NOT NULL THEN 1 ELSE 0 END) as transferred')
        )
        ->groupBy(DB::raw('DATEPART(HOUR, created_at)'))
        ->orderBy('hour')
        ->get();
    }

    /**
     * Get weekly statistics
     */
    public static function getWeeklyStats($department = null, $weeks = 8)
    {
        $startDate = date('Y-m-d', strtotime("-$weeks weeks"));
        
        $query = self::withTrashed()
                    ->whereDate('created_at', '>=', $startDate);
        
        if ($department) {
            $query->where('department', $department);
        }
        
        return $query->select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('DATEPART(WEEK, created_at) as week'),
            DB::raw('MIN(CAST(created_at AS DATE)) as week_start'),
            DB::raw('MAX(CAST(created_at AS DATE)) as week_end'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as waiting'),
            DB::raw('SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as served'),
            DB::raw('SUM(CASE WHEN transferred_from IS NOT NULL THEN 1 ELSE 0 END) as transferred')
        )
        ->groupBy(
            DB::raw('YEAR(created_at)'),
            DB::raw('DATEPART(WEEK, created_at)')
        )
        ->orderBy('year', 'desc')
        ->orderBy('week', 'desc')
        ->get();
    }

    /**
     * Mark patient as served
     */
    public function markAsServed()
    {
        $this->deleted_at = now();
        return $this->save();
    }

    /**
     * Mark patient as waiting (un-serve)
     */
    public function markAsWaiting()
    {
        $this->deleted_at = null;
        return $this->save();
    }

    /**
     * Check if patient is served
     */
    public function isServed()
    {
        return !is_null($this->deleted_at);
    }

    /**
     * Check if patient is waiting
     */
    public function isWaiting()
    {
        return is_null($this->deleted_at);
    }

    /**
     * Check if patient was transferred
     */
    public function isTransferred()
    {
        return !is_null($this->transferred_from);
    }

    /**
     * Accessor: Get queue number with department prefix
     */
    public function getFormattedQueueNumberAttribute()
    {
        if (!$this->queue_number) {
            return 'N/A';
        }
        
        return $this->queue_number;
    }

    /**
     * Accessor: Get patient info summary
     */
    public function getPatientSummaryAttribute()
    {
        $info = $this->patient_name;
        
        if ($this->age) {
            $info .= " ({$this->age}";
            if ($this->gender) {
                $info .= "/{$this->gender}";
            }
            $info .= ")";
        } elseif ($this->gender) {
            $info .= " ({$this->gender})";
        }
        
        // Add served indicator
        if ($this->isServed()) {
            $info .= ' [Served]';
        }
        
        // Add transferred indicator
        if ($this->isTransferred()) {
            $info .= ' [Transferred from ' . $this->transferred_from . ']';
        }
        
        return $info;
    }

    /**
     * Accessor: Get status badge
     */
    public function getStatusBadgeAttribute()
    {
        if ($this->isServed()) {
            return '<span class="badge bg-success">Served</span>';
        } else {
            if ($this->isTransferred()) {
                return '<span class="badge bg-info">Transferred</span>';
            }
            return '<span class="badge bg-warning">Waiting</span>';
        }
    }

    /**
     * Accessor: Get service time (if served)
     */
    public function getServiceTimeAttribute()
    {
        if ($this->isServed() && $this->created_at && $this->deleted_at) {
            $minutes = $this->created_at->diffInMinutes($this->deleted_at);
            if ($minutes < 60) {
                return $minutes . ' minutes';
            } else {
                $hours = floor($minutes / 60);
                $remaining = $minutes % 60;
                return $hours . 'h ' . $remaining . 'm';
            }
        }
        return null;
    }

    /**
     * Get patients served today
     */
    public static function getServedToday($department = null)
    {
        $today = date('Y-m-d');
        $query = self::withTrashed()
                    ->whereNotNull('deleted_at')
                    ->whereDate('created_at', $today);
        
        if ($department) {
            $query->where('department', $department);
        }
        
        return $query->orderBy('deleted_at', 'desc')->get();
    }

    /**
     * Get waiting patients today
     */
    public static function getWaitingToday($department = null)
    {
        $today = date('Y-m-d');
        $query = self::whereNull('deleted_at')
                    ->whereDate('created_at', $today);
        
        if ($department) {
            $query->where('department', $department);
        }
        
        return $query->orderBy('created_at')->get();
    }

    /**
     * Get all patients today (served + waiting)
     */
    public static function getAllToday($department = null)
    {
        $today = date('Y-m-d');
        $query = self::withTrashed()
                    ->whereDate('created_at', $today);
        
        if ($department) {
            $query->where('department', $department);
        }
        
        return $query->orderBy('created_at')->get();
    }

    /**
     * Get transferred patients today
     */
    public static function getTransferredToday($department = null)
    {
        $today = date('Y-m-d');
        $query = self::withTrashed()
                    ->whereNotNull('transferred_from')
                    ->whereDate('created_at', $today);
        
        if ($department) {
            $query->where('department', $department);
        }
        
        return $query->orderBy('transferred_at', 'desc')->get();
    }

    /**
     * Get statistics summary for dashboard
     */
    public static function getDashboardStats()
    {
        $today = date('Y-m-d');
        
        return [
            'total_today' => self::withTrashed()->whereDate('created_at', $today)->count(),
            'served_today' => self::withTrashed()->whereNotNull('deleted_at')->whereDate('created_at', $today)->count(),
            'waiting_today' => self::whereNull('deleted_at')->whereDate('created_at', $today)->count(),
            'transferred_today' => self::whereNotNull('transferred_from')->whereDate('created_at', $today)->count(),
            'total_all_time' => self::withTrashed()->count(),
            'departments_today' => self::withTrashed()
                ->whereDate('created_at', $today)
                ->distinct('department')
                ->count('department')
        ];
    }

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();
        
        // Generate queue number before creating if not set
        static::creating(function ($queue) {
            if (empty($queue->queue_number)) {
                $queue->queue_number = self::generateQueueNumber($queue->department);
            }
        });
    }
}