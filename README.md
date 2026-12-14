# Fractalens Concours

A Laravel application for managing the Fractalens Concours.

Actually, this is a fork of the Laravel framework itself, with some modifications to suit the needs of the Fractalens
Concours application.

- Fortify is used for authentication and user management.
- The application is configured to use a Sqlite database, and the database connection settings can be found in the
  `.env.example` file (use french locale).
- The application uses Tailwind CSS for styling, and the frontend assets are built using Vite.
- The application is configured to use Alpine.js for interactivity, and Font Awesome for icons.

To get started, clone the repository, install the dependencies (PHP and Node.js), and set up the environment variables
as described in the `.env.example` file to match your local setup in `.env` file. Then, run the migrations to set up the
database schema.

Do not forget to generate the application key using the command:

```bash
php artisan key:generate
```

Do not forget to run the migrations to set up the database schema:

```bash
php artisan migrate
```

After that, you can start the development server and access the application in your browser.

Use the following command to start the development server:

```bash
php artisan serve
```

Or (if you prefer to use Vite for hot module replacement):

```bash
composer run dev
```

To get fake data (users, a test administrator and fractal images with generated thumbnails), seed the database and
create the link to the public storage (needed to display the thumbnails):

```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

## Features (Sprint 8)

- Home page (`/`, route name: `home`), accessible to everyone: presentation of the contest, its rules, a random
  selection of submitted images (title, author, average rating) and, for an authenticated user, their own images.
- Registration, login and logout with Fortify.
- Profile management (personal information and password), reserved to authenticated users.
- Administrator role (`admin` attribute on `User`): an administrator can edit any profile.
- Layouts and reusable Blade components (`resources/views/components`).
- Information system: see `attendus/systeme-information.md`.

## Team

This project has been developed by:

- Beauvais Maxence (initials: BM)
- Dubreucq Kevin (initials: DK)
- Vanstraceele Lucas (initials: VL)
- Barloy Thomas (initials: BT)

