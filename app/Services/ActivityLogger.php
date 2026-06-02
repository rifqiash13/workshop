<?php

namespace App\Services;

use App\Models\ActivityLog;

class ActivityLogger
{
    /**
     * Log an activity.
     *
     * @param string $action
     * @param string|null $description
     * @return ActivityLog|null
     */
    public static function log(string $action, ?string $description = null): ?ActivityLog
    {
        try {
            return ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'description' => $description,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Silently fail if logging fails so it doesn't break the application
            \Log::error('Failed to log activity: ' . $e->getMessage());
            return null;
        }
    }
}
