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
        $table->string('nis_nip', 30)->unique()->after('name');
        $table->string('department', 100)->nullable()->after('email');
        $table->enum('role', ['admin', 'petugas', 'murid'])
            ->default('murid')
            ->after('department');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::table('users', function (Blueprint $table) {
        $table->dropUnique(['nis_nip']);
        $table->dropColumn(['nis_nip', 'department', 'role']);
    });
}
};
