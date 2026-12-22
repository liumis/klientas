<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('claims')) {
            Schema::table('claims', function (Blueprint $table) {
                $columns = [
                    'claim_number',
                    'rental_vehicle_make',
                    'rental_vehicle_model',
                    'rental_vehicle_plates',
                    'odometer_start',
                    'fuel_level_start',
                ];

                foreach ($columns as $column) {
                    if (Schema::hasColumn('claims', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (! Schema::hasTable('settings')) {
            return;
        }

        DB::table('settings')
            ->where('scope', 'sharepoint')
            ->where('setting', 'sheet_name')
            ->where('value', 'Klientas registracija')
            ->update([
                'value' => 'Automatizacija Klientas',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (Schema::hasTable('claims')) {
            Schema::table('claims', function (Blueprint $table) {
                if (! Schema::hasColumn('claims', 'claim_number')) {
                    $table->string('claim_number')->default('')->after('repair_vehicle_plates');
                }

                if (! Schema::hasColumn('claims', 'rental_vehicle_make')) {
                    $table->string('rental_vehicle_make')->default('')->after('claim_number');
                }

                if (! Schema::hasColumn('claims', 'rental_vehicle_model')) {
                    $table->string('rental_vehicle_model')->default('')->after('rental_vehicle_make');
                }

                if (! Schema::hasColumn('claims', 'rental_vehicle_plates')) {
                    $table->string('rental_vehicle_plates')->default('')->after('rental_vehicle_model');
                }

                if (! Schema::hasColumn('claims', 'odometer_start')) {
                    $table->unsignedInteger('odometer_start')->nullable()->after('rental_vehicle_plates');
                }

                if (! Schema::hasColumn('claims', 'fuel_level_start')) {
                    $table->unsignedTinyInteger('fuel_level_start')->nullable()->after('odometer_start');
                }
            });
        }

        if (! Schema::hasTable('settings')) {
            return;
        }

        DB::table('settings')
            ->where('scope', 'sharepoint')
            ->where('setting', 'sheet_name')
            ->where('value', 'Automatizacija Klientas')
            ->update([
                'value' => 'Klientas registracija',
                'updated_at' => now(),
            ]);
    }
};
