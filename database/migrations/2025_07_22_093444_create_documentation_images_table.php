    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        public function up(): void
        {
            Schema::create('documentation_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('documentation_id')->constrained('documentation')->onDelete('cascade');
                $table->string('path_foto');
                $table->timestamps();
            });
        }

        public function down(): void
        {
            Schema::dropIfExists('documentation_images');
        }
    };
