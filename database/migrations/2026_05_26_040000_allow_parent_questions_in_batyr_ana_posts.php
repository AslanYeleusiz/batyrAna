<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        match (DB::connection()->getDriverName()) {
            'sqlite' => $this->rebuildSqliteTable(nullable: true),
            default => DB::statement('ALTER TABLE batyr_ana_posts MODIFY title VARCHAR(255) NULL, MODIFY category VARCHAR(255) NULL, MODIFY excerpt TEXT NULL'),
        };
    }

    public function down(): void
    {
        DB::table('batyr_ana_posts')->whereNull('title')->update(['title' => 'Вопрос от родителя']);
        DB::table('batyr_ana_posts')->whereNull('category')->update(['category' => 'вопрос родителя']);
        DB::table('batyr_ana_posts')->whereNull('excerpt')->update(['excerpt' => DB::raw('body')]);

        match (DB::connection()->getDriverName()) {
            'sqlite' => $this->rebuildSqliteTable(nullable: false),
            default => DB::statement('ALTER TABLE batyr_ana_posts MODIFY title VARCHAR(255) NOT NULL, MODIFY category VARCHAR(255) NOT NULL, MODIFY excerpt TEXT NOT NULL'),
        };
    }

    private function rebuildSqliteTable(bool $nullable): void
    {
        DB::statement('PRAGMA foreign_keys=OFF');

        $title = $nullable ? 'title varchar null' : 'title varchar not null';
        $category = $nullable ? 'category varchar null' : 'category varchar not null';
        $excerpt = $nullable ? 'excerpt text null' : 'excerpt text not null';

        DB::statement(<<<SQL
CREATE TABLE batyr_ana_posts_new (
    id integer primary key autoincrement not null,
    user_id integer null,
    {$title},
    slug varchar not null,
    {$category},
    {$excerpt},
    body text not null,
    image varchar null,
    is_anonymous tinyint(1) not null default '0',
    status varchar not null default 'pending',
    comments_count integer not null default '0',
    created_at datetime null,
    updated_at datetime null,
    reading_time_minutes integer not null default '5',
    views_count integer not null default '0',
    thanks_count integer not null default '0',
    foreign key(user_id) references users(id) on delete set null
)
SQL);

        DB::statement(<<<SQL
INSERT INTO batyr_ana_posts_new (
    id, user_id, title, slug, category, excerpt, body, image, is_anonymous, status,
    comments_count, created_at, updated_at, reading_time_minutes, views_count, thanks_count
)
SELECT
    id, user_id, title, slug, category, excerpt, body, image, is_anonymous, status,
    comments_count, created_at, updated_at, reading_time_minutes, views_count, thanks_count
FROM batyr_ana_posts
SQL);

        DB::statement('DROP TABLE batyr_ana_posts');
        DB::statement('ALTER TABLE batyr_ana_posts_new RENAME TO batyr_ana_posts');
        DB::statement('CREATE UNIQUE INDEX batyr_ana_posts_slug_unique ON batyr_ana_posts (slug)');
        DB::statement('PRAGMA foreign_keys=ON');
    }
};
