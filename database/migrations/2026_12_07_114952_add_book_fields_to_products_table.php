
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->string('author')->nullable()->after('name');

            $table->enum('book_type', ['physical', 'digital', 'both'])
                  ->default('physical')
                  ->after('unit');

            $table->string('pdf_file')->nullable()->after('image');

        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->dropColumn(['author', 'book_type', 'pdf_file']);

        });
    }
};
