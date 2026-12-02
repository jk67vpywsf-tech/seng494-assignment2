<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Database\Seeder;

class CourseCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $drNasser = Instructor::create([
            'name' => 'Dr. Nasser Al-Harbi',
            'email' => 'nasser@example.edu',
            'department' => 'Software Engineering',
        ]);

        $drReem = Instructor::create([
            'name' => 'Dr. Reem Al-Qahtani',
            'email' => 'reem@example.edu',
            'department' => 'Information Systems',
        ]);

        $drTariq = Instructor::create([
            'name' => 'Dr. Tariq Al-Otaibi',
            'email' => 'tariq@example.edu',
            'department' => 'Computer Science',
        ]);

        $courses = [
            [
                'code' => 'SENG 201',
                'title' => 'Object-Oriented Programming',
                'description' => 'Core principles of classes, inheritance, encapsulation, and polymorphism.',
                'credits' => 3,
                'instructor_id' => $drTariq->id,
            ],
            [
                'code' => 'SENG 240',
                'title' => 'Data Structures and Algorithms',
                'description' => 'Lists, trees, graphs, sorting, searching, and algorithm complexity analysis.',
                'credits' => 3,
                'instructor_id' => $drTariq->id,
            ],
            [
                'code' => 'SENG 310',
                'title' => 'Relational Database Systems',
                'description' => 'Entity-relationship modeling, normalization, SQL queries, and transactions.',
                'credits' => 3,
                'instructor_id' => $drReem->id,
            ],
            [
                'code' => 'SENG 325',
                'title' => 'Software Requirements Engineering',
                'description' => 'Eliciting, documenting, validating, and managing software requirements.',
                'credits' => 3,
                'instructor_id' => $drNasser->id,
            ],
            [
                'code' => 'SENG 350',
                'title' => 'Web Application Development',
                'description' => 'Building dynamic web applications using server-side and client-side technologies.',
                'credits' => 3,
                'instructor_id' => $drNasser->id,
            ],
            [
                'code' => 'SENG 380',
                'title' => 'Software Testing and Quality Assurance',
                'description' => 'Unit testing, integration testing, test automation, and software quality metrics.',
                'credits' => 3,
                'instructor_id' => $drReem->id,
            ],
            [
                'code' => 'SENG 410',
                'title' => 'Software Architecture and Design',
                'description' => 'Architectural patterns, modular design, maintainability, and scalability.',
                'credits' => 3,
                'instructor_id' => $drNasser->id,
            ],
            [
                'code' => 'SENG 430',
                'title' => 'Cloud and Distributed Systems',
                'description' => 'Distributed computing concepts, service architectures, and cloud deployment.',
                'credits' => 3,
                'instructor_id' => $drTariq->id,
            ],
            [
                'code' => 'SENG 460',
                'title' => 'Human-Computer Interaction',
                'description' => 'Usability principles, interface design, user research, and prototyping.',
                'credits' => 2,
                'instructor_id' => $drReem->id,
            ],
            [
                'code' => 'SENG 494',
                'title' => 'Enterprise Web Frameworks',
                'description' => 'Modern MVC architecture, routing, Blade templates, and Eloquent ORM.',
                'credits' => 3,
                'instructor_id' => $drNasser->id,
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}