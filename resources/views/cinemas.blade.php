<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cinema Finder | After Credits</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body.cinema-page {
            margin: 0;
            background: #f7f3ed;
            color: #382f3a;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            line-height: 1.6;
        }

        .cinema-page .cinema-container {
            width: min(70rem, calc(100% - 2rem));
            margin-inline: auto;
        }

        .cinema-page .cinema-header {
            border-bottom: 1px solid #655168;
            background: #392d3b;
            color: #ffffff;
        }

        .cinema-header nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding-block: 0.75rem;
        }

        .cinema-header a {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            color: #ffffff;
            font-weight: 650;
        }

        .cinema-header .cinema-brand {
            gap: 0.65rem;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
            text-decoration: none;
        }

        .cinema-brand-mark {
            display: grid;
            flex: 0 0 2.5rem;
            place-items: center;
            height: 2.5rem;
            border-radius: 0.65rem;
            background: #67496a;
            font-size: 0.9rem;
        }

        .cinema-header .back-link {
            padding: 0.5rem 1rem;
            border: 1px solid #b5a2b8;
            border-radius: 0.65rem;
            text-decoration: none;
        }

        .cinema-header .back-link:hover {
            background: #554059;
        }

        .cinema-main {
            padding-block: 1.75rem 2.5rem;
        }

        .cinema-banner {
            padding: clamp(1.25rem, 4vw, 3rem);
            border-radius: 1.25rem;
            background: linear-gradient(120deg, #342633, #604858);
            color: #ffffff;
            box-shadow: 0 12px 30px rgb(57 45 59 / 10%);
        }

        .cinema-banner h1 {
            margin: 0;
            color: inherit;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 750;
            line-height: 1.12;
            letter-spacing: -0.04em;
        }

        .cinema-banner p {
            max-width: 58ch;
            margin: 1rem 0 0;
            color: #faedf5;
            font-size: 1.05rem;
            line-height: 1.65;
        }

        .cinema-panel {
            margin-top: 1.5rem;
            padding: clamp(1rem, 3vw, 1.75rem);
            border: 1px solid #d8cdd9;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 4px 16px rgb(57 45 59 / 4%);
        }

        .cinema-panel h2 {
            margin: 0 0 0.5rem;
            color: #382f3a;
            font-size: clamp(1.3rem, 3vw, 1.6rem);
            font-weight: 700;
            line-height: 1.4;
        }

        .cinema-help {
            max-width: 65ch;
            margin: 0 0 1.25rem;
            color: #5e5260;
            font-size: 0.95rem;
        }

        .cinema-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: stretch;
            gap: 0.75rem;
        }

        .cinema-page .cinema-actions button {
            width: 100%;
            min-width: 0;
            min-height: 48px;
            padding: 0.8rem 1rem;
            border: 1px solid #583e5c;
            border-radius: 0.65rem;
            background: #583e5c;
            color: #ffffff;
            font: inherit;
            font-size: 0.95rem;
            font-weight: 700;
            line-height: 1.5;
            white-space: normal;
            cursor: pointer;
        }

        .cinema-page #use-location:hover:not(:disabled) {
            border-color: #402c44;
            background: #402c44;
        }

        .cinema-page #use-birmingham {
            border-color: #806d83;
            background: #f0e8f2;
            color: #49364a;
        }

        .cinema-page #use-birmingham:hover:not(:disabled) {
            border-color: #583e5c;
            background: #e3d5e7;
        }

        .cinema-page .cinema-actions button:disabled {
            opacity: 0.7;
            cursor: wait;
        }

        .cinema-status {
            margin: 1.25rem 0 0;
            color: #5e5260;
            font-size: 0.95rem;
        }

        .cinema-status:empty,
        .cinema-results:empty {
            display: none;
        }

        .cinema-results {
            display: grid;
            gap: 1rem;
            margin: 1rem 0 0;
            padding: 0;
            list-style: none;
        }

        .cinema-result {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 1rem;
            min-width: 0;
            padding: 1.1rem;
            border: 1px solid #d8cdd9;
            border-radius: 0.85rem;
            background: #faf7f2;
            overflow-wrap: anywhere;
        }

        .cinema-result-info {
            min-width: 0;
        }

        .cinema-result-info strong {
            color: #382f3a;
            font-size: 1.05rem;
            line-height: 1.45;
        }

        .cinema-distance {
            display: inline-block;
            margin: 0.6rem 0 0;
            padding: 0.2rem 0.65rem;
            border-radius: 0.5rem;
            background: #eee5f3;
            color: #44334a;
            font-size: 0.875rem;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .cinema-page .cinema-map-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 0.65rem 1rem;
            border: 1px solid #806d83;
            border-radius: 0.65rem;
            background: #f0e8f2;
            color: #49364a;
            font-size: 0.95rem;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
        }

        .cinema-page .cinema-map-link:hover {
            border-color: #583e5c;
            background: #e3d5e7;
        }

        .cinema-credit {
            margin: 1.25rem 0 0;
            color: #5e5260;
            font-size: 0.875rem;
        }

        .cinema-page .cinema-credit a {
            color: #583e5c;
            text-underline-offset: 0.2em;
        }

        .cinema-page :focus-visible {
            outline: 3px solid #392d3b;
            outline-offset: 3px;
            box-shadow: 0 0 0 3px #ffffff;
        }

        .cinema-page .cinema-header a:focus-visible {
            outline-color: #ffdf80;
            box-shadow: 0 0 0 3px #392d3b;
        }

        @media (max-width: 36rem) {
            .cinema-main {
                padding-top: 1.25rem;
            }

            .cinema-actions,
            .cinema-result {
                grid-template-columns: minmax(0, 1fr);
            }

            .cinema-page .cinema-map-link {
                width: 100%;
            }

            .cinema-result {
                padding: 1rem;
            }

            .cinema-header .back-link {
                padding-inline: 0.75rem;
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body class="cinema-page">
    <header class="cinema-header">
        <nav class="cinema-container" aria-label="Main navigation">
            <a class="cinema-brand" href="{{ url('/watchlist') }}">
                <span class="cinema-brand-mark" aria-hidden="true">▶</span>
                After Credits
            </a>

            <a class="back-link" href="{{ url('/watchlist') }}">
                Watchlist
            </a>
        </nav>
    </header>

    <main class="cinema-container cinema-main">
        <section class="cinema-banner" aria-labelledby="cinema-title">
            <h1 id="cinema-title">Find nearby cinemas</h1>

            <p>
                Explore selected Birmingham cinemas within 10 km of your
                approximate location or Birmingham city centre.
                Distances are measured in a straight line.
            </p>
        </section>

        <section class="cinema-panel"
                 aria-labelledby="cinema-search-title"
                 data-search-url="{{ route('cinemas.search', [], false) }}">
            <h2 id="cinema-search-title">Choose a search location</h2>

            <p id="location-help" class="cinema-help">
                Using your location asks for browser permission and sends
                approximate coordinates to this website to find nearby venues.
                You can also search from Birmingham city centre.
                This finder lists cinema locations, not screening times.
            </p>

            <div class="cinema-actions" aria-describedby="location-help">
                <button id="use-location" type="button">
                    Use my location
                </button>

                <button id="use-birmingham" type="button">
                    Search from Birmingham city centre
                </button>
            </div>

            <p id="location-status"
               class="cinema-status"
               role="status"></p>

            <ul id="cinema-results"
                class="cinema-results"
                role="list"></ul>
        </section>

        <p class="cinema-credit">
            Venue locations from
            <a href="https://www.openstreetmap.org/copyright">
                OpenStreetMap contributors</a>.
        </p>
    </main>

    <script>
        const cinemaSection = document.querySelector('[data-search-url]');
        const locationButton = document.querySelector('#use-location');
        const birminghamButton = document.querySelector('#use-birmingham');
        const locationStatus = document.querySelector('#location-status');
        const cinemaResults = document.querySelector('#cinema-results');

        function setSearchBusy(busy) {
            locationButton.disabled = busy;
            birminghamButton.disabled = busy;
            cinemaResults.setAttribute('aria-busy', String(busy));
        }

        async function searchCinemas(latitude, longitude, originLabel) {
            setSearchBusy(true);
            cinemaResults.replaceChildren();
            locationStatus.textContent =
                `Looking for cinemas near ${originLabel}…`;

            const url = new URL(
                cinemaSection.dataset.searchUrl,
                window.location.origin,
            );

            url.searchParams.set('latitude', latitude.toFixed(3));
            url.searchParams.set('longitude', longitude.toFixed(3));

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error('Cinema search failed');
                }

                const { results } = await response.json();

                if (!Array.isArray(results)) {
                    throw new Error('Unexpected cinema response');
                }

                for (const cinema of results) {
                    const row = document.createElement('li');
                    row.className = 'cinema-result';

                    const info = document.createElement('div');
                    info.className = 'cinema-result-info';

                    const name = document.createElement('strong');
                    name.textContent = cinema.name;

                    const nameRow = document.createElement('div');
                    nameRow.append(name);

                    const distance = document.createElement('p');
                    distance.className = 'cinema-distance';
                    distance.textContent = `${cinema.distance_km} km away`;

                    info.append(nameRow, distance);
                    row.append(info);

                    const mapUrl = new URL(cinema.map_url);

                    if (
                        mapUrl.protocol === 'https:' &&
                        ['www.openstreetmap.org', 'openstreetmap.org']
                            .includes(mapUrl.hostname)
                    ) {
                        const mapLink = document.createElement('a');
                        mapLink.className = 'cinema-map-link';
                        mapLink.href = mapUrl.href;
                        mapLink.textContent = 'View on map';
                        mapLink.setAttribute(
                            'aria-label',
                            `View on map: ${cinema.name}`,
                        );

                        row.append(mapLink);
                    }

                    cinemaResults.append(row);
                }

                const count = results.length;

                locationStatus.textContent = count === 0
                    ? `No cinemas in our directory are within 10 km of ${originLabel}.`
                    : `${count} ${count === 1 ? 'cinema' : 'cinemas'} within 10 km of ${originLabel}.`;
            } catch {
                cinemaResults.replaceChildren();
                locationStatus.textContent =
                    'Cinema search is unavailable right now. Please try again.';
            } finally {
                setSearchBusy(false);
            }
        }

        birminghamButton.addEventListener('click', () => {
            searchCinemas(52.486, -1.890, 'Birmingham city centre');
        });

        locationButton.addEventListener('click', () => {
            cinemaResults.replaceChildren();

            if (!navigator.geolocation) {
                locationStatus.textContent =
                    'Location access is unavailable. You can search from Birmingham city centre.';
                return;
            }

            setSearchBusy(true);
            locationStatus.textContent = 'Finding your location…';

            navigator.geolocation.getCurrentPosition(
                ({ coords }) => {
                    searchCinemas(
                        coords.latitude,
                        coords.longitude,
                        'your location',
                    );
                },
                (error) => {
                    locationStatus.textContent = error.code === 1
                        ? 'Location permission was denied. You can search from Birmingham city centre.'
                        : 'Your location could not be detected. Try again or search from Birmingham city centre.';

                    setSearchBusy(false);
                },
                { timeout: 10000 },
            );
        });
    </script>
</body>
</html>