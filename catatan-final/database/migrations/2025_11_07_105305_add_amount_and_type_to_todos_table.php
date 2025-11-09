<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            if (!Schema::hasColumn('todos', 'amount')) {
                $table->decimal('amount', 15, 2)->default(0)->after('description');
            }
            if (!Schema::hasColumn('todos', 'type')) {
                $table->enum('type', ['pemasukan', 'pengeluaran'])->default('pemasukan')->after('amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            if (Schema::hasColumn('todos', 'amount')) {
                $table->dropColumn('amount');
            }
            if (Schema::hasColumn('todos', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};
