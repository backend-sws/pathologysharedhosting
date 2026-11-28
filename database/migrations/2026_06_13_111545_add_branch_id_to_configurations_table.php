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
        Schema::table('configurations', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('company_id')->constrained()->cascadeOnDelete();
            // Create the new composite unique index before dropping the old one so MySQL FK on company_id retains an index
            $table->unique(['company_id', 'branch_id', 'config_key']);
            $table->dropUnique(['company_id', 'config_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('configurations', function (Blueprint $table) {
            $table->unique(['company_id', 'config_key']);
            $table->dropUnique(['company_id', 'branch_id', 'config_key']);
            $table->dropForeign(['branch_id']);
            $table->dropColumn('branch_id');
        });
    }
};
