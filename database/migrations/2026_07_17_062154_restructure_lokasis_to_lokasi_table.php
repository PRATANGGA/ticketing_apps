<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Steps:
     * 1. Drop FK from events.lokasi_id → lokasis
     * 2. Create new `lokasi` table (id, nama_lokasi, aktif, timestamps)
     * 3. Migrate existing data from lokasis → lokasi
     * 4. Update events.lokasi_id to reference new `lokasi` table
     * 5. Drop old `lokasis` table
     */
    public function up(): void
    {
        // 1. Drop FK constraint from events table
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
        });

        // 2. Create new lokasi table
        Schema::create('lokasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->char('aktif', 1)->default('Y');
            $table->timestamps();
        });

        // 3. Migrate data from lokasis → lokasi (map nama → nama_lokasi)
        $lokasis = DB::table('lokasis')->get();
        foreach ($lokasis as $row) {
            DB::table('lokasi')->insert([
                'id'          => $row->id,
                'nama_lokasi' => $row->nama,
                'aktif'       => 'Y',
                'created_at'  => $row->created_at,
                'updated_at'  => $row->updated_at,
            ]);
        }

        // 4. Re-add FK on events.lokasi_id → lokasi.id
        Schema::table('events', function (Blueprint $table) {
            $table->foreign('lokasi_id')
                  ->references('id')
                  ->on('lokasi')
                  ->nullOnDelete();
        });

        // 5. Drop old lokasis table
        Schema::dropIfExists('lokasis');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Drop FK from events
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
        });

        // 2. Recreate lokasis table
        Schema::create('lokasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->timestamps();
        });

        // 3. Migrate data back
        $lokasi = DB::table('lokasi')->get();
        foreach ($lokasi as $row) {
            DB::table('lokasis')->insert([
                'id'         => $row->id,
                'nama'       => $row->nama_lokasi,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
        }

        // 4. Re-add FK to lokasis
        Schema::table('events', function (Blueprint $table) {
            $table->foreign('lokasi_id')
                  ->references('id')
                  ->on('lokasis')
                  ->nullOnDelete();
        });

        // 5. Drop lokasi table
        Schema::dropIfExists('lokasi');
    }
};
