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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'company_description')) {
                $table->mediumText('company_description')->nullable()->after('company_website');
            }
            if (!Schema::hasColumn('users', 'company_size')) {
                $table->string('company_size', 100)->nullable()->after('company_description');
            }
            if (!Schema::hasColumn('users', 'company_industry')) {
                $table->string('company_industry', 150)->nullable()->after('company_size');
            }
            if (!Schema::hasColumn('users', 'company_cover')) {
                $table->string('company_cover', 255)->nullable()->after('company_industry');
            }
            if (!Schema::hasColumn('users', 'company_facebook')) {
                $table->string('company_facebook', 255)->nullable()->after('company_cover');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'company_description',
                'company_size',
                'company_industry',
                'company_cover',
                'company_facebook',
            ]);
        });
    }
};
