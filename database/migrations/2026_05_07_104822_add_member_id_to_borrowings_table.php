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
        Schema::table('borrowings', function (Blueprint $table) {
            $table->foreignId('member_id')->nullable()->after('id');
            $table->foreign('member_id')->references('id')->on('members')->onDelete('cascade');
            
            // Rename borrowed_at to borrow_date for consistency
            $table->renameColumn('borrowed_at', 'borrow_date');
            $table->renameColumn('returned_at', 'return_date');
        });
    }

    /**
     * Reverse the migration.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropForeign(['member_id']);
            $table->dropColumn('member_id');
            
            // Rename back to original
            $table->renameColumn('borrow_date', 'borrowed_at');
            $table->renameColumn('return_date', 'returned_at');
        });
    }
};
