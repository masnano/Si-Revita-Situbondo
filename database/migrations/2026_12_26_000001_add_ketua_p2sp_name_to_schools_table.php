<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            if (!Schema::hasColumn('schools', 'ketua_p2sp_name')) {
                $table->string('ketua_p2sp_name')->nullable()->after('treasurer_nip');
            }
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            if (Schema::hasColumn('schools', 'ketua_p2sp_name')) {
                $table->dropColumn('ketua_p2sp_name');
            }
        });
    }
};
