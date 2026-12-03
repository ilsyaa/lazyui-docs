<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('department_id')->nullable()->after('id')->constrained('departments')->nullOnDelete();
            $table->string('role', 40)->default('Viewer')->after('email')->index();
            $table->string('status', 20)->default('active')->after('role')->index();
            $table->unsignedInteger('salary')->default(4500)->after('status');
            $table->date('joined_at')->nullable()->after('salary')->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['role']);
            $table->dropIndex(['status']);
            $table->dropIndex(['joined_at']);
            $table->dropConstrainedForeignId('department_id');
            $table->dropColumn(['role', 'status', 'salary', 'joined_at']);
        });
    }
};
