<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (! Schema::hasColumn('settings', 'tagline')) {
                $table->string('tagline')->nullable()->after('title');
            }
            if (! Schema::hasColumn('settings', 'bio')) {
                $table->text('bio')->nullable()->after('tagline');
            }
            if (! Schema::hasColumn('settings', 'availability_status')) {
                $table->string('availability_status')->nullable()->after('bio');
            }
            if (! Schema::hasColumn('settings', 'resume_path')) {
                $table->string('resume_path')->nullable()->after('availability_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $columns = array_filter(
                ['tagline', 'bio', 'availability_status', 'resume_path'],
                fn (string $col) => Schema::hasColumn('settings', $col)
            );
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
