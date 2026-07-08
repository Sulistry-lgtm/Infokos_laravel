<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kos', function (Blueprint $table) {
            $table->text('foto')->nullable()->change();
        });

        // Convert existing single strings to JSON arrays
        $koses = DB::table('kos')->whereNotNull('foto')->get();
        foreach ($koses as $kos) {
            $fotoStr = $kos->foto;
            // Only convert if it's not already a valid JSON array
            if (!Str::startsWith($fotoStr, '[')) {
                $jsonArray = json_encode([$fotoStr]);
                DB::table('kos')->where('id', $kos->id)->update(['foto' => $jsonArray]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kos', function (Blueprint $table) {
            $table->string('foto', 255)->nullable()->change();
        });
    }
};
