# After Credits

After Credits is a movie watchlist website developed for 6CS056 Advanced Full Stack Development.

Users can search for films, read synopses, view UK streaming and rental options, save films, mark them as watched, and remove them. A separate Cinema Finder uses browser geolocation to find selected nearby Birmingham cinemas.

This is a shared demonstration website. Everyone using the same installation can view and change the same watchlist.

## Features

- Live movie search starting from one character.
- Film posters and release years.
- Film details displayed in a Bootstrap modal.
- Adding films without leaving the search results.
- Separate Yet to watch and Watched views.
- Marking films as watched without reloading the page.
- Confirmation before removing a film.
- Expandable UK viewing options in search results and saved unwatched films.
- Subscription, rental, and purchase providers supplied through TMDB.
- Supplementary links to provider listings on TMDB.
- Cinema Finder with geolocation and a Birmingham city centre fallback.
- Cinema map links.
- Responsive desktop and mobile layouts.
- Request limits on API requests and watchlist changes.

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
- PHP's SQLite extensions for automated tests
- A TMDB API Read Access Token
- Internet access for TMDB requests, posters, and Bootstrap CDN assets

The application serves its CSS and JavaScript from public/. An npm build is not required.

## Local installation on Windows

### 1. Get the source code

Clone the repository:

```powershell
git clone https://github.com/dilip2151/after-credits.git
```

Open the project folder:

```powershell
cd after-credits
```

The repository is private, so the reviewing GitHub account must have access.

If using the supplied project ZIP, extract it and open a terminal inside the folder containing artisan and composer.json.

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

Do not overwrite an existing configured .env file.

### 4. Configure MySQL

Start MySQL in XAMPP or your chosen database service.

Create an empty database named movie_watchlist.

Update the corresponding settings in .env:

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

Keep the APP_KEY generated in the previous step.

Port 3307 was used during development. Change the database port, username, and password to match your installation.

### 5. Configure TMDB

Add your own API Read Access Token to .env:

```dotenv
TMDB_READ_TOKEN=your_tmdb_read_access_token
```

config/services.php reads this value. Laravel uses it to contact TMDB from the server.

Movie search, film details, viewing options, and saved-film poster lookups require a valid token.

Keep .env and real API credentials outside version control. The committed .env.example contains an empty token placeholder.

### 6. Create the database tables

Run these commands separately:

```powershell
php artisan config:clear
```

```powershell
php artisan migrate
```

### 7. Start the website

```powershell
php artisan serve --host=127.0.0.1 --port=8001
```

Keep this terminal running.

Open the watchlist in a browser:

http://127.0.0.1:8001/watchlist

The Cinema Finder is available at:

http://127.0.0.1:8001/cinemas

After restarting your computer, start MySQL and run the serve command again.

Port numbers identify running servers. The project folder used to start the server determines which project copy is displayed.

## How the main actions work

### Search

JavaScript waits 400 milliseconds after typing stops, then sends the query to Laravel using fetch.

The controller validates the query, requests matching films from TMDB, and returns JSON. JavaScript builds the result cards.

Changing the query cancels the previous browser search request to prevent older results replacing newer results.

### Add to watchlist

JavaScript sends the film title, TMDB ID, and Laravel CSRF token to the store route.

The controller validates the data, saves a WatchlistItem record, and returns JSON with the updated unwatched count.

The page updates the count and displays confirmation. Opening Yet to watch refreshes the saved list to include newly added films.

### Film details

The Film details button opens a Bootstrap modal and requests the selected movie's details through Laravel.

The modal displays the poster, release year, and synopsis.

### Mark as watched

JavaScript submits the PATCH form using fetch.

The controller saves watched=true. After confirmation, JavaScript moves the film into the Watched list and updates the totals.

### Remove

The browser asks for confirmation before submitting the DELETE form.

The controller deletes the selected database record and redirects to the watchlist.

### Where to watch

Opening Where to watch in the UK sends a fetch request to Laravel.

MovieWatchProvidersController requests the film's viewing options from TMDB and selects the GB region.

JavaScript displays available provider names under:

- Subscription
- Rent
- Buy

Empty categories are omitted. If no providers are returned, the panel explains that no UK options are listed.

The feature is available in search results and saved unwatched films. Successfully loaded options are reused while that panel remains on the page.

Availability data is supplied by JustWatch through TMDB. Each loaded panel includes attribution.

The supplementary TMDB link lets users inspect provider listings. The application does not play films or guarantee availability, prices, or access through a particular subscription.

### Cinema Finder

Clicking Use my location asks the browser for location permission.

Approximate coordinates are sent to Laravel. The controller calculates distances from selected Birmingham cinemas in its local directory and returns venues within 10 km.

Users can search from Birmingham city centre if location access is denied or unavailable.

Distances are measured in a straight line. This is a selected local directory, not a nationwide cinema or screening-time service.

## Important files

| File or folder | Purpose |
|---|---|
| routes/web.php | Maps URLs to controllers and applies request limits |
| app/Models/WatchlistItem.php | Represents saved films in the database |
| app/Http/Controllers/WatchlistController.php | Loads, saves, updates, removes, and retrieves posters for saved films |
| app/Http/Controllers/MovieSearchController.php | Requests film search results from TMDB |
| app/Http/Controllers/MovieDetailsController.php | Requests film details from TMDB |
| app/Http/Controllers/MovieWatchProvidersController.php | Requests UK viewing options from TMDB |
| app/Http/Controllers/CinemaSearchController.php | Finds directory cinemas within the search radius |
| config/services.php | Reads the TMDB token from the environment |
| resources/views/watchlist/index.blade.php | Watchlist interface and saved-film actions |
| resources/views/cinemas.blade.php | Cinema Finder interface |
| resources/views/credits.blade.php | Credits and TMDB attribution |
| public/js/movie-search.js | Live search, result cards, AJAX saving, film details, and viewing options |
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

These tests do not cover external API responses or every browser interaction.

## Manual testing

Check the following before demonstrating:

1. Type one character and confirm results appear automatically.
2. Change or clear the query and check the results update.
3. Open Film details and close the modal using its close button and Escape.
4. Expand Where to watch in the UK in a search result.
5. Check provider categories or the no-options message.
6. Check the TMDB listings link and JustWatch attribution.
7. Add a film and confirm search results remain visible.
8. Open Yet to watch and confirm the saved film appears.
9. Expand its viewing options.
10. Mark a film as watched and refresh to confirm persistence.
11. Cancel a removal, then confirm a removal.
12. Allow location access in Cinema Finder.
13. Deny location access and use the Birmingham fallback.
14. Open a cinema's map link.
15. Repeat the main flow at 375 px and check for horizontal scrolling.

Geolocation requires permission and a supported secure context. Localhost can be used for development.

Viewing options have been manually confirmed in both search results and saved unwatched films.

## Security measures and scope

- Laravel validates incoming film and coordinate values.
- Mutation forms include CSRF tokens.
- Blade escapes displayed film titles.
- JavaScript uses textContent to display API text.
- TMDB credentials remain on the server.
- The supplementary viewing link is restricted to HTTPS TMDB URLs.
- Routes apply request limits.
- The interface requests confirmation before removing a film.
- The watchlist is deliberately shared, with no login or private ownership.

Request limits reduce repeated requests. They do not provide individual ownership or prevent all misuse of a shared list.

For public deployment, set APP_DEBUG=false and verify HTTPS form and asset URLs. Production requires its own database and environment variables.

## Troubleshooting

### The browser cannot connect

Confirm the development server is running and leave its terminal open.

Use the exact address printed by the server. Enter it in the browser address bar, not the terminal.

### Database connection error

Check MySQL is running and that the database name, port, username, and password match .env.

After changing .env, run:

```powershell
php artisan config:clear
```

### Invalid environment file

Each setting must be on its own line.

Values containing spaces must be quoted:

```dotenv
APP_NAME="After Credits"
```

Avoid duplicate settings and do not paste Markdown formatting into .env.

### Search, details, or viewing options unavailable

Check the internet connection and TMDB_READ_TOKEN.

Inspect the browser developer tools and storage/logs/laravel.log locally for the failure. Do not publish logs containing credentials.

### No viewing options listed

The film may have no UK providers listed in the returned data. This does not establish availability in other countries.

Try another film to check whether the feature is responding.

### Updates are not visible

Save the edited file and press Ctrl+F5 in the browser.

If a Blade template appears stale:

```powershell
php artisan view:clear
```

### Too many requests

An HTTP 429 response means a route's request limit has been reached.

Wait for the rate-limit window to reset before retrying.

### Port 8001 is occupied

Check whether the intended project server is already running before starting another server.

The main development project uses port 8001. A separate installation check previously used port 8002.

## Attribution

This product uses the TMDB API but is not endorsed or certified by TMDB.

The approved TMDB logo and attribution notice appear on the Credits page.

Viewing availability data is supplied by JustWatch through TMDB. Viewing panels include a JustWatch attribution link.

Cinema locations are credited to OpenStreetMap contributors. Cinema map links open OpenStreetMap.

## Repository

https://github.com/dilip2151/after-credits