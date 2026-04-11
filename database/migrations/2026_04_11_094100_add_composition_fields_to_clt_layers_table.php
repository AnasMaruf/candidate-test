<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('clt_layers', function (Blueprint $table) {
            $table->unsignedSmallInteger('angle')->default(0)->after('width');
            $table->string('grade')->default('C24')->after('angle');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clt_layers', function (Blueprint $table) {
            $table->dropColumn(['angle', 'grade']);
        });
    }
};
