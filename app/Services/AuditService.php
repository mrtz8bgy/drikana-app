<?php
namespace App\Services;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
class AuditService {
    public static function log(string $action, string $module, $record=null, $old=null, $new=null, $reason=null): void {
        $req = request();
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action, 'module' => $module,
            'record_type' => $record ? get_class($record) : null,
            'record_id' => $record?->id ?? null,
            'old_values' => $old ? json_encode($old, JSON_UNESCAPED_UNICODE) : null,
            'new_values' => $new ? json_encode($new, JSON_UNESCAPED_UNICODE) : null,
            'reason' => $reason,
            'ip_address' => $req?->ip(),
            'user_agent' => $req?->userAgent(),
        ]);
    }
}
