<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The staff "create course" / "edit course" forms have always treated
 * Category as optional (validation: 'category_id' => 'nullable|exists:...',
 * and the form shows no required marker on it) — but the column itself was
 * created as a required foreignId, so leaving Category unselected throws a
 * raw "Column 'category_id' cannot be null" SQLSTATE[23000] error straight
 * at staff. This brings the database in line with what the app already
 * promises: category becomes truly optional, and a deleted category just
 * clears the course's category instead of blocking the delete.
 *
 * Raw SQL is used here (not ->nullable()->change()) because this project
 * does not have doctrine/dbal installed.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE i_c_t_courses DROP FOREIGN KEY i_c_t_courses_category_id_foreign');
        DB::statement('ALTER TABLE i_c_t_courses MODIFY category_id BIGINT UNSIGNED NULL');
        DB::statement(
            'ALTER TABLE i_c_t_courses
                ADD CONSTRAINT i_c_t_courses_category_id_foreign
                FOREIGN KEY (category_id) REFERENCES i_c_t_course_categories (id)
                ON DELETE SET NULL'
        );
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE i_c_t_courses DROP FOREIGN KEY i_c_t_courses_category_id_foreign');
        // NOTE: this will fail if any row has category_id = null by this point —
        // that's expected; assign those rows a real category before rolling back.
        DB::statement('ALTER TABLE i_c_t_courses MODIFY category_id BIGINT UNSIGNED NOT NULL');
        DB::statement(
            'ALTER TABLE i_c_t_courses
                ADD CONSTRAINT i_c_t_courses_category_id_foreign
                FOREIGN KEY (category_id) REFERENCES i_c_t_course_categories (id)'
        );
    }
};
