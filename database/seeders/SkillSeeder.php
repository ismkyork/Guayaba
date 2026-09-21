<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            // Frontend
            'Vue.js', 'React', 'Angular', 'Svelte', 'HTML5', 'CSS3', 'Tailwind CSS', 'Bootstrap', 'JavaScript', 'TypeScript', 'Next.js', 'Nuxt.js',
            // Backend
            'PHP', 'Laravel', 'Symfony', 'Node.js', 'Express.js', 'NestJS', 'Python', 'Django', 'FastAPI', 'Ruby on Rails', 'Java', 'Spring Boot', 'C#', '.NET', 'Go', 'Rust',
            // Bases de Datos
            'MySQL', 'PostgreSQL', 'SQLite', 'MongoDB', 'Redis', 'MariaDB', 'Oracle', 'SQL Server', 'Firebase', 'Supabase',
            // DevOps & Cloud
            'Docker', 'Kubernetes', 'AWS', 'Google Cloud', 'Microsoft Azure', 'DigitalOcean', 'Linux', 'Nginx', 'Apache', 'CI/CD', 'GitHub Actions', 'Terraform',
            // Móvil
            'Flutter', 'React Native', 'Swift', 'Kotlin', 'iOS Development', 'Android Development', 'Ionic',
            // Herramientas & Metodologías
            'Git', 'GitHub', 'GitLab', 'Bitbucket', 'Scrum', 'Agile', 'Jira', 'Trello', 'Figma', 'UI/UX Design', 'Postman', 'GraphQL', 'REST API', 'WebSockets'
        ];

        $now = Carbon::now();
        $data = [];

        foreach ($skills as $skill) {
            $data[] = [
                'name' => $skill,
                'slug' => Str::slug($skill),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Usamos insertOrIgnore para que, si corres el seeder dos veces, no duplique ni dé error
        DB::table('skills')->insertOrIgnore($data);
    }
}