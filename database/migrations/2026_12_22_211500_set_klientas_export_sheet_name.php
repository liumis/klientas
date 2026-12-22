<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $exists = DB::table('settings')
            ->where('scope', 'sharepoint')
            ->where('setting', 'sheet_name')
            ->exists();

        if ($exists) {
            DB::table('settings')
                ->where('scope', 'sharepoint')
                ->where('setting', 'sheet_name')
                ->update([
                    'value' => 'Klientas registracija',
                    'updated_at' => now(),
                ]);

            return;
        }

        DB::table('settings')->insert([
            'scope' => 'sharepoint',
            'setting' => 'sheet_name',
            'value' => 'Klientas registracija',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        DB::table('settings')
            ->where('scope', 'sharepoint')
            ->where('setting', 'sheet_name')
            ->update([
                'value' => 'Automatizacija Klientas',
                'updated_at' => now(),
            ]);
    }
};
