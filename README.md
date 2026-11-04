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
as described in the `.env.example` file. Then, run the migrations to set up the database schema.

Do not forget to generate the application key using the command:

```bash
php artisan key:generate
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
