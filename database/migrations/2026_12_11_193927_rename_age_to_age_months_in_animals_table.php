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
        Schema::table('animals', function (Blueprint $table) {
            $table->renameColumn('age', 'age_months');
        });

        DB::table('animals')->update([
            'age_months' => DB::raw('age_months * 12')
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('animals')->update([
            'age_months' => DB::raw('age_months / 12')
        ]);
        
        Schema::table('animals', function (Blueprint $table) {
            $table->renameColumn('age_months', 'age');
        });
    }
};
