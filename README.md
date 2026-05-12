# TaskFlow — Laravel Todo App

A simple, full-featured todo application built with Laravel. This project is designed for learning how Laravel works from the ground up — from routing and controllers to models, validation, and email.

---

## Project Goal

This project is a hands-on learning tool. It shows how a real Laravel application is structured and how all the pieces connect. If you are new to Laravel, reading through this project will help you understand how a request travels from the browser all the way to the database and back.

---

## Current Features

### Authentication
- Register a new account (first name, last name, email, password)
- Log in with email and password
- Log out
- Guest users are redirected to login. Logged-in users are redirected away from login/register pages.

### Todos
- Create a todo with title, description, category, due date, priority, tags, and recurrence
- View all your todos in a table
- View a single todo in detail
- Edit a todo
- Delete a todo
- Delete multiple todos at once (bulk delete)
- Mark a todo as complete or active (toggle)
- Filter todos by status (all / active / completed)
- Filter todos by category, priority, or tag
- Search todos by title
- Sort todos by title, due date, or priority

### Subtasks
- Add subtasks to a todo
- Mark a subtask as complete or active (toggle)
- Delete a subtask
- See a progress bar showing how many subtasks are done

### Categories
- Create a category
- Edit a category
- Delete a category (todos in that category are kept, just uncategorized)
- See how many todos belong to each category

### Tags
- Add tags to a todo using a comma-separated list (e.g. `urgent, work`)
- Tags are created automatically if they do not exist yet
- Filter todos by tag

### Recurring Todos
- Mark a todo as recurring (daily, weekly, or monthly)
- When you complete a recurring todo, a new copy is automatically created with the next due date

### Email Reminders
- Opt in to receive an email reminder 1 day before a todo's due date
- A scheduled command (`todos:send-reminders`) sends the emails
- Once a reminder is sent, the todo is marked so it does not get a second email

### Profile
- Update your first name, last name, and email
- Change your password (requires current password)

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend framework | Laravel 13 (PHP 8.3) |
| Templating | Blade (Laravel's built-in view engine) |
| Styling | Tailwind CSS 4 (compiled via Vite) |
| Database | SQLite (default) — can be switched to MySQL, MariaDB, or PostgreSQL via `.env` |
| Build tool | Vite 8 with the Laravel Vite plugin |
| Testing | PHPUnit 12 |
| Email | Laravel Mail with Blade email templates |

---

## Laravel Mental Model

Before you read the code, here is a simple map of how Laravel thinks:

```
Planning    → decides WHY and WHAT to build
Migration   → creates and changes database tables
Model       → represents one table and its relationships
Route       → receives a browser request and points it to a controller
Controller  → handles the action (read, create, update, delete)
Request     → validates the data before the controller touches it
View        → shows the result to the user in the browser
Test        → proves that everything works correctly
```

Every feature in this project follows this same path.

---

## Project Structure

```
routes/
  web.php                  ← All URL routes are defined here

app/Http/
  Controllers/             ← One controller per feature area
    AuthController.php     ← Login, register, logout
    TodoController.php     ← All todo actions
    SubtaskController.php  ← Subtask actions
    CategoryController.php ← Category actions
    ProfileController.php  ← Profile and password update

  Requests/                ← Validation rules live here, not in controllers
    LoginRequest.php
    RegisterRequest.php
    StoreTodoRequest.php
    UpdateTodoRequest.php
    StoreCategoryRequest.php
    StoreSubtaskRequest.php
    UpdateProfileRequest.php
    UpdatePasswordRequest.php

app/Models/
  User.php                 ← Represents the users table
  Todo.php                 ← Represents the todos table
  Category.php             ← Represents the categories table
  Subtask.php              ← Represents the subtasks table
  Tag.php                  ← Represents the tags table

app/Mail/
  TodoReminder.php         ← The email that gets sent as a reminder

app/Console/Commands/
  SendTodoReminders.php    ← The artisan command that sends reminder emails

database/migrations/       ← Each file creates or changes one table

resources/views/
  auth/
    login.blade.php        ← Login page
    register.blade.php     ← Register page
  todos/
    index.blade.php        ← Todo list page
    show.blade.php         ← Single todo detail page
    edit.blade.php         ← Edit todo page
  categories/
    index.blade.php        ← Categories list and form
  profile/
    edit.blade.php         ← Profile settings page
  emails/
    todo-reminder.blade.php ← Email reminder template
```

---

## Request Flow

Here is what happens step by step when you use the app in a browser.

### Login
```
1. GET  /login   → AuthController@showLogin   → shows login.blade.php
2. POST /login   → LoginRequest validates data → AuthController@login → redirects to /todos
```

### Register
```
1. GET  /register → AuthController@showRegister → shows register.blade.php
2. POST /register → RegisterRequest validates   → AuthController@register → logs in → redirects to /todos
```

### Logout
```
POST /logout → AuthController@logout → clears session → redirects to /login
```

### Todos
```
GET    /todos              → TodoController@index   → shows todo list
POST   /todos              → StoreTodoRequest       → TodoController@store   → saves todo
GET    /todos/{id}         → TodoController@show    → shows one todo
GET    /todos/{id}/edit    → TodoController@edit    → shows edit form
PATCH  /todos/{id}         → UpdateTodoRequest      → TodoController@update  → saves changes
DELETE /todos/{id}         → TodoController@destroy → deletes todo
PATCH  /todos/{id}/toggle  → TodoController@toggle  → marks complete or active
POST   /todos/bulk-delete  → TodoController@bulkDelete → deletes selected todos
```

### Subtasks
```
POST   /todos/{id}/subtasks                    → SubtaskController@store   → adds subtask
PATCH  /todos/{id}/subtasks/{sub}/toggle       → SubtaskController@toggle  → marks complete
DELETE /todos/{id}/subtasks/{sub}              → SubtaskController@destroy → deletes subtask
```

### Categories
```
GET    /categories          → CategoryController@index   → shows category list
POST   /categories          → CategoryController@store   → creates category
GET    /categories/{id}/edit → CategoryController@edit  → shows edit form
PATCH  /categories/{id}     → CategoryController@update → saves changes
DELETE /categories/{id}     → CategoryController@destroy → deletes category
```

### Profile
```
GET    /profile          → ProfileController@edit           → shows profile form
PATCH  /profile          → UpdateProfileRequest             → ProfileController@update → saves name/email
PATCH  /profile/password → UpdatePasswordRequest            → ProfileController@updatePassword → saves password
```

---

## Database

The database is built up by running migrations one at a time. Each migration file adds something new.

### Tables

**users**
| Column | Type | Notes |
|---|---|---|
| id | integer | Primary key |
| first_name | string | |
| last_name | string | |
| email | string | Unique |
| password | string | Hashed automatically |
| created_at / updated_at | timestamp | |

**todos**
| Column | Type | Notes |
|---|---|---|
| id | integer | Primary key |
| user_id | integer | Links to users table |
| category_id | integer | Optional, links to categories |
| title | string | |
| description | text | Optional |
| due_date | date | Optional |
| priority | string | `low`, `medium`, or `high` |
| completed_at | timestamp | Null means not complete |
| is_recurring | boolean | Default false |
| recurrence_pattern | string | `daily`, `weekly`, or `monthly` |
| reminder_sent_at | timestamp | Set after email is sent |
| remind_me | boolean | User opt-in for email reminder |
| created_at / updated_at | timestamp | |

**categories**
| Column | Type | Notes |
|---|---|---|
| id | integer | Primary key |
| user_id | integer | Links to users table |
| name | string | |
| created_at / updated_at | timestamp | |

**subtasks**
| Column | Type | Notes |
|---|---|---|
| id | integer | Primary key |
| todo_id | integer | Links to todos table |
| title | string | |
| completed_at | timestamp | Null means not complete |
| order | integer | Controls display order |
| created_at / updated_at | timestamp | |

**tags**
| Column | Type | Notes |
|---|---|---|
| id | integer | Primary key |
| user_id | integer | Links to users table |
| name | string | Lowercase, unique per user |
| created_at / updated_at | timestamp | |

**todo_tag** (pivot table — connects todos and tags)
| Column | Type |
|---|---|
| todo_id | integer |
| tag_id | integer |

### Model Relationships

- A `User` has many `Todo`, `Category`, and `Tag`
- A `Todo` belongs to a `User` and optionally a `Category`
- A `Todo` has many `Subtask`
- A `Todo` belongs to many `Tag` (through `todo_tag`)
- A `Tag` belongs to many `Todo` (through `todo_tag`)

---

## Setup Instructions

### 1. Install PHP dependencies

```bash
composer install
```

### 2. Copy the environment file

```bash
cp .env.example .env
```

### 3. Generate the application key

```bash
php artisan key:generate
```

### 4. Run the database migrations

This creates all the tables in your database.

```bash
php artisan migrate
```

### 5. Install frontend dependencies and build assets

```bash
npm install
npm run build
```

### 6. Start the development server

```bash
php artisan serve
```

Then open your browser and go to `http://localhost:8000`.

> **Tip:** You can also run everything at once with `composer run dev`. This starts the Laravel server, queue worker, log viewer, and Vite dev server together.

---

## Useful Commands

```bash
# Run all database migrations
php artisan migrate

# Roll back the last migration
php artisan migrate:rollback

# See all registered routes
php artisan route:list

# Run the test suite
php artisan test

# Send todo reminder emails (run this on a schedule in production)
php artisan todos:send-reminders

# Start the Vite dev server for CSS/JS hot reload
npm run dev

# Build CSS/JS for production
npm run build

# Open the Laravel REPL (interactive PHP shell)
php artisan tinker
```

---

## How To Test Manually

1. Open `http://localhost:8000` in your browser.
2. You will be redirected to the login page.
3. Click "Create one" to go to the register page.
4. Fill in your name, email, and a password (at least 8 characters). Submit.
5. You are now logged in and on the todo list page.
6. Click **+ Add Task** to open the task form.
7. Enter a title and click **Add Task**. Your todo appears in the list.
8. Click the checkbox next to a todo to mark it complete. The row will show as done.
9. Click the edit icon to open the edit page. Change the title and save.
10. Click the delete icon and confirm. The todo is removed.
11. Click a todo title to open the detail page. Add a subtask and mark it complete.
12. Go to **Categories** in the sidebar. Create a category.
13. Go back to a todo, edit it, and assign the category you just created.
14. Go to **Settings** in the sidebar. Update your name or change your password.
15. Click **Sign out** to log out.

---

## Next Features To Build

These are not added yet.

- [ ] Pagination for the todo list (currently loads all todos at once)
- [ ] Drag-and-drop reordering of todos and subtasks
- [ ] Dark mode toggle
- [ ] Shared todos or collaboration between users
- [ ] File attachments on todos
- [ ] Activity log (history of changes to a todo)
- [ ] Export todos to CSV or PDF
- [ ] Mobile-friendly responsive layout improvements

---

## Learning Notes

**Why does the route file use `middleware('auth')`?**
It means those routes are protected. If you are not logged in and you try to visit `/todos`, Laravel will redirect you to the login page automatically.

**What is a migration?**
A migration is a PHP file that tells Laravel how to create or change a database table. Instead of writing SQL by hand, you write PHP. You can also roll back (undo) a migration if you make a mistake.

**What is a Model?**
A Model is a PHP class that represents one database table. When you write `auth()->user()->todos`, Laravel runs a SQL query behind the scenes and gives you back a list of Todo objects. You never write raw SQL for basic operations.

**What is a Form Request?**
A Form Request is a class that holds your validation rules. Before the controller runs, Laravel checks the rules. If the data is invalid, it sends the user back to the form with error messages. This keeps your controllers clean.

**What is Blade?**
Blade is Laravel's template language. Files end in `.blade.php`. You can write normal HTML and add PHP logic using `{{ }}` for output and `@if`, `@foreach` for control flow. Laravel compiles Blade files into plain PHP.

**What is the `todo_tag` table?**
A todo can have many tags, and a tag can belong to many todos. This is called a many-to-many relationship. The `todo_tag` table sits in the middle and stores the connections. Laravel calls this a pivot table.

**What does `completed_at` mean instead of a boolean `is_completed`?**
Storing a timestamp instead of `true/false` gives you more information. You know not just whether a todo is done, but exactly when it was completed. The `isCompleted()` method on the model just checks if `completed_at` is not null.

**What is the `todos:send-reminders` command?**
It is a custom Artisan command. In production you would schedule it to run once a day using Laravel's task scheduler. It finds all todos due tomorrow with `remind_me` enabled and sends an email to the owner.
