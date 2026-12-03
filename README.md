# After Credits

After Credits is a personal movie watchlist website developed for 6CS056 Advanced Full Stack Development.

Users can register, log in, search for films, read synopses, view UK viewing options, and manage their own watchlists. A separate Cinema Finder uses browser geolocation to find selected nearby Birmingham cinemas.

Each account has its own saved films. Users cannot view another account's watchlist or update, remove, or access saved-film poster routes belonging to another account.

## Features

- Account registration, login and logout.
- Personal watchlists linked to the signed-in user.
- Live movie search starting from one character.
- Film posters and release years.
- Film details displayed in a Bootstrap modal.
- Adding films without leaving the search results.
- Separate Yet to watch and Watched views.
- Marking films as watched without reloading the page.
- Confirmation before removing a film.
- Expandable UK subscription, rental and purchase options.
- Viewing options in search results and saved unwatched films.
- Supplementary links to provider listings on TMDB.
- Cinema Finder with geolocation and a Birmingham city centre fallback.
- OpenStreetMap links showing cinema locations.
- Responsive layouts and visible keyboard focus.
- Request limits on login, registration, API requests and watchlist changes.

## Technologies

- Laravel 13 and PHP
- MySQL or MariaDB
- Laravel session authentication
- Blade templates
- JavaScript and the Fetch API
- Bootstrap 5.3
- TMDB REST API
- Browser Geolocation API
- PHPUnit
- Git and GitHub

The application follows Laravel's Model–View–Controller structure.

## Requirements

- PHP 8.4.1 or newer, compatible with composer.lock
- Composer
- MySQL or MariaDB
- PHP's MySQL PDO extension
- PHP's SQLite extensions for automated tests
- A TMDB API Read Access Token
- Internet access for TMDB requests, posters and Bootstrap CDN assets

CSS and JavaScript are served from public/. An npm build is not required.

## Local installation on Windows

### 1. Get the source code

```powershell
git clone https://github.com/dilip2151/after-credits.git
```

```powershell
cd after-credits
```

If the repository is private, the reviewing account must have access.

Alternatively, extract the supplied project ZIP and open a terminal in the folder containing artisan and composer.json.

### 2. Install dependencies

```powershell
composer install
```

### 3. Create the environment file

For a fresh installation:

```powershell
Copy-Item .env.example .env
```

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

Keep the generated APP_KEY.

Port 3307 was used during development. Adjust the database port, username and password for your installation.

### 5. Configure TMDB

Add your own API Read Access Token to .env:

```dotenv
TMDB_READ_TOKEN=your_tmdb_read_access_token
```

config/services.php reads this value. Laravel calls TMDB from the server.

Search, film details, viewing options and saved-film poster lookups require a valid token.

Keep .env and real credentials outside version control. The committed .env.example contains an empty token placeholder.

### 6. Create the database tables

Run these commands separately:

```powershell
php artisan config:clear
```

```powershell
php artisan migrate
```

This creates the account, session and watchlist tables, including the user_id ownership column.

For an existing installation, run the pending migrations without resetting the database. Do not use migrate:fresh on a database whose records you want to keep.

Films from the earlier shared version have a null user_id. They remain stored but are not assigned to any account and do not appear in personal watchlists.

### 7. Start the website

```powershell
php artisan serve --host=127.0.0.1 --port=8001
```

Keep this terminal running.

Open:

http://127.0.0.1:8001/register

Create an account using your own email address and a password of 12–72 characters. Registration signs you in automatically.

Existing users can log in at:

http://127.0.0.1:8001/login

The personal watchlist is available at:

http://127.0.0.1:8001/watchlist

Cinema Finder is available at:

http://127.0.0.1:8001/cinemas

After restarting the computer, start MySQL and run the serve command again.

Enter website addresses in the browser address bar, not the terminal.

## How the application works

### Registration, login and logout

AuthController validates registration details, creates a user with a hashed password, and signs the user in.

Login checks credentials through Laravel's authentication system. Successful registration and login regenerate the session ID.

Logout uses a POST form with a CSRF token. It signs the user out, invalidates the session and regenerates the CSRF token.

Login and registration have request limits. Account recovery and email verification are not implemented.

### Personal watchlists

The watchlist routes require authentication.

WatchlistController retrieves only records whose user_id matches the signed-in account.

When saving a film, the controller assigns the user ID from the authenticated session. A user ID submitted by the browser is not accepted as ownership.

Before marking, removing or retrieving a saved poster, the controller checks ownership. Requests for another user's saved item return 404.

New accounts start with an empty watchlist.

### Search

JavaScript waits 400 milliseconds after typing stops, then sends the query to Laravel using fetch.

The controller validates the query, requests matching films from TMDB and returns JSON. JavaScript builds the result cards.

Changing the query cancels the previous browser search request to prevent older results replacing newer results.

### Add to watchlist

JavaScript sends the film title, TMDB ID and CSRF token to Laravel.

The controller validates the data, saves the film for the signed-in account and returns the updated personal unwatched count.

The page updates the count and displays confirmation. Opening Yet to watch refreshes the saved list to include newly added films.

### Film details

The Film details button opens a Bootstrap modal and fetches the selected movie's details through Laravel.

The modal displays its poster, release year and synopsis.

### Mark as watched

JavaScript submits the PATCH form using fetch.

The controller checks ownership and saves watched=true. JavaScript moves the card to Watched and updates the counters.

### Remove

The browser asks for confirmation before submitting the DELETE form.

The controller checks ownership, deletes the record and redirects to the watchlist.

### Where to watch

Opening Where to watch in the UK fetches viewing options through Laravel.

MovieWatchProvidersController requests TMDB data for the GB region. JavaScript displays available providers under Subscription, Rent and Buy.

Empty categories are omitted. If no options are returned, the panel explains that no UK options are listed.

Successfully loaded options are reused while the panel remains on the page.

Availability is supplied by JustWatch through TMDB. Panels include attribution and a supplementary TMDB listings link.

The website does not play films or guarantee provider availability, prices or subscription access.

### Cinema Finder

Use my location requests browser permission.

Approximate coordinates are sent to Laravel, which calculates distances from selected Birmingham venues in its local directory and returns those within 10 km.

If location access is denied or unavailable, users can search from Birmingham city centre.

Distances are measured in a straight line. Map links show cinema locations on OpenStreetMap.

This feature does not provide route planning, screening times or a complete nationwide cinema directory.

## Architecture and important files

| File or folder | Purpose |
|---|---|
| routes/web.php | Routes, authentication middleware and request limits |
| bootstrap/app.php | Middleware configuration and authentication redirects |
| app/Models/User.php | Account model and password hashing cast |
| app/Models/WatchlistItem.php | Saved-film model and user relationship |
| app/Http/Controllers/AuthController.php | Registration, login and logout |
| app/Http/Controllers/WatchlistController.php | Personal watchlist CRUD, counters and ownership checks |
| app/Http/Controllers/MovieSearchController.php | TMDB search requests |
| app/Http/Controllers/MovieDetailsController.php | TMDB film details |
| app/Http/Controllers/MovieWatchProvidersController.php | UK viewing options |
| app/Http/Controllers/CinemaSearchController.php | Nearby cinema directory search |
| config/services.php | Reads the TMDB token |
| resources/views/auth | Login, registration and shared account layout |
| resources/views/watchlist/index.blade.php | Personal watchlist interface |
| resources/views/cinemas.blade.php | Cinema Finder interface |
| resources/views/credits.blade.php | Attribution |
| public/js/movie-search.js | AJAX search, saving, details and viewing options |
| public/css/style.css | Shared styling |
| database/migrations | Database schema and ownership column |
| tests/Feature | Authentication, ownership and watchlist tests |

## Automated testing

The tests use a separate in-memory SQLite database.

Confirm phpunit.xml contains:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

Database-changing feature tests also check that the connection is SQLite and the database is :memory: before refreshing it.

Run:

```powershell
php artisan test
```

Latest reported result:

**21 tests passed, 109 assertions.**

The suite covers:

- Registration and hashed password storage.
- Duplicate email rejection.
- Password confirmation.
- Successful and unsuccessful login.
- Login request limits.
- Logout and protected-page redirects.
- Redirecting signed-in users away from login.
- Personal watchlist isolation.
- Hiding older unowned films.
- Assigning ownership from the authenticated session.
- Personal unwatched counts.
- Guest restrictions on saving, updating and removing films.
- Owner permissions for marking and removing films.
- Blocking another user from modifying, deleting or accessing saved poster routes.
- The homepage redirect and default unit-test example.

External API responses, all browser interactions and all possible security scenarios are not covered by this suite.

## Manual testing

Before demonstrating:

1. Register an account and confirm the personal watchlist opens.
2. Search with one character and confirm automatic results.
3. Change and clear the search.
4. Open Film details and close it using the close button and Escape.
5. Expand viewing options and check provider names or the empty message.
6. Add a film and confirm the count updates.
7. Open Yet to watch and expand its viewing options.
8. Mark a film watched and refresh to check persistence.
9. Cancel a removal, then confirm removal.
10. Log out and confirm the watchlist requires login.
11. Register a second account and confirm the first account's films are absent.
12. Log back into the first account and confirm its films remain.
13. Allow location access in Cinema Finder.
14. Block location access and check the Birmingham fallback.
15. Open a cinema's map link.
16. Check all pages, including account forms, at 320 px and 375 px.
17. Check keyboard navigation, focus indicators and modal focus return.

Two-account separation has been manually confirmed in the browser.

The watchlist, Cinema Finder and Credits layouts were checked using browser device emulation. This is not a substitute for testing on a physical phone.

Geolocation requires permission and a supported secure context. Localhost is supported for development.

## Security measures and limitations

- Passwords are hashed rather than stored as readable text.
- Authentication uses Laravel sessions.
- Session IDs regenerate after registration and login.
- Logout invalidates the session and regenerates the CSRF token.
- Personal watchlist routes require authentication.
- Ownership checks protect saved-film operations.
- Ownership is assigned on the server.
- Laravel validates incoming data.
- Mutation forms include CSRF tokens.
- Blade escapes displayed user and film names.
- JavaScript uses textContent for API text.
- TMDB credentials stay on the server.
- Supplementary viewing links are restricted to HTTPS TMDB URLs.
- Request limits apply to authentication and selected application routes.

This coursework implementation does not include password recovery, email verification, two-factor authentication or an administrator interface.

For public deployment, configure HTTPS, secure cookies, appropriate trusted proxies and production environment settings, including APP_DEBUG=false. The local development setup is not a complete production deployment configuration.

## Troubleshooting

### Browser cannot connect

Start MySQL and confirm the Laravel server is running.

Leave its terminal open and use the address printed by the server.

### Database connection error

Check the database name, port and credentials in .env.

The main development database is movie_watchlist. A separate installation check previously used after_credits_submission_check.

After changing configuration:

```powershell
php artisan config:clear
```

Restart the development server if necessary.

### Invalid environment file

Put each setting on its own line. Quote values containing spaces:

```dotenv
APP_NAME="After Credits"
```

Avoid duplicate entries and Markdown formatting in .env.

### Account pages display Blade instructions

Check that the files are named exactly:

- layout.blade.php
- login.blade.php
- register.blade.php

Then run:

```powershell
php artisan view:clear
```

### Previous films are missing after adding accounts

Older shared records have no user_id and are intentionally excluded from personal lists.

Add films while signed in to save them to that account.

### Search, details or viewing options unavailable

Check internet access and TMDB_READ_TOKEN.

Inspect local browser developer tools and storage/logs/laravel.log. Do not publish credentials or sensitive logs.

### No viewing options listed

The returned data may contain no UK providers for that film. Try another film to check the feature.

### HTTP 419

The form session or CSRF token may have expired. Refresh the page, sign in if needed and retry.

### HTTP 429

A request limit has been reached. Wait for the limit window to reset.

### Changes are not visible

Save the file and press Ctrl+F5.

For stale templates:

```powershell
php artisan view:clear
```

## Attribution

This product uses the TMDB API but is not endorsed or certified by TMDB.

The approved TMDB logo and notice appear on the Credits page.

Viewing availability is supplied by JustWatch through TMDB.

Cinema locations are credited to OpenStreetMap contributors, and map links open OpenStreetMap.

## Repository

https://github.com/dilip2151/after-credits