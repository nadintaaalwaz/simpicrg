   <?php

   use Illuminate\Database\Migrations\Migration;
   use Illuminate\Database\Schema\Blueprint;
   use Illuminate\Support\Facades\Schema;

   return new class extends Migration {
       public function up(): void {
           Schema::create('divisions', function (Blueprint $table) {
               $table->id('id_divisi'); // Menambahkan kolom id_divisi
               $table->string('name'); // Menambahkan kolom name
               $table->timestamps(); // Menambahkan kolom created_at dan updated_at
           });
       }

       public function down(): void {
           Schema::dropIfExists('divisions');
       }
   };
   