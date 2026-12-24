# Learning Platform

A course management web application built with **Laravel 13**, **Inertia.js** and **Vue 3**. Users register, create courses, organize them into topics and lessons, and upload video for each lesson.


## Features

- **Authentication**: registration, login and logout, with routes protected by the `auth` middleware
- **Course management**: create, edit and delete courses. Each course belongs to the user who created it, and other users receive a `403` when they try to access it
- **Topics and lessons**: each course holds up to 2 topics, and each topic holds lessons
- **Lesson editing**: update lesson content and replace the video
- **Video upload and playback**: videos are stored on the public disk, shown with their file size, and removed from disk when the lesson is deleted
- **Single-page UI**: Inertia.js renders Vue 3 pages without a separate API layer
- **UI components**: shadcn-vue components styled with Tailwind CSS 4

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3+, Laravel 13, Eloquent ORM |
| Frontend | Vue 3 (Composition API), Inertia.js 3, Vite 8 |
| UI | Tailwind CSS 4, shadcn-vue, Lucide icons, vue-sonner |
| Database | MySQL (SQLite and PostgreSQL also work with Laravel) |
| Testing | PHPUnit 12 |

## Project structure

```
app/
├── Http/
│   ├── Controllers/        # Auth and user controllers
│   └── Middleware/         # HandleInertiaRequests
├── Models/                 # User, Course, Topic, Lesson, Comment, Project
└── Policies/               # UserPolicy
database/
├── factories/              # Model factories for seeding and tests
├── migrations/             # Schema for users, courses, topics, lessons, etc.
└── seeders/                # Sample users and courses
resources/
└── js/
    ├── Pages/              # Inertia pages: Auth, Courses, Lessons, Topics, Users
    ├── Shared/             # Layout, navigation, pagination
    └── components/         # LessonVideo and shadcn-vue UI components
routes/
└── web.php                 # Web routes
```

## Getting started

### Requirements

- PHP 8.3 or newer, with the usual Laravel extensions
- Composer
- Node.js and npm
- MySQL (or another database supported by Laravel)

### Installation

```bash
git clone https://github.com/Dogusfoki/learning-platform.git
cd learning-platform

composer install
cp .env.example .env
php artisan key:generate
```

Open `.env` and set your database connection (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Then run:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
```

### Running the app

Start the Laravel server and the Vite dev server in two terminals:

```bash
php artisan serve
npm run dev
```

Then open http://localhost:8000.

Seeded test accounts are created by `UserSeeder`. Check that file for the email and password.

## Running tests

```bash
php artisan test
```

## Notes

- Video uploads are stored on the `public` disk. Run `php artisan storage:link` once so they can be played in the browser.
- The `.env` file is not committed. Use `.env.example` as the template.

## What I learned

- Building a full-stack app with Inertia, which keeps Laravel routing and controllers while Vue renders the pages
- Protecting resources per user with ownership checks
- Managing file uploads and cleaning up files when related records are deleted
- Structuring a Laravel app with Eloquent relationships (course → topic → lesson)

## Author

**Dogus Foki**: [GitHub](https://github.com/Dogusfoki) · [LinkedIn](https://linkedin.com/in/dogus-foki)
