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
        Schema::table('clt_layups', function (Blueprint $table) {
            $table->string('thickness')->nullable()->after('name');
            $table->unsignedTinyInteger('ply_count')->default(1)->after('thickness');
            $table->string('species_grade')->nullable()->after('ply_count');
            $table->string('revision')->default('Rev 1')->after('species_grade');
            $table->string('status')->default('draft')->after('revision');
            $table->string('primary_contact')->nullable()->after('status');
            $table->string('location')->nullable()->after('primary_contact');
            $table->string('material_certification')->nullable()->after('location');
            $table->date('audit_date')->nullable()->after('material_certification');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clt_layups', function (Blueprint $table) {
            $table->dropColumn([
                'thickness',
                'ply_count',
                'species_grade',
                'revision',
                'status',
                'primary_contact',
                'location',
                'material_certification',
                'audit_date',
            ]);
        });
    }
};
