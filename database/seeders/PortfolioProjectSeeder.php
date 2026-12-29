<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class PortfolioProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Odin Recipes',
                'description' => 'A simple recipe website created using HTML, featuring multiple recipe pages, images, and navigation links.',
                'category' => 'Web Development',
                'technologies' => 'HTML | Git | GitHub',
                'project_url' => 'https://github.com/raffylerona-dataan/odin-recipes',
                'image_url' => '/images/projects/odin-recipes.png',
            ],
            [
                'title' => 'Secure Enrollment Database',
                'description' => 'A PostgreSQL database project that uses SQL views and role-based permissions to control access to student information.',
                'category' => 'Database',
                'technologies' => 'PostgreSQL | SQL',
                'project_url' => '/images/projects/secure-enrollment.png',
                'image_url' => '/images/projects/secure-enrollment.png',
            ],
            [
                'title' => 'PrivacyLens',
                'description' => 'A Python project that detects multiple faces in a photo and allows users to conceal selected faces for privacy protection.',
                'category' => 'Computer Vision',
                'technologies' => 'Python | OpenCV',
                'project_url' => '/images/projects/privacylens.png',
                'image_url' => '/images/projects/privacylens.png',
            ],
        ];

        foreach ($projects as $project) {
            Project::firstOrCreate(['title' => $project['title']], $project);
        }
    }
}
