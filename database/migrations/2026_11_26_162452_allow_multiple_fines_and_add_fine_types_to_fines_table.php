<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Siapkan indeks pengganti agar foreign key tetap aman.
        Schema::table('fines', function (Blueprint $table) {
            $table->index('loan_id', 'fines_loan_id_index');
        });

        // Setelah indeks pengganti tersedia, hapus batasan unik lama.
        Schema::table('fines', function (Blueprint $table) {
            $table->dropUnique('fines_loan_id_unique');

            $table->string('fine_type', 20)
                ->default('late')
                ->after('loan_id');

            $table->foreignId('return_book_id')
                ->nullable()
                ->after('fine_type')
                ->unique()
                ->constrained('return_books')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('fines', function (Blueprint $table) {
            $table->dropForeign(['return_book_id']);
            $table->dropUnique('fines_return_book_id_unique');
            $table->dropColumn(['return_book_id', 'fine_type']);
        });

        Schema::table('fines', function (Blueprint $table) {
            $table->unique('loan_id', 'fines_loan_id_unique');
            $table->dropIndex('fines_loan_id_index');
        });
    }
};
