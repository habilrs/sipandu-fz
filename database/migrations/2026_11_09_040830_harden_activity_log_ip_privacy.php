<?php

use App\Support\AuditPrivacy;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table): void {
            $table->string('ip_address', 64)->nullable()->change();
        });

        $pepper = (string) (config('audit.ip_pepper') ?: config('app.key'));
        if ($pepper === '') {
            throw new RuntimeException('Set APP_KEY or AUDIT_IP_PEPPER before migrating activity log privacy.');
        }

        $privacy = new AuditPrivacy;

        DB::table('activity_logs')
            ->orderBy('id')
            ->chunkById(500, function ($activityLogs) use ($privacy): void {
                foreach ($activityLogs as $activityLog) {
                    $changes = $activityLog->changes === null
                        ? null
                        : json_decode((string) $activityLog->changes, true);

                    $ipAddress = filter_var($activityLog->ip_address, FILTER_VALIDATE_IP)
                        ? $privacy->hashIp($activityLog->ip_address)
                        : null;

                    DB::table('activity_logs')
                        ->where('id', $activityLog->id)
                        ->update([
                            'ip_address' => $ipAddress,
                            'description' => $privacy->maskEmails($activityLog->description),
                            'changes' => $changes === null ? null : json_encode($privacy->maskEmails($changes)),
                        ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // IP hashes and masked values cannot be reversed to their original values.
    }
};
