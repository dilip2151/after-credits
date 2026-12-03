<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My watchlist | After Credits</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body.watchlist-site {
            margin: 0;
            background: #f7f3ed;
            color: #382f3a;
            font-family: system-ui, sans-serif;
            line-height: 1.55;
        }

        .watchlist-site .page-container {
            width: min(70rem, calc(100% - 2rem));
            margin-inline: auto;
        }

        .watchlist-site .page-header {
            background: #392d3b;
            color: #fff;
        }

        .page-header nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-block: 0.75rem;
        }

        .page-header a {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            color: #fff;
            font-weight: 650;
        }

        .page-brand {
            text-decoration: none;
        }

        .watchlist-banner {
            position: relative;
            isolation: isolate;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(16rem, 20rem);
            align-items: center;
            gap: 2rem;
            overflow: hidden;
            margin-block: 1.5rem;
            padding: clamp(1.25rem, 4vw, 3rem);
            border-radius: 1.25rem;
            background: linear-gradient(120deg, #342633, #604858);
            color: #fff;
        }

        .watchlist-banner h1 {
            margin: 0;
            color: inherit;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 750;
            letter-spacing: -0.04em;
        }

        .watchlist-banner h1 em {
            color: #f3dce9;
        }

        .watchlist-banner .banner-intro {
            max-width: 34ch;
            margin: 0.75rem 0 0;
            color: #faedf5;
        }

        .banner-posters {
            position: absolute;
            z-index: -1;
            inset: 0 25% 0 15%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.22;
            pointer-events: none;
        }

        .banner-posters img {
            width: clamp(4rem, 12vw, 9rem);
            min-width: 0;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            border-radius: 0.6rem;
            transform: rotate(-8deg);
        }

        .banner-posters img + img {
            margin-left: -1rem;
        }

        .banner-posters img:nth-child(even) {
            transform: rotate(8deg);
        }

        .watchlist-totals {
            padding: 1rem;
            border: 1px solid #aa8fa7;
            border-radius: 1rem;
            background: #49364a;
        }

        .watchlist-totals h2 {
            margin: 0 0 0.75rem;
            color: #fff;
            font-size: 1rem;
        }

        .count-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
        }

        .count-grid a {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            padding: 0.75rem;
            border-radius: 0.6rem;
            background: #e7efdf;
            color: #304332;
            text-decoration: none;
        }

        .count-grid a:last-child {
            background: #eee5f3;
            color: #44334a;
        }

        .count-grid strong {
            font-size: 2rem;
            line-height: 1.1;
        }

        .page-navigation {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.65rem;
            margin-bottom: 1rem;
        }

        .page-navigation a {
            display: grid;
            place-items: center;
            min-height: 44px;
            padding: 0.65rem;
            border: 1px solid #ddd2da;
            border-radius: 0.65rem;
            background: #fff;
            color: #44334a;
            font-weight: 650;
            text-align: center;
        }

        .watchlist-site [aria-current="page"] {
            outline: 2px solid #765181;
            outline-offset: 2px;
        }

        .content-panel {
            margin-bottom: 1.5rem;
            padding: clamp(1rem, 3vw, 1.75rem);
            border: 1px solid #ddd2da;
            border-radius: 1rem;
            background: #fff;
        }

        .content-panel > h2 {
            margin: 0 0 1rem;
            font-size: 1.5rem;
        }

        .search-controls {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 0.65rem;
            margin-top: 0.4rem;
        }

        .watchlist-site input {
            box-sizing: border-box;
            min-width: 0;
            width: 100%;
            min-height: 44px;
        }

        .watchlist-site button {
            min-height: 44px;
            max-width: 100%;
            border-radius: 0.65rem;
            white-space: normal;
        }

        .watchlist-site button:not(.secondary):not(.btn-close) {
            background: #5b405d;
            color: #fff;
        }

        .watchlist-site .secondary {
            border-color: #cdbace;
            background: #f1e8f2;
            color: #44334a;
        }

        .watchlist-site .film-list {
            display: grid;
            gap: 0.75rem;
            margin: 1rem 0 0;
            padding: 0;
            list-style: none;
        }

        .watchlist-site .film-row {
            min-width: 0;
            padding: 1rem;
            border: 1px solid #ddd2da;
            border-radius: 0.85rem;
            background: #faf7f2;
            overflow-wrap: anywhere;
        }

        .watchlist-site .saved-film {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: start;
            gap: 0.85rem;
        }

        .saved-film .film-details {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 0;
        }

        .saved-film h3 {
            margin: 0;
            font-size: 1.1rem;
        }

        .saved-film-poster {
            display: grid;
            place-items: center;
            flex: 0 0 3.5rem;
            width: 3.5rem;
            aspect-ratio: 2 / 3;
            overflow: hidden;
            border-radius: 0.5rem;
            background: #eee5f3;
            font-size: 0.7rem;
            text-align: center;
        }

        .saved-film-poster img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .film-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .film-actions form {
            margin: 0;
        }

        .film-availability {
            grid-column: 1 / -1;
        }

        .watchlist-site a {
            overflow-wrap: anywhere;
        }

        .watchlist-site :focus-visible {
            outline: 3px solid #765181;
            outline-offset: 3px;
        }

        .watchlist-site [hidden] {
            display: none !important;
        }

        .watchlist-site .error:empty,
        #film-search-status:empty {
            display: none;
        }

        #film-details-modal .modal-content {
            background: #f7f3ed;
            color: #382f3a;
        }

        @media (max-width: 44rem) {
            .watchlist-banner {
                grid-template-columns: minmax(0, 1fr);
                gap: 1.25rem;
            }

            .watchlist-site .saved-film {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 24rem) {
            .search-controls {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .shared-demo-notice {
            margin-bottom: 1rem;
            padding: 0.8rem 1rem;
            border: 1px solid #cdbace;
            border-radius: 0.65rem;
            background: #eee5f3;
            color: #44334a;
            overflow-wrap: anywhere;
        }
    </style>

    <script src="{{ asset('js/movie-search.js') }}" defer></script>
</head>

<body class="watchlist-site">
    @php
        $watchedItems = $items->where('watched', true);
        $unwatchedItems = $items->where('watched', false);
        $bannerFilms = $items->filter(fn ($item) => $item->tmdb_id)->take(4);
    @endphp

    <header class="page-header">
        <nav class="page-container" aria-label="Main navigation">
            <a class="page-brand" href="{{ url('/watchlist') }}">
                ▶ After Credits
            </a>
            <a href="{{ route('credits.index') }}">Credits</a>
        </nav>
    </header>

    <main class="page-container">
        <section class="watchlist-banner" aria-labelledby="page-title">
            <div>
                <h1 id="page-title">My <em>watchlist</em></h1>
                <p class="banner-intro">
                    Keep track of the films you want to see and the ones you’ve watched.
                </p>
            </div>

            <div class="banner-posters" aria-hidden="true">
                @foreach ($bannerFilms as $film)
                    <img src="{{ route('watchlist.poster', ['item' => $film->id]) }}"
                         alt=""
                         width="96"
                         height="144"
                         onerror="this.remove()">
                @endforeach
            </div>

            <aside class="watchlist-totals" aria-labelledby="totals-title">
                <h2 id="totals-title">Watchlist at a glance</h2>

                <div class="count-grid">
                    <a href="#yet-to-watch" data-view-link="yet-to-watch">
                        <span>Yet to watch</span>
                        <strong id="unwatched-count">{{ $unwatchedItems->count() }}</strong>
                    </a>

                    <a href="#watched" data-view-link="watched">
                        <span>Watched</span>
                        <strong id="watched-count">{{ $watchedItems->count() }}</strong>
                    </a>
                </div>
            </aside>
        </section>

        <aside class="shared-demo-notice" aria-label="Shared watchlist information">
            <strong>Shared demo watchlist.</strong>
            Films added or removed here are visible to everyone using this site.
        </aside>

        <nav class="page-navigation" aria-label="Watchlist navigation">
            <a href="#find-a-film" data-view-link="find-a-film">Find a film</a>
            <a href="{{ route('cinemas.index') }}">Cinema Finder</a>
        </nav>

        <section class="content-panel"
                 data-page-panel="find-a-film"
                 aria-labelledby="film-search-title">
            <h2 id="film-search-title">Find a film</h2>

            <form id="film-search-form"
                  method="GET"
                  action="{{ route('movies.search') }}">
                <label for="film-query">Film title to search</label>

                <div class="search-controls">
                    <input id="film-query"
                           name="query"
                           type="search"
                           minlength="1"
                           maxlength="100"
                           autocomplete="off"
                           required>
                    <button type="submit">Search</button>
                </div>
            </form>

            <p id="film-search-status" role="status"></p>
            <ul id="film-search-results" class="film-list" role="list"></ul>

            <form method="POST"
                  action="{{ route('watchlist.store') }}"
                  hidden>
                @csrf
                <input id="title" name="title" type="hidden">
            </form>

            @error('title')
                <p class="error" role="alert">{{ $message }}</p>
            @enderror

            @error('tmdb_id')
                <p class="error" role="alert">{{ $message }}</p>
            @enderror
        </section>

        @foreach ([
            'yet-to-watch' => ['Yet to watch', $unwatchedItems],
            'watched' => ['Watched', $watchedItems],
        ] as $view => [$heading, $films])
            <section class="content-panel"
                     data-page-panel="{{ $view }}"
                     aria-labelledby="{{ $view }}-heading"
                     hidden>
                <h2 id="{{ $view }}-heading" tabindex="-1">{{ $heading }}</h2>

                <p data-list-empty @if ($films->isNotEmpty()) hidden @endif>
                    No films in this list yet.
                </p>

                <ul id="{{ $view }}-films" class="film-list" role="list">
                    @foreach ($films as $item)
                        <li class="film-row saved-film">
                            <div class="film-details">
                                <span class="saved-film-poster" aria-hidden="true">
                                    @if ($item->tmdb_id)
                                        <img src="{{ route('watchlist.poster', ['item' => $item->id]) }}"
                                             alt=""
                                             width="56"
                                             height="84"
                                             loading="lazy"
                                             onerror="this.parentElement.textContent = 'No poster'">
                                    @else
                                        No poster
                                    @endif
                                </span>

                                <h3>{{ $item->title }}</h3>
                            </div>

                            <div class="film-actions">
                                @unless ($item->watched)
                                    <form method="POST"
                                          data-mark-watched
                                          action="{{ route('watchlist.mark-watched', ['item' => $item->id]) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button class="secondary"
                                                type="submit"
                                                aria-label="Mark {{ $item->title }} as watched">
                                            Mark as watched
                                        </button>

                                        <p class="error" role="alert" data-watch-error></p>
                                    </form>
                                @endunless

                                <form method="POST"
                                      data-remove-film="{{ $item->title }}"
                                      action="{{ route('watchlist.destroy', ['item' => $item->id]) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button class="secondary"
                                            type="submit"
                                            aria-label="Remove {{ $item->title }}">
                                        Remove
                                    </button>
                                </form>
                            </div>

                            @if ($item->tmdb_id && !$item->watched)
                                <div class="film-availability" data-saved-watch-link>
                                    <a href="https://www.themoviedb.org/movie/{{ $item->tmdb_id }}/watch?locale=GB"
                                       aria-label="Where to watch {{ $item->title }} in the UK">
                                        Where to watch
                                    </a>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </main>

    <div class="modal fade"
         id="film-details-modal"
         tabindex="-1"
         aria-labelledby="film-details-title"
         aria-hidden="true"
         data-details-url="{{ route('movies.details', ['movie' => 'MOVIE_ID'], false) }}">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="film-details-title">Film details</h2>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p id="film-details-status" role="status"></p>
                    <div id="film-details-content"
                         class="d-flex flex-wrap align-items-start gap-3"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const pagePanels = document.querySelectorAll('[data-page-panel]');
        const navigationLinks = document.querySelectorAll('[data-view-link]');

        function showSelectedView() {
            const requestedView = window.location.hash.slice(1);
            const validViews = ['find-a-film', 'yet-to-watch', 'watched'];

            const view = validViews.includes(requestedView)
                ? requestedView
                : 'find-a-film';

            pagePanels.forEach((panel) => {
                panel.hidden = panel.dataset.pagePanel !== view;
            });

            navigationLinks.forEach((link) => {
                if (link.dataset.viewLink === view) {
                    link.setAttribute('aria-current', 'page');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        }

        window.addEventListener('hashchange', showSelectedView);
        showSelectedView();

        document.querySelectorAll('[data-remove-film]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                const confirmed = window.confirm(
                    `Remove "${form.dataset.removeFilm}" from your watchlist?`
                );

                if (!confirmed) {
                    event.preventDefault();
                }
            });
        });

        document.querySelectorAll('[data-mark-watched]').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                const button = form.querySelector('button');
                const errorMessage = form.querySelector('[data-watch-error]');

                if (button.disabled) {
                    return;
                }

                button.disabled = true;
                errorMessage.textContent = '';

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: { Accept: 'application/json' },
                        body: new FormData(form),
                    });

                    if (!response.ok) {
                        throw new Error('Could not update film');
                    }

                    const result = await response.json();

                    if (result.watched !== true) {
                        throw new Error('Unexpected update response');
                    }

                    const card = form.closest('.saved-film');
                    const watchedList = document.querySelector('#watched-films');

                    card.querySelector('[data-saved-watch-link]')?.remove();
                    form.remove();
                    watchedList.prepend(card);

                    const unwatchedCount = document.querySelector('#unwatched-count');
                    const watchedCount = document.querySelector('#watched-count');

                    unwatchedCount.textContent = Number(unwatchedCount.textContent) - 1;
                    watchedCount.textContent = Number(watchedCount.textContent) + 1;

                    pagePanels.forEach((panel) => {
                        const emptyMessage = panel.querySelector('[data-list-empty]');

                        if (emptyMessage) {
                            emptyMessage.hidden = panel.querySelector('ul').children.length > 0;
                        }
                    });

                    document.querySelector('#yet-to-watch-heading').focus();
                } catch {
                    errorMessage.textContent = 'Could not confirm the update. Please try again.';
                    button.disabled = false;
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>
</body>
</html>