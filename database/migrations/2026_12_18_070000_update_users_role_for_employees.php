<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('customer')->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('admin_slot')->nullable()->unique();
        });
        $adminIds = DB::table('users')->where('role', 'admin') ->orderBy('id')->pluck('id');

        if ($adminIds->count() > 1) {
            DB::table('users') ->whereIn('id', $adminIds->slice(1)->all())->update(['role' => 'employee']);
        }

        if ($adminIds->isNotEmpty()) {
            DB::table('users') ->where('id', $adminIds->first())->update(['admin_slot' => 1]);
        }
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'employee')->update(['role' => 'customer']);

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['admin_slot']);
            $table->dropColumn('admin_slot');
            $table->enum('role', ['admin', 'customer'])->default('customer')->change();
        });
    }
};
