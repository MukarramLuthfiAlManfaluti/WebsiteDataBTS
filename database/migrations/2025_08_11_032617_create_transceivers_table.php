// database/migrations/XXXX_XX_XX_XXXXXX_create_transceivers_table.php

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transceivers', function (Blueprint $table) {
            $table->id();
            
            // 🎯 SITE INFORMATION (NULLABLE WITH DEFAULT)
            $table->string('site_id', 100)->nullable()->unique();
            $table->string('site_name', 255)->nullable()->default(null); // ✅ EXPLICIT DEFAULT
            
            // 🔢 NUMBERING (NULLABLE WITH DEFAULT)
            $table->string('no', 100)->nullable()->default(null); // ✅ EXPLICIT DEFAULT
            
            // 🏢 TOWER INFORMATION (REQUIRED)
            $table->string('pemilik_menara', 255);
            
            // 📍 LOCATION INFORMATION (REQUIRED)
            $table->text('alamat');
            $table->unsignedBigInteger('administrative_region_id');
            
            // 🌍 GPS COORDINATES (NULLABLE WITH DEFAULT)
            $table->decimal('latitude', 10, 6)->nullable()->default(null); // ✅ EXPLICIT DEFAULT
            $table->decimal('longitude', 10, 6)->nullable()->default(null); // ✅ EXPLICIT DEFAULT
            
            // 🎯 STATUS (REQUIRED WITH DEFAULT)
            $table->enum('status', [
                'Aktif', 
                'Tidak Aktif', 
                'Dalam Perbaikan', 
            ])->default('Aktif'); 
            
            $table->timestamps();
            
            // 🔗 FOREIGN KEY CONSTRAINTS
            $table->foreign('administrative_region_id')
                  ->references('id')
                  ->on('administrative_regions')
                  ->onDelete('cascade');
                  
            // 📊 INDEXES FOR PERFORMANCE
            $table->index('site_id');
            $table->index('status');
            $table->index('administrative_region_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transceivers');
    }
};