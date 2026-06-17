# Laravel Setup on Windows (XAMPP Method) — Complete Workflow

---

## Step 1 — Install Required Software

### 1. Install Composer
- Go to [getcomposer.org](https://getcomposer.org) → Download → Run the **Composer-Setup.exe**
- The installer will detect PHP automatically
- After install, verify in Command Prompt:
```
composer --version
```

### 2. Install PHP
- PHP comes bundled with XAMPP, so installing XAMPP covers PHP
- If you need PHP separately, download from [windows.php.net](https://windows.php.net)
- Verify:
```
php --version
```

### 3. Install Node.js
- Go to [nodejs.org](https://nodejs.org) → Download the Windows **.msi** installer → Run it
- Verify:
```
node --version
npm --version
```

### 4. Install XAMPP
- Go to [apachefriends.org](https://www.apachefriends.org) → Download → Run the installer
- Install with at least **Apache** and **MySQL** selected
- Open **XAMPP Control Panel** after install

---

## Step 2 — Create the Laravel Project

Open Command Prompt and navigate to XAMPP's htdocs folder:

```
cd C:\xampp\htdocs
```

Create the Laravel project inside a folder called **dashboard**:

```
composer create-project laravel/laravel dashboard
```

This creates: `C:\xampp\htdocs\dashboard\`

Navigate into the project:

```
cd dashboard
```

Install Node dependencies (includes Vite):

```
npm install
```

---

## Step 3 — Configure the .env File

Open the file `C:\xampp\htdocs\dashboard\.env` in a text editor (VS Code or Notepad).

Find the database section and **remove the default DB lines**, then replace with:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_new
DB_USERNAME=root
DB_PASSWORD=
```

### What each variable means:

**DB_CONNECTION=mysql**
The type of database driver Laravel will use. `mysql` means we are connecting to a MySQL database (which XAMPP provides). Other options would be `sqlite`, `pgsql`, or `sqlsrv`.

**DB_HOST=127.0.0.1**
The IP address of the machine where the database is running. `127.0.0.1` means localhost — the same computer you are working on. XAMPP's MySQL runs on this address by default.

**DB_PORT=3306**
The port number MySQL listens on. MySQL always uses port `3306` by default. You do not need to change this unless your XAMPP MySQL is configured differently.

**DB_DATABASE=laravel_new**
The name of the specific database Laravel will connect to. You must create a database with this exact name in phpMyAdmin before running migrations. Go to `http://localhost/phpmyadmin` → New → type `laravel_new` → Create.

**DB_USERNAME=root**
The MySQL username. XAMPP's default MySQL user is `root` with no password. This is fine for local development.

**DB_PASSWORD=**
The MySQL password for the above user. Leave this blank because XAMPP's `root` user has no password by default. Do not put anything after the `=`.

---

## Step 4 — Change the Apache Document Root

This is the key step that lets XAMPP serve Laravel without `php artisan serve`.

Open this file:
```
C:\xampp\apache\conf\httpd.conf
```

Find these two lines:
```
DocumentRoot "C:/xampp/htdocs"
<Directory "C:/xampp/htdocs">
```

Change **both** to point to Laravel's public folder:
```
DocumentRoot "C:/xampp/htdocs/dashboard/public"
<Directory "C:/xampp/htdocs/dashboard/public">
```

Save the file.

---

## Step 5 — Start XAMPP and Open the Project

1. Open **XAMPP Control Panel**
2. Click **Start** next to Apache
3. Click **Start** next to MySQL
4. Open your browser and go to:
```
http://localhost
```

You should see the Laravel welcome page.

---

## Step 6 — Building CRUD Operations (as per Lecture)

### 6.1 — Create the Model, Migration, and Controller

```
php artisan make:model Post -mcr
```

This single command creates three things at once:
- The **Model** file (`app/Models/Post.php`)
- The **Migration** file (inside `database/migrations/`)
- The **Controller** file (`app/Http/Controllers/PostController.php`)

---

### 6.2 — Update the Migration File

Open the migration file inside `database/migrations/` (it will have a name like `2024_xx_xx_create_posts_table.php`).

Find the `up()` function and update it:

```php
public function up(): void
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('body');
        $table->timestamps();
    });
}
```

---

### 6.3 — Run the Migration

```
php artisan migrate
```

Other migration commands you may need:

```
php artisan migrate:rollback
```
Rolls back the latest migration batch.

```
php artisan migrate:rollback --path=database/migrations/filename
```
Rolls back a specific migration file only.

```
php artisan migrate:refresh
```
Drops all tables and re-runs all migrations from scratch.

---

### 6.4 — Update the Model File

Open `app/Models/Post.php` and add the `$fillable` property inside the `Post` class:

```php
protected $fillable = ['title', 'body'];
```

This tells Laravel which fields are allowed to be mass-assigned. Without this, `Post::create()` will not work.

---

### 6.5 — Create the Resource Route

Open `routes/web.php` and add:

```php
use App\Http\Controllers\PostController;

Route::resource('posts', PostController::class);
```

This one line automatically creates all 7 CRUD routes for you:

| Method | URL | Controller Function |
|--------|-----|---------------------|
| GET | /posts | index |
| GET | /posts/create | create |
| POST | /posts | store |
| GET | /posts/{id} | show |
| GET | /posts/{id}/edit | edit |
| PUT/PATCH | /posts/{id} | update |
| DELETE | /posts/{id} | destroy |

---

### 6.6 — Update the Controller Functions

Open `app/Http/Controllers/PostController.php`.

#### index() — Show all posts
```php
public function index()
{
    $posts = Post::all();
    return view('posts.index', compact('posts'));
}
```
Create the view file: `resources/views/posts/index.blade.php`

---

#### create() — Show the create form
```php
public function create()
{
    return view('posts.create');
}
```
Create the view file: `resources/views/posts/create.blade.php`

---

#### store() — Save new post to database
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required',
        'body'  => 'required',
    ]);
    Post::create($validated);
    return redirect()->route('posts.index')->with('success', 'Post created successfully');
}
```

---

#### edit() — Show edit form for one post
```php
public function edit($id)
{
    $post = Post::findOrFail($id);
    return view('posts.edit', compact('post'));
}
```
Create the view file: `resources/views/posts/edit.blade.php`

---

#### update() — Save edited post
```php
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'title' => 'required',
        'body'  => 'required',
    ]);
    $post = Post::findOrFail($id);
    $post->update($validated);
    return redirect()->route('posts.index')->with('success', 'Post updated successfully');
}
```

---

#### destroy() — Delete a post
```php
public function destroy($id)
{
    $post = Post::findOrFail($id);
    $post->delete();
    return redirect()->route('posts.index')->with('success', 'Post deleted successfully');
}
```

---

## Quick Reference

| Task | Command |
|------|---------|
| Create project | `composer create-project laravel/laravel dashboard` |
| Install npm deps | `npm install` |
| Make model + migration + controller | `php artisan make:model Post -mcr` |
| Run migrations | `php artisan migrate` |
| Rollback latest | `php artisan migrate:rollback` |
| Rollback specific file | `php artisan migrate:rollback --path=database/migrations/filename` |
| Re-run all migrations | `php artisan migrate:refresh` |

---

## Key Rules to Remember

- Never commit `.env` — it contains database credentials
- `vendor/` is never committed — others run `composer install` to regenerate it
- `$fillable` must be set in the model for `Post::create()` to work
- Always include `@csrf` inside POST forms or Laravel will return a 419 error
- `Route::resource` creates all 7 CRUD routes in one line
- `findOrFail($id)` automatically returns a 404 if the record does not exist
