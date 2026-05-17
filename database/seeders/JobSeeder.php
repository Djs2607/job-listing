<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function Illuminate\Support\now;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


        
    public function run(): void
    {
         DB::table('job_listing')->insert([
                [   'title' => 'Software Developer',
                'salary' => '$70,000', 
                'description' => 'Responsible for designing, coding, testing, and maintaining software applications.', 
                'created_at' => now(),
                'updated_at' => now(),
                ],
           
                [   'title' => 'Web Developer',          
                    'salary' => '$65,000', 
                    'description' => 'Builds and maintains websites, ensuring functionality, performance, and user experience.' ,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],

                [ 'title' => 'Front-End Developer',    'salary' => '$68,000', 'description' => 'Implements visual and interactive elements of websites using HTML, CSS, and JavaScript.', 'created_at' => now(),
                    'updated_at' => now(),],
            [  'title' => 'Back-End Developer',     'salary' => '$72,000', 'description' => 'Manages server-side logic, databases, and APIs that power web applications.', 'created_at' => now(),
                    'updated_at' => now(),],
            [  'title' => 'Full-Stack Developer',   'salary' => '$80,000', 'description' => 'Handles both front-end and back-end development across the full web stack.', 'created_at' => now(),
                    'updated_at' => now(),],
            [  'title' => 'Data Analyst',           'salary' => '$60,000', 'description' => 'Analyzes data to support business decisions and identify trends.', 'created_at' => now(),
                    'updated_at' => now(),],
            [  'title' => 'Database Administrator', 'salary' => '$67,000', 'description' => 'Installs, configures, and maintains databases to ensure data integrity and availability.', 'created_at' => now(),
                    'updated_at' => now(),],
            [  'title' => 'Network Administrator',  'salary' => '$63,000', 'description' => 'Manages and maintains computer networks, ensuring uptime and security.', 'created_at' => now(),
                    'updated_at' => now(),],
            [ 'title' => 'Cybersecurity Analyst',  'salary' => '$75,000', 'description' => 'Manages and maintains computer networks, ensuring uptime and security.', 'created_at' => now(),
                    'updated_at' => now(),],
            [ 'title' => 'Mobile App Developer',   'salary' => '$73,000', 'description' => 'Designs and builds applications for iOS and Android mobile platforms.', 'created_at' => now(),
                    'updated_at' => now(),],
            [ 'title' => 'DevOps Engineer',        'salary' => '$85,000', 'description' => 'Bridges development and operations by automating deployment pipelines and infrastructure.', 'created_at' => now(),
                    'updated_at' => now(),],
            [ 'title' => 'Cloud Engineer',         'salary' => '$90,000', 'description' => 'Designs and manages cloud infrastructure using platforms like AWS, Azure, or GCP.', 'created_at' => now(),
                    'updated_at' => now(),],
            [ 'title' => 'IT Support Specialist',  'salary' => '$45,000', 'description' => 'Provides technical assistance and troubleshooting for hardware and software issues.', 'created_at' => now(),
                    'updated_at' => now(),],
            [ 'title' => 'Systems Analyst',        'salary' => '$62,000', 'description' => 'Evaluates and improves IT systems to align with business requirements.', 'created_at' => now(),
                    'updated_at' => now(),],
            [ 'title' => 'QA Engineer',            'salary' => '$58,000', 'description' => 'Tests software to identify bugs and ensure quality before release.', 'created_at' => now(),
                    'updated_at' => now(),]
        ]);    
    }
}
