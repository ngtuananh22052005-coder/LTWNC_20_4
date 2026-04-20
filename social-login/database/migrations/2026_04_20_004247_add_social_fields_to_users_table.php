<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('student_id')->nullable()->after('name'); // Mã sinh viên
            $table->string('avatar')->nullable()->after('email');
            $table->string('provider')->nullable()->after('avatar');       // google | facebook
            $table->string('provider_id')->nullable()->after('provider');
            $table->string('password')->nullable()->change();              // Cho phép null vì đăng nhập social
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['student_id', 'avatar', 'provider', 'provider_id']);
            $table->string('password')->nullable(false)->change();
        });
    }
};
