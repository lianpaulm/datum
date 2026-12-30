<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $sqlite = DB::connection()->getDriverName() === 'sqlite';
        $resolutionCheck = 'check (completed_at is null or skipped_at is null)';

        Schema::create('project_stages', function (Blueprint $table) use ($sqlite, $resolutionCheck) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->rawColumn('stage', 'tinyint unsigned check (stage between 1 and 9)');
            $table->timestamp('completed_at')->nullable();

            // SQLite requires the check at creation; MySQL requires a table check for two columns.
            if ($sqlite) {
                $table->rawColumn('skipped_at', "datetime {$resolutionCheck}")->nullable();
            } else {
                $table->timestamp('skipped_at')->nullable();
            }

            $table->timestamps();
            $table->unique(['project_id', 'stage']);
        });

        if (! $sqlite) {
            DB::statement("alter table project_stages add constraint project_stages_resolution_check {$resolutionCheck}");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_stages');
    }
};
