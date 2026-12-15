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

## Features (Sprint 9)

- Complete model of the fractal images: title, description, command line, dimension, category (Julia, Mandelbrot or
  Libre), author, creation date, thumbnail and large image.
- Submission form (`/images/create`, route name: `images.create`), reserved to authenticated users and reachable from
  the profile page. The uploaded files are stored in `storage/app/public/images/thumbnail` and
  `storage/app/public/images/large`; only their paths are saved in the database.
- List of the images submitted by a user on their profile page.

The uploaded images are limited to 1 MB (thumbnail) and 2 MB (large image), which matches the default
`upload_max_filesize` of PHP (2 MB). To accept larger files, raise `upload_max_filesize` and `post_max_size` in
`php.ini`, then the limits of `App\Http\Requests\StoreImageRequest`.

## Features (Sprint 10)

- Details page of an image (`/images/{image}`, route name: `images.show`), open to everyone: large image, title,
  description, command line, dimension, category, author and creation date. The image cards of the home and profile
  pages link to this page.
- Reviews (a text and a rating from 1 to 5) given by the authenticated users on the details page, displayed from the
  most recent to the oldest.
- A user gives at most one review per image (unique index) and cannot review their own image. Only the author of a
  review can update or delete it, as well as the administrators (`App\Policies\ReviewPolicy`).

## Features (Sprint 11)

- Catalogue of all the submitted images (`/images`, route name: `images.index`), paginated, from the most recent to
  the oldest.
- Ranking of the best rated images (`/classement`, route name: `ranking`), by average rating, with the number of
  reviews of each image.
- Both pages can be filtered by category (`?category=julia`, `mandelbrot` or `libre`), are open to everyone and link
  to the details page of each image.
- The average rating of an image is computed from its reviews (it is no longer stored in the database).

## Team

This project has been developed by:

- Beauvais Maxence (initials: BM)
- Dubreucq Kevin (initials: DK)
- Vanstraceele Lucas (initials: VL)
- Barloy Thomas (initials: BT)

