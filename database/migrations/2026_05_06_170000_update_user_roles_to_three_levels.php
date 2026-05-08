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
            // Update the role column to support three roles
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'librarian', 'borrower'])->default('borrower')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->string('address')->nullable()->after('phone');
            $table->date('membership_date')->nullable()->after('address');
            $table->date('membership_expiry')->nullable()->after('membership_date');
            $table->boolean('is_active')->default(true)->after('membership_expiry');
            $table->string('membership_id')->unique()->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'membership_date', 'membership_expiry', 'is_active', 'membership_id']);
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['librarian', 'assistant'])->default('assistant')->after('email');
        });
    }
};
