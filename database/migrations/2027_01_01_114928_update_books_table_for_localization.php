<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('author_ar')->nullable()->after('title');
            $table->string('author_en')->nullable()->after('author_ar');
            $table->text('description_ar')->nullable()->after('author_en');
            $table->text('description_en')->nullable()->after('description_ar');
        });

        // نقل البيانات القديمة إلى الأعمدة الجديدة قبل حذف القديمة
        DB::table('books')->update([
            'author_ar' => DB::raw('author'),
            'author_en' => DB::raw('author'),
            'description_ar' => DB::raw('description'),
            'description_en' => DB::raw('description'),
        ]);

        Schema::table('books', function (Blueprint $table) {
            $table->string('author_ar')->nullable(false)->change();
            $table->string('author_en')->nullable(false)->change();
            $table->dropColumn(['author', 'description']);
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('author')->nullable()->after('title');
            $table->text('description')->nullable()->after('author');
        });

        DB::table('books')->update([
            'author' => DB::raw('author_ar'),
            'description' => DB::raw('description_ar'),
        ]);

        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['author_ar', 'author_en', 'description_ar', 'description_en']);
        });
    }
};
