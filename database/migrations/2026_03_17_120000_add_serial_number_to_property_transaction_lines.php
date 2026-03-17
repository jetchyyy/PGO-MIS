<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('property_transaction_lines', function (Blueprint $table): void {
            if (! Schema::hasColumn('property_transaction_lines', 'serial_number')) {
                $table->text('serial_number')->nullable()->after('property_no');
            }
        });
    }

    public function down(): void
    {
        Schema::table('property_transaction_lines', function (Blueprint $table): void {
            if (Schema::hasColumn('property_transaction_lines', 'serial_number')) {
                $table->dropColumn('serial_number');
            }
        });
    }
};
