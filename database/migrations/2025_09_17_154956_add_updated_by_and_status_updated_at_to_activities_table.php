<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            if (!Schema::hasColumn('activities', 'updated_by')) {
                $table->string('updated_by')->nullable()->after('remark');
            }
            if (!Schema::hasColumn('activities', 'status_updated_at')) {
                $table->timestamp('status_updated_at')->nullable()->after('updated_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn(['updated_by', 'status_updated_at']);
        });
    }
};