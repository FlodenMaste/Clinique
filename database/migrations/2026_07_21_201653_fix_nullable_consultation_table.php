<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultation', function (Blueprint $table) {
            $table->text('diagnostic')->nullable()->change();
            $table->text('observation')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('consultation', function (Blueprint $table) {
            $table->text('diagnostic')->nullable(false)->change();
            $table->text('observation')->nullable(false)->change();
        });
    }
};