<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('surveys', 'description')) {
            Schema::table('surveys', function (Blueprint $table) {
                $table->text('description')->nullable()->after('subtitle');
            });
        }

        // Rebuild questions table so `type` supports single_choice, multiple_choice, and text in SQLite
        if (! Schema::hasColumn('questions', 'section')) {
            Schema::create('questions_new', function (Blueprint $table) {
                $table->id();
                $table->foreignId('survey_id')->constrained('surveys')->cascadeOnDelete();
                $table->string('section')->nullable();
                $table->unsignedInteger('order');
                $table->string('text');
                $table->string('type', 32)->default('single_choice');
                $table->boolean('is_required')->default(true);
                $table->boolean('allow_other')->default(false);
                $table->timestamps();

                $table->index(['survey_id', 'order']);
            });

            DB::statement('
                INSERT INTO questions_new (id, survey_id, section, "order", text, type, is_required, allow_other, created_at, updated_at)
                SELECT id, survey_id, NULL, "order", text, type, is_required, 0, created_at, updated_at
                FROM questions
            ');

            Schema::disableForeignKeyConstraints();
            Schema::drop('questions');
            Schema::rename('questions_new', 'questions');
            Schema::enableForeignKeyConstraints();
        }

        // Add student basic info, consent, and confirmation code columns to responses
        Schema::table('responses', function (Blueprint $table) {
            if (! Schema::hasColumn('responses', 'student_name')) {
                $table->string('student_name')->nullable()->after('survey_id');
                $table->string('university_id', 64)->nullable()->after('student_name');
                $table->string('university_name')->nullable()->after('university_id');
                $table->string('faculty_major')->nullable()->after('university_name');
                $table->string('academic_year', 64)->nullable()->after('faculty_major');
                $table->string('phone', 32)->nullable()->after('academic_year');
                $table->string('email')->nullable()->after('phone');
                $table->boolean('consent_accepted')->default(false)->after('email');
                $table->string('confirmation_code', 32)->nullable()->after('consent_accepted');
            }
        });

        // Rebuild answers table to drop the unique(response_id, question_id) constraint for multiple_choice support
        if (! Schema::hasColumn('answers', 'other_text')) {
            Schema::create('answers_new', function (Blueprint $table) {
                $table->id();
                $table->foreignId('response_id')->constrained('responses')->cascadeOnDelete();
                $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
                $table->foreignId('option_id')->nullable()->constrained('options')->nullOnDelete();
                $table->text('text_answer')->nullable();
                $table->text('other_text')->nullable();
                $table->timestamps();

                $table->index(['response_id', 'question_id']);
                $table->index(['question_id', 'option_id']);
            });

            DB::statement('
                INSERT INTO answers_new (id, response_id, question_id, option_id, text_answer, other_text, created_at, updated_at)
                SELECT id, response_id, question_id, option_id, text_answer, NULL, created_at, updated_at
                FROM answers
            ');

            Schema::disableForeignKeyConstraints();
            Schema::drop('answers');
            Schema::rename('answers_new', 'answers');
            Schema::enableForeignKeyConstraints();
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('surveys', 'description')) {
            Schema::table('surveys', function (Blueprint $table) {
                $table->dropColumn('description');
            });
        }
    }
};
