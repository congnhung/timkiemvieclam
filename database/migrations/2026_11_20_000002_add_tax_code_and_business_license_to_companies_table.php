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
        if (Schema::hasTable('companies')) {
            Schema::table('companies', function (Blueprint $table) {
                if (!Schema::hasColumn('companies', 'tax_code')) {
                    $table->string('tax_code', 50)->nullable()->after('company_name');
                }
                if (!Schema::hasColumn('companies', 'business_license')) {
                    $table->string('business_license', 255)->nullable()->after('tax_code');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('companies')) {
            Schema::table('companies', function (Blueprint $table) {
                if (Schema::hasColumn('companies', 'tax_code')) {
                    $table->dropColumn('tax_code');
                }
                if (Schema::hasColumn('companies', 'business_license')) {
                    $table->dropColumn('business_license');
                }
            });
        }
    }
};
