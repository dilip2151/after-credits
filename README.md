# After Credits

After Credits is a movie watchlist website developed for 6CS056 Advanced Full Stack Development.

Users can search for films, view posters and synopses, save films to a watchlist, mark films as watched, and remove them. A separate Cinema Finder uses the browser's location feature to find selected nearby Birmingham cinemas.

This is a shared demonstration website. Everyone using the same installation can view and change the same watchlist.

## Features

- Movie search that updates automatically while typing, starting from one character.
- Film posters and release years in search results.
- Film details displayed in a Bootstrap modal.
- Adding films without reloading the search results.
- Separate Yet to watch and Watched views.
- Marking films as watched without a page reload.
- Removal confirmation before deleting a film.
- Links to film-specific UK viewing listings on TMDB.
- Cinema Finder with location permission and a Birmingham city centre fallback.
- Responsive layouts for desktop and mobile screens.
- Request limits on search, film details, posters, and watchlist changes.

## Technologies

- Laravel 13 and PHP
- MySQL or MariaDB
- Blade templates
- JavaScript and the Fetch API
- Bootstrap 5.3
- TMDB REST API
- Browser Geolocation API
- Git and GitHub

The application follows Laravel's Model–View–Controller structure.

## Requirements

- PHP 8.4.1 or newer, compatible with composer.lock
- Composer
- MySQL or MariaDB
- PHP's MySQL PDO extension
- PHP's SQLite extensions for the automated tests
- A TMDB API Read Access Token
- An internet connection for TMDB requests, posters, and Bootstrap CDN assets

The application uses CSS and JavaScript from public/. An npm build is not required.

## Local installation on Windows

### 1. Get the source code

Clone the repository:

```powershell
git clone https://github.com/dilip2151/after-credits.git
cd after-credits
```

The repository is private, so the reviewing GitHub account must have access.

If using a supplied project ZIP, extract it and open a terminal inside the folder containing artisan and composer.json.

### 2. Install PHP dependencies

```powershell
composer install
```

### 3. Create the environment file

For a fresh installation:

```powershell
Copy-Item .env.example .env
```

Generate an application key:

```powershell
php artisan key:generate
```

### 4. Configure MySQL

Start MySQL in XAMPP or your chosen database service.

Create an empty database named movie_watchlist.

Set the following values in your local .env file:

```dotenv
APP_NAME="After Credits"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8001

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=movie_watchlist
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Port 3307 was used during development. Change DB_PORT, DB_USERNAME, and DB_PASSWORD to match your own database installation.

### 5. Configure TMDB

Add your own API Read Access Token to .env:

```dotenv
TMDB_READ_TOKEN=your_tmdb_read_access_token
```

config/services.php reads this environment variable. The controllers use it to call TMDB from the server.

The shared watchlist and Cinema Finder can be opened without a TMDB token, but movie search, film details, and saved-film poster lookups require a valid token.

Keep .env and API credentials outside version control.

### 6. Create the database tables

```powershell
php artisan config:clear
php artisan migrate
```

### 7. Start the local website

```powershell
php artisan serve --port=8001
```

Keep the terminal open and visit:

http://127.0.0.1:8001/watchlist

The Cinema Finder is available at:

http://127.0.0.1:8001/cinemas

After restarting your computer, start MySQL and run the serve command again.

## How the main actions work

### Search

JavaScript waits 400 milliseconds after typing stops, then sends the query to the Laravel search route using fetch.

The controller validates the query, calls TMDB, and returns JSON. JavaScript builds the result cards. An older search is cancelled when the query changes.

### Add to watchlist

JavaScript sends the film title, TMDB ID, and Laravel CSRF token to the store route.

The controller validates the data, saves a WatchlistItem record, and returns JSON containing the saved record ID and the updated unwatched count.

The page updates the count and displays confirmation. Opening Yet to watch reloads the saved list to include the new film.

### Film details

The Film details button opens a Bootstrap modal and requests the selected movie's details through Laravel.

The modal displays its poster, release year, and synopsis.

### Mark as watched

JavaScript submits the PATCH form using fetch.

The controller saves watched=true. After confirmation, JavaScript moves the film into the Watched list and updates the totals.

### Remove

The browser asks for confirmation before submitting the DELETE form.

The controller deletes the selected database record and redirects to the watchlist.

### Where to watch

This link opens the movie's UK viewing listings on TMDB.

### Cinema Finder

The browser requests location permission when Use my location is clicked.

Approximate coordinates are sent to Laravel. The controller calculates distances from the selected Birmingham cinemas in its local directory and returns those within 10 km.

If location access is denied or unavailable, users can search from Birmingham city centre.

The directory contains selected venues. It does not provide film screening times or a complete nationwide cinema search.

## Important files

| File or folder | Purpose |
|---|---|
| routes/web.php | Maps URLs to controllers and applies request limits |
| app/Models/WatchlistItem.php | Represents saved films in the database |
| app/Http/Controllers/WatchlistController.php | Loads, saves, updates, removes, and retrieves posters for saved films |
| app/Http/Controllers/MovieSearchController.php | Requests search results from TMDB |
| app/Http/Controllers/MovieDetailsController.php | Requests the selected film's details from TMDB |
| app/Http/Controllers/CinemaSearchController.php | Finds directory cinemas within the search radius |
| resources/views/watchlist/index.blade.php | Watchlist interface and saved-film actions |
| resources/views/cinemas.blade.php | Cinema Finder interface |
| resources/views/credits.blade.php | TMDB attribution |
| public/js/movie-search.js | Live search, result cards, AJAX saving, and film details |
| public/css/style.css | Shared styling |
| database/migrations | Database schema changes |
| tests | Automated tests |

## Automated tests

Before running tests, confirm phpunit.xml includes:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

Run:

```powershell
php artisan test
```

The current suite contains four tests covering:

- The default unit-test example.
- The homepage redirect to the watchlist.
- Saving the watched status.
- Removing a film from the database.

The latest reported result was four passed tests with eleven assertions.

These tests do not cover every browser interaction or external API response.

## Manual testing

Check the following before demonstrating:

1. Type one character and confirm search results appear automatically.
2. Change or clear the query and check the results update.
3. Open Film details and close the modal using the close button and Escape.
4. Add a film and check that the search results remain open.
5. Open Yet to watch and confirm the saved film appears.
6. Mark a film as watched and refresh to confirm persistence.
7. Cancel a removal, then confirm a removal.
8. Open a Where to watch link.
9. Allow location access in Cinema Finder.
10. Deny location access and use the Birmingham fallback.
11. Open a cinema's map link.
12. Repeat the main flow at 375 px and check for horizontal scrolling.

Geolocation requires browser permission and a supported secure context. Localhost can be used for development.

## Security measures and scope

- Laravel validates incoming film and coordinate values.
- Mutation forms include CSRF tokens.
- Blade escapes displayed film titles.
- JavaScript uses textContent when displaying API text.
- API tokens are read from server environment variables.
- Routes apply request limits.
- The interface asks for confirmation before removing a film.
- The watchlist is deliberately shared and has no user login or private ownership.

Request limits reduce repeated requests. They do not provide individual ownership or prevent all misuse of the shared list.

For a public deployment, set APP_DEBUG=false and verify HTTPS form and asset URLs. Production deployment requires its own database and environment variables.

## Troubleshooting

### Database connection error

Check that MySQL is running and that the database name, port, username, and password match .env.

After changing .env, run:

```powershell
php artisan config:clear
```

### Search or film details unavailable

Check the internet connection and TMDB_READ_TOKEN. Inspect the browser Console and Laravel logs locally for the failure.

### Updates are not visible

Save the edited files and press Ctrl+F5 in the browser.

If a Blade template appears stale:

```powershell
php artisan view:clear
```

### Too many requests

An HTTP 429 response means a route's request limit has been reached. Wait for the rate-limit window to reset before retrying.

### Port 8001 is occupied

Start the development server on another port:

```powershell
php artisan serve --port=8002
```

Then open http://127.0.0.1:8002/watchlist.

## Attribution

This product uses the TMDB API but is not endorsed or certified by TMDB.

The approved TMDB logo and attribution notice appear on the Credits page.

Cinema map links use OpenStreetMap. The Cinema Finder includes an OpenStreetMap contributor credit.

## Repository

https://github.com/dilip2151/after-credits