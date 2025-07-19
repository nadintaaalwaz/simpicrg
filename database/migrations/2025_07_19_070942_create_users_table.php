   <?php

   use Illuminate\Database\Migrations\Migration;
   use Illuminate\Database\Schema\Blueprint;
   use Illuminate\Support\Facades\Schema;

   return new class extends Migration
   {
       public function up(): void
       {
           Schema::create('users', function (Blueprint $table) {
               $table->id('id_user'); // Menambahkan kolom id_user
               $table->string('nama', 100); // Menambahkan kolom nama
               $table->string('email', 100)->unique(); // Menambahkan kolom email
               $table->string('jenis_kelamin', 10)->nullable(); // Menambahkan kolom jenis_kelamin
               $table->string('password'); // Menambahkan kolom password
               $table->string('foto_profile')->nullable(); // Menambahkan kolom foto_profile
               $table->unsignedBigInteger('divisi_id')->nullable(); // Menambahkan kolom divisi_id
               $table->enum('role', ['superadmin', 'admin', 'karyawan'])->default('karyawan'); // Menambahkan kolom role
               $table->timestamps(); // Menambahkan kolom created_at dan updated_at

               // Menambahkan foreign key constraint
               $table->foreign('divisi_id')
                   ->references('id_divisi')
                   ->on('divisions')
                   ->nullOnDelete();
           });
       }

       public function down(): void
       {
           Schema::dropIfExists('users');
       }
   };
   