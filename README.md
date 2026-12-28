# IT110 Final Project — Personal Portfolio

A full-stack personal portfolio web application built with **Laravel 11**, **Vue 3 (Inertia.js)**, and **MySQL**. Visitors can browse the public portfolio and submit inquiries through a rate-limited contact form, while the authenticated portfolio owner manages projects, uploaded thumbnails, and incoming messages from a protected admin panel.

- **Repository:** https://github.com/hernandsss312-dotcom/IT-110-Final-Project
- **Author:** Kharl Bryan H. Gaborno
- **Course:** IT110 (Final Project)

> **Note on Hosting:** This project runs locally via Laragon / `php artisan serve`. The optional **Host Your Application** bonus module was skipped; the **Contact and Inbox** bonus module is implemented.

---

## Features

### Public Site
- **Portfolio Homepage (`/`)** — Displays profile photo, skills, education table, and dynamically loaded project cards from MySQL (title, category, description, thumbnail, and **View Project** link).
- **Contact Form (`#contact` / `POST /contact`)** *(Bonus Module)* — Lets visitors submit their name, email address, and message. Validated on the backend, saved to MySQL (`messages`), and rate-limited with `throttle:5,1` (5 submissions per minute).

### Protected Admin Panel (`auth` + `verified`)
Unauthenticated visitors attempting to access `/dashboard`, `/projects`, or `/messages` are redirected to `/login`.

- **Dashboard (`/dashboard`)** — Displays live counts for total projects, total messages, and unread messages synced with MySQL, plus the five most recent message submissions. Includes a **View Portfolio (`/`)** link in the sidebar footer.
- **Project Management CRUD (`/projects`)**
  - **Create:** Submits via Inertia `useForm` (`forceFormData: true`) with optional JPG, PNG, or WebP thumbnail uploads (max 2 MB), validated and stored on the `public` disk under `storage/app/public/projects` (path saved in `image_path`).
  - **Update:** Loads an existing project back into the form via a spoofed `PUT` request; replacing or removing a thumbnail deletes the old file from disk to avoid orphaned files.
  - **Delete:** Deletes both the database record and its stored thumbnail file.
- **Private Messages Inbox (`/messages`)** *(Bonus Module)* — View incoming contact submissions, toggle **Read/Unread** status (updating `read_at`), and delete messages. Changes reflect immediately in the `/dashboard` counters.

---

## Tech Stack

- **Backend:** Laravel 11 (PHP)
- **Frontend:** Vue 3, Inertia.js, Vite
- **Database:** MySQL
- **Local Environment:** Laragon (`php artisan serve` + MySQL)

---

## Routes Overview

| Method | URI | Middleware | Purpose |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | Public | Public portfolio homepage |
| `POST` | `/contact` | Public, `throttle:5,1` | Save contact form submission to MySQL |
| `GET` | `/dashboard` | `auth`, `verified` | Stats summary & 5 most recent messages |
| `GET` | `/projects` | `auth`, `verified` | Manage Projects page |
| `POST` | `/projects` | `auth`, `verified` | Create project & upload optional thumbnail |
| `PUT` | `/projects/{project}` | `auth`, `verified` | Update project & replace/remove thumbnail |
| `DELETE` | `/projects/{project}` | `auth`, `verified` | Delete project & remove stored thumbnail |
| `GET` | `/messages` | `auth`, `verified` | Private messages inbox |
| `PATCH` | `/messages/{message}/read` | `auth`, `verified` | Toggle/update message read status |
| `DELETE` | `/messages/{message}` | `auth`, `verified` | Delete message |

### Project Validation Rules
- `title`: required, string, max 255 characters
- `description`: nullable, string
- `category`: nullable, string, max 100 characters
- `project_url`: nullable, valid URL, max 255 characters
- `image`: nullable, image (`jpg`, `jpeg`, `png`, `webp`), max 2048 KB (2 MB)

---

## Local Setup & Database Instructions

1. **Clone the repository**
   ```bash
   git clone [https://github.com/hernandsss312-dotcom/IT-110-Final-Project.git](https://github.com/hernandsss312-dotcom/IT-110-Final-Project.git)
   cd IT-110-Final-Project
   ```

2. **Install backend and frontend dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment variables**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(On Windows CMD, use `copy .env.example .env` instead of `cp`.)*

   Open `.env` and update your MySQL settings (`DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

4. **Set up the MySQL database**
   - Create an empty database in MySQL (e.g., via phpMyAdmin in Laragon) matching your `DB_DATABASE` name.
   - **Option A — Run migrations:**
     ```bash
     php artisan migrate
     ```
   - **Option B — Import the submitted SQL dump:** Import `[your_database_export].sql` into that database via phpMyAdmin.

5. **Link public storage & restore thumbnails**
   ```bash
   php artisan storage:link
   ```
   *(If restoring from the `.sql` dump, copy the submitted `projects/` image folder into `storage/app/public/projects` so pre-loaded project thumbnails display properly—uploaded files are excluded from Git.)*

6. **Build frontend assets**
   ```bash
   npm run build
   ```
   *(Use `npm run dev` instead while actively editing Vue files.)*

7. **Start the local server**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

---

## Creating the Demo Owner Account

Since the admin routes (`/dashboard`, `/projects`, and `/messages`) use Laravel's `auth` and `verified` middleware, create a local owner account after running the migrations (replace the example values with your own local test email and password):

- **Option A — Register in the browser** *(if registration is enabled)*: Open `/register`, create the account, and if email verification is required locally, open the verification link logged in `storage/logs/laravel.log` (when `MAIL_MAILER=log`).
- **Option B — Create via Artisan Tinker** *(works even if registration is disabled)*:
  ```bash
  php artisan tinker
  ```
  ```php
  $user = App\Models\User::create([
      'name' => 'Demo Owner',
      'email' => 'owner@example.com',
      'password' => bcrypt('password'),
  ]);
  $user->email_verified_at = now();
  $user->save();
  ```
  Then sign in at `/login` using the email and password you set.

---

## Screenshots

### Public Portfolio (`/`)
<img width="1358" height="728" alt="Public Portfolio" src="https://github.com/user-attachments/assets/d440ad8d-7a8a-47ff-93f6-755724bdb91f" />

### Owner Dashboard (`/dashboard`)
<img width="1366" height="724" alt="Owner Dashboard" src="https://github.com/user-attachments/assets/44abf94f-96c0-45c2-83d6-2983f95e3510" />

---

## Browser Checks Summary

- **Public homepage (`/`):** Loaded cleanly while logged out; profile photo, skills, education table, project thumbnails, and **View Project** links all rendered properly.
- **Contact form (`#contact`):** Submitting a valid test message displayed the confirmation message and saved a row to the `messages` table in MySQL.
- **Route protection:** Visiting `/dashboard`, `/projects`, and `/messages` while logged out in an Incognito window redirected to `/login`.
- **Project CRUD (`/projects`):** Tested creating a project with a thumbnail, editing and replacing/removing the thumbnail, and deleting the test entry (verifying persistence after refreshing).
- **Dashboard & Inbox sync (`/dashboard` ↔ `/messages`):** Marking a message as read/unread and deleting a message updated the **Total** and **Unread** counts on `/dashboard`.

---

## Security & Git Hygiene
- `.env` is excluded from version control via `.gitignore` (use `.env.example` as the template).
- Uploaded thumbnails in `storage/app/public/projects` are excluded from Git and backed up separately alongside the `.sql` dump.
- Admin routes enforce `auth` and `verified` middleware, and public contact submissions are rate-limited (`throttle:5,1`).
