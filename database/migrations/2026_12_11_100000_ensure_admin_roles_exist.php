<?php

use App\Support\RoleAccess;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        foreach (RoleAccess::canonicalRoles() as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }
    }

    public function down(): void
    {
        // Keep roles intact on rollback to avoid breaking user assignments.
    }
};
