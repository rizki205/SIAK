<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('jurnal_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jurnal_id')->constrained('jurnals')->onDelete('cascade');
            $table->string('akun');
            $table->decimal('jumlah', 15, 2);
            $table->enum('tipe', ['debit', 'kredit']);
            $table->timestamps();
        });
        
        // Modifikasi tabel jurnals (hapus kolom yang tidak perlu)
        Schema::table('jurnals', function (Blueprint $table) {
            $table->dropColumn(['akun_debit', 'akun_kredit', 'jumlah']);
        });
    }

    public function down()
    {
        Schema::table('jurnals', function (Blueprint $table) {
            $table->string('akun_debit');
            $table->string('akun_kredit');
            $table->decimal('jumlah', 15, 2);
        });
        
        Schema::dropIfExists('jurnal_details');
    }
};