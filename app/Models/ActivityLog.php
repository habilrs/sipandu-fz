<?php

namespace App\Models;

use App\Support\AuditPrivacy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'changes',
        'ip_address',
        'created_at',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $activityLog): void {
            $privacy = app(AuditPrivacy::class);
            $activityLog->ip_address = $privacy->hashIp($activityLog->ip_address);
            $activityLog->description = $privacy->maskEmails($activityLog->description);
            $activityLog->changes = $privacy->maskEmails($activityLog->changes);
        });
    }

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
