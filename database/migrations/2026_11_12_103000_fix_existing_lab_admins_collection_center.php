<?php

use App\Models\CollectionCenter;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fix existing lab admins who were mistakenly linked to collection centers.
     */
    public function up(): void
    {
        // 1. Ensure lab_admin role exists
        $labAdminRole = Role::firstOrCreate(['name' => 'lab_admin', 'guard_name' => 'web']);

        // 2. Find all main collection centers (default CC created on onboarding)
        $mainCenters = CollectionCenter::where('is_main_lab', true)->get();

        foreach ($mainCenters as $center) {
            if ($center->user_id) {
                $user = User::find($center->user_id);
                if ($user) {
                    // Restore lab_admin role if missing
                    if (! $user->hasRole('lab_admin')) {
                        $user->assignRole($labAdminRole);
                    }
                    // Remove collection_center role if mistakenly assigned
                    if ($user->hasRole('collection_center')) {
                        $user->removeRole('collection_center');
                    }
                    // Remove collection_center_id from user
                    $user->update(['collection_center_id' => null]);
                }
                // Unlink user from main collection center record
                $center->update(['user_id' => null]);
            }
        }

        // 3. For any user with lab_admin role, ensure collection_center_id is NULL
        $labAdmins = User::role('lab_admin')->whereNotNull('collection_center_id')->get();
        foreach ($labAdmins as $admin) {
            $admin->update(['collection_center_id' => null]);
        }

        // 4. Clear Spatie permission cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reversal needed as this is a data integrity correction
    }
};

