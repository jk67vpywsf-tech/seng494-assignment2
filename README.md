# SENG 494 Assignment 2 - Laravel Course Catalog

## Setup Commands

git clone https://github.com/jk67vpywsf-tech/seng494-assignment2.git
cd seng494-assignment2
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

## Application & Request Lifecycle

When a user visits /courses or /courses/{id}, the request enters public/index.php and passes through Laravel's HTTP kernel to routes/web.php, which dispatches to CourseController (index or show). The controller uses Eloquent models (Course and Instructor) and their relationships to load data and renders the Blade views (resources/views/courses/index.blade.php and show.blade.php) as the HTTP response.

## AI-Use Statement

An AI assistant was used as a study and coding aid to explain concepts, structure code, troubleshoot commands, and draft documentation. All code, database setup, routes, views, and final outputs were reviewed and tested locally before submission.
