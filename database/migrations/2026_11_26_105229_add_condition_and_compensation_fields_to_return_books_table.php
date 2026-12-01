<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('return_books', function (Blueprint $table) {
            $table->string('book_condition', 20)
                ->default('good')
                ->after('condition_note');

            $table->decimal('compensation_amount', 12, 2)
                ->default(0)
                ->after('book_condition');

            $table->string('compensation_status', 20)
                ->default('not_required')
                ->after('compensation_amount');

            $table->string('repair_status', 20)
                ->default('not_required')
                ->after('compensation_status');
        });
    }

    public function down(): void
    {
        Schema::table('return_books', function (Blueprint $table) {
            $table->dropColumn([
                'book_condition',
                'compensation_amount',
                'compensation_status',
                'repair_status',
            ]);
        });
    }
};