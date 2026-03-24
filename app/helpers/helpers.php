<?php

use App\Models\Department;

if (!function_exists('generateQueueNumber')) {
    /**
     * Generate a queue number for a department
     *
     * @param mixed $department Department instance, name, or code
     * @param int $queueId The queue ID
     * @return string Formatted queue number
     */
    function generateQueueNumber($department, $queueId)
    {
        // If department is a Department model instance
        if ($department instanceof Department) {
            if (method_exists($department, 'formatQueueNumber')) {
                return $department->formatQueueNumber($queueId);
            }
            if (property_exists($department, 'prefix')) {
                return $department->prefix . str_pad($queueId, 3, '0', STR_PAD_LEFT);
            }
        }
        
        // If department is a string (name or code)
        if (is_string($department)) {
            // Try to find department in database
            try {
                $dept = Department::where('name', $department)
                    ->orWhere('code', $department)
                    ->first();
                
                if ($dept) {
                    if (method_exists($dept, 'formatQueueNumber')) {
                        return $dept->formatQueueNumber($queueId);
                    }
                    if (property_exists($dept, 'prefix')) {
                        return $dept->prefix . str_pad($queueId, 3, '0', STR_PAD_LEFT);
                    }
                }
            } catch (Exception $e) {
                // Fall through to default
            }
            
            // Fallback: use first letter of department name
            $prefix = strtoupper(substr($department, 0, 1));
            return $prefix . str_pad($queueId, 3, '0', STR_PAD_LEFT);
        }
        
        // Default fallback
        return 'Q' . str_pad($queueId, 3, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('formatWaitTime')) {
    /**
     * Format wait time in minutes to human readable format
     *
     * @param int $minutes
     * @return string
     */
    function formatWaitTime($minutes)
    {
        if ($minutes < 60) {
            return $minutes . ' min';
        }
        
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        
        if ($remainingMinutes === 0) {
            return $hours . ' hr' . ($hours > 1 ? 's' : '');
        }
        
        return $hours . ' hr' . ($hours > 1 ? 's' : '') . ' ' . $remainingMinutes . ' min';
    }
}

if (!function_exists('getDepartmentPrefix')) {
    /**
     * Get department prefix from various input types
     *
     * @param mixed $department
     * @return string
     */
    function getDepartmentPrefix($department)
    {
        if ($department instanceof Department && property_exists($department, 'prefix')) {
            return $department->prefix;
        }
        
        if (is_string($department)) {
            return strtoupper(substr($department, 0, 1));
        }
        
        return 'Q';
    }
}