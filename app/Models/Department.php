<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'display_name',
        'prefix',
        'current_queue_number',
        'last_queue_number',
        'is_active',
        'average_wait_time',
        'max_capacity',
        'current_capacity',
        'counter_number'
    ];

    protected $attributes = [
        'current_queue_number' => 0,
        'last_queue_number' => 0,
        'is_active' => true,
        'average_wait_time' => 15,
        'current_capacity' => 0,
    ];

    /**
     * Generate a new queue number for this department
     */
    public function generateQueueNumber()
    {
        $this->last_queue_number++;
        $this->save();
        
        return $this->formatQueueNumber($this->last_queue_number);
    }

    /**
     * Format a queue number from sequence
     */
    public function formatQueueNumber($sequence)
    {
        return $this->prefix . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Get current patient being served
     */
    public function currentPatient()
    {
        // Assuming you have a Patient model
        if (class_exists('App\Models\Patient')) {
            return \App\Models\Patient::where('department_id', $this->id)
                ->where('status', 'in_progress')
                ->first();
        }
        
        return null;
    }

    /**
     * Get waiting patients
     */
    public function waitingPatients($limit = 10)
    {
        if (class_exists('App\Models\Patient')) {
            return \App\Models\Patient::where('department_id', $this->id)
                ->where('status', 'waiting')
                ->orderBy('priority')
                ->orderBy('created_at')
                ->limit($limit)
                ->get();
        }
        
        return collect();
    }

    /**
     * Get queue statistics
     */
    public function getQueueStats()
    {
        if (!class_exists('App\Models\Patient')) {
            return [
                'total' => 0,
                'waiting' => 0,
                'in_progress' => 0,
                'average_wait_time' => $this->average_wait_time
            ];
        }

        $total = \App\Models\Patient::where('department_id', $this->id)
            ->whereIn('status', ['waiting', 'in_progress'])
            ->count();
            
        $waiting = \App\Models\Patient::where('department_id', $this->id)
            ->where('status', 'waiting')
            ->count();
            
        $inProgress = \App\Models\Patient::where('department_id', $this->id)
            ->where('status', 'in_progress')
            ->count();

        return [
            'total' => $total,
            'waiting' => $waiting,
            'in_progress' => $inProgress,
            'average_wait_time' => $this->average_wait_time
        ];
    }

    /**
     * Reset daily queue numbers
     */
    public function resetDailyQueue()
    {
        $this->last_queue_number = 0;
        $this->current_queue_number = 0;
        $this->save();
    }

    /**
     * Get the display name with counter
     */
    public function getDisplayWithCounterAttribute()
    {
        if ($this->counter_number) {
            return $this->display_name . ' (Counter ' . $this->counter_number . ')';
        }
        
        return $this->display_name;
    }

    /**
     * Check if department is at capacity
     */
    public function isAtCapacity()
    {
        if (!$this->max_capacity) {
            return false;
        }
        
        return $this->current_capacity >= $this->max_capacity;
    }

    /**
     * Scope for active departments
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}