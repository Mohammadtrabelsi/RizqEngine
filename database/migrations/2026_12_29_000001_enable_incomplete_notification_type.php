<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Shops that already saved their notification choices would otherwise have
     * the new "incomplete information" type switched off.
     */
    public function up(): void
    {
        foreach (DB::table('settings')->whereNotNull('notification_types')->get() as $settings) {
            $types = json_decode($settings->notification_types, true) ?: [];

            DB::table('settings')->where('id', $settings->id)->update([
                'notification_types' => json_encode(array_values(array_unique([...$types, 'incomplete']))),
            ]);
        }

        cache()->forget('settings');
    }

    public function down(): void {}
};
