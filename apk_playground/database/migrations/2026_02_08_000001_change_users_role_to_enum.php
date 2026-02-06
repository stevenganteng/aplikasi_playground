<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Opsi role yang boleh disimpan (dropdown di phpMyAdmin dan di aplikasi). */
    private const ALLOWED_ROLES = ['customer', 'owner', 'superadmin'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // Ubah nilai role yang tidak valid (mis. admin) ke 'customer' sebelum ubah kolom
            DB::table('users')
                ->whereNotIn('role', self::ALLOWED_ROLES)
                ->update(['role' => 'customer']);

            DB::statement(
                "ALTER TABLE users MODIFY COLUMN role ENUM('customer', 'owner', 'superadmin') NOT NULL DEFAULT 'customer'"
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(255) NOT NULL DEFAULT 'customer'");
        }
    }
};
