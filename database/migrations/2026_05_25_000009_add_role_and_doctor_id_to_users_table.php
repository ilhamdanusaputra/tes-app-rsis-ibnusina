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
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('admin')->after('email_verified_at');
            $table->foreignId('doctor_id')
                ->nullable()
                ->after('role')
                ->constrained()
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->index(['role', 'doctor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['role', 'doctor_id']);
            $table->dropConstrainedForeignId('doctor_id');
            $table->dropColumn('role');
        });
    }
};
