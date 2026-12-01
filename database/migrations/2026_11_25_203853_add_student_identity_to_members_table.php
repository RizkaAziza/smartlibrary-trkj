
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('nim')->nullable()->unique();
            $table->string('jurusan')->nullable();
            $table->string('prodi')->nullable();
            $table->string('kelas')->nullable();
            $table->unsignedTinyInteger('semester')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropUnique(['nim']);

            $table->dropColumn([
                'nim',
                'jurusan',
                'prodi',
                'kelas',
                'semester',
            ]);
        });
    }
};
