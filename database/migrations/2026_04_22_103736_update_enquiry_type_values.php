<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE enquiries MODIFY COLUMN enquiry_type ENUM('contact', 'enquiry', 'demo_request', 'website') NOT NULL DEFAULT 'contact'");
        } elseif (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE enquiries DROP CONSTRAINT IF EXISTS enquiries_enquiry_type_check');

            // Change the column to include 'website'
            DB::statement("ALTER TABLE enquiries ADD CONSTRAINT enquiries_enquiry_type_check CHECK (enquiry_type IN ('contact', 'enquiry', 'demo_request', 'website'))");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE enquiries MODIFY COLUMN enquiry_type ENUM('contact', 'enquiry', 'demo_request') NOT NULL DEFAULT 'contact'");
        } elseif (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE enquiries DROP CONSTRAINT IF EXISTS enquiries_enquiry_type_check');
            DB::statement("ALTER TABLE enquiries ADD CONSTRAINT enquiries_enquiry_type_check CHECK (enquiry_type IN ('contact', 'enquiry', 'demo_request'))");
        }
    }
};
