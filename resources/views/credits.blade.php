<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Credits | After Credits</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body.credits-page {
            margin: 0;
            background: #f7f3ed;
            color: #382f3a;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            line-height: 1.6;
        }

        .credits-container {
            width: min(70rem, calc(100% - 2rem));
            margin-inline: auto;
        }

        .credits-header {
            border-bottom: 1px solid #655168;
            background: #392d3b;
        }

        .credits-header nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding-block: 0.75rem;
        }

        .credits-header a {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            color: #ffffff;
            font-weight: 650;
            text-decoration: none;
        }

        .credits-brand {
            gap: 0.65rem;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
        }

        .credits-brand-mark {
            display: grid;
            flex: 0 0 2.5rem;
            place-items: center;
            height: 2.5rem;
            border-radius: 0.65rem;
            background: #67496a;
            font-size: 0.9rem;
        }

        .credits-header .back-link {
            padding: 0.5rem 1rem;
            border: 1px solid #b5a2b8;
            border-radius: 0.65rem;
        }

        .credits-header .back-link:hover {
            background: #554059;
        }

        .credits-main {
            padding-block: 1.75rem 2.5rem;
        }

        .credits-banner {
            padding: clamp(1.25rem, 4vw, 3rem);
            border-radius: 1.25rem;
            background: linear-gradient(120deg, #342633, #604858);
            color: #ffffff;
            box-shadow: 0 12px 30px rgb(57 45 59 / 10%);
        }

        .credits-banner h1 {
            margin: 0;
            color: inherit;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 750;
            line-height: 1.12;
            letter-spacing: -0.04em;
        }

        .credits-banner p {
            max-width: 55ch;
            margin: 1rem 0 0;
            color: #faedf5;
            font-size: 1.05rem;
        }

        .credits-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
            gap: 1.25rem;
            margin-top: 1.5rem;
        }

        .credit-card {
            min-width: 0;
            padding: clamp(1rem, 3vw, 1.75rem);
            border: 1px solid #d8cdd9;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 4px 16px rgb(57 45 59 / 4%);
        }

        .credit-card:first-child {
            grid-column: 1 / -1;
        }

        .credit-card h2 {
            margin: 0 0 0.85rem;
            color: #382f3a;
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.4;
        }

        .credit-card p {
            margin: 0 0 1rem;
        }

        .credit-card p:last-child {
            margin-bottom: 0;
        }

        .credit-card a {
            color: #583e5c;
            text-underline-offset: 0.2em;
        }

        .credit-card a:hover {
            text-decoration-thickness: 2px;
        }

        .tmdb-logo-link {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding-block: 0.5rem;
        }

        .tmdb-logo-link img {
            display: block;
            width: 140px;
            max-width: 100%;
            height: auto;
        }

        .credit-note {
            padding: 0.85rem 1rem;
            border: 1px solid #c4b3c7;
            border-radius: 0.65rem;
            background: #f0e8f2;
            color: #49364a;
            font-size: 0.95rem;
        }

        .credits-page :focus-visible {
            outline: 3px solid #392d3b;
            outline-offset: 3px;
            box-shadow: 0 0 0 3px #ffffff;
        }

        .credits-header a:focus-visible {
            outline-color: #ffdf80;
            box-shadow: 0 0 0 3px #392d3b;
        }

        @media (max-width: 40rem) {
            .credits-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .credits-main {
                padding-top: 1.25rem;
            }
        }
    </style>
</head>

<body class="credits-page">
    <header class="credits-header">
        <nav class="credits-container" aria-label="Main navigation">
            <a class="credits-brand" href="{{ url('/watchlist') }}">
                <span class="credits-brand-mark" aria-hidden="true">▶</span>
                After Credits
            </a>

            <a class="back-link" href="{{ url('/watchlist') }}">
                Watchlist
            </a>
        </nav>
    </header>

    <main class="credits-container credits-main">
        <section class="credits-banner" aria-labelledby="credits-title">
            <h1 id="credits-title">Credits</h1>
            <p>
                The services and contributors behind our film information,
                viewing options and cinema locations.
            </p>
        </section>

        <div class="credits-grid">
            <section class="credit-card" aria-labelledby="movie-data-title">
                <h2 id="movie-data-title">Movie information</h2>

                <p>
                    <a class="tmdb-logo-link"
                       href="https://www.themoviedb.org/">
                        <img src="{{ asset('images/tmdb-logo.svg') }}"
                             alt="The Movie Database"
                             width="140">
                    </a>
                </p>

                <p>
                    Film titles, posters, release dates and synopses
                    are provided by The Movie Database (TMDB).
                </p>

                <p class="credit-note">
                    This product uses the TMDB API but is not endorsed
                    or certified by TMDB.
                </p>
            </section>

            <section class="credit-card" aria-labelledby="availability-title">
                <h2 id="availability-title">Where to watch</h2>

                <p>
                    UK subscription, rental and purchase availability
                    is supplied by
                    <a href="https://www.justwatch.com/uk">JustWatch</a>
                    through the TMDB API.
                </p>

                <p>
                    Availability can change. Check the provider for
                    current access, subscription requirements and prices.
                </p>
            </section>

            <section class="credit-card" aria-labelledby="cinema-data-title">
                <h2 id="cinema-data-title">Cinema locations</h2>

                <p>
                    Cinema location information is credited to
                    <a href="https://www.openstreetmap.org/copyright">
                        OpenStreetMap contributors</a>.
                    Map links open OpenStreetMap.
                </p>

                <p>
                    Cinema Finder uses a selected Birmingham venue
                    directory. It does not provide a complete cinema
                    directory or film screening times.
                </p>
            </section>
        </div>
    </main>
</body>
</html>