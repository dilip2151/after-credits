const searchForm = document.querySelector('#film-search-form');
const searchInput = document.querySelector('#film-query');
const searchButton = searchForm.querySelector('button[type="submit"]');
const searchStatus = document.querySelector('#film-search-status');
const searchResults = document.querySelector('#film-search-results');
const watchlistInput = document.querySelector('#title');

const filmDetailsModal = document.querySelector('#film-details-modal');
const filmDetailsTitle = document.querySelector('#film-details-title');
const filmDetailsStatus = document.querySelector('#film-details-status');
const filmDetailsContent = document.querySelector('#film-details-content');

let activeSearch = null;
let searchTimer = null;
let detailsRequest = null;
let savingFilm = false;
let savedListNeedsRefresh = false;

const savedFilmIds = new Set();

// Create the Bootstrap save confirmation.
const saveFeedback = document.createElement('div');
saveFeedback.className = 'toast-container position-fixed bottom-0 end-0 p-3';
saveFeedback.setAttribute('role', 'status');

const saveToast = document.createElement('div');
saveToast.className = 'toast';
saveToast.setAttribute('aria-atomic', 'true');

const saveToastMessage = document.createElement('div');
saveToastMessage.className = 'toast-body';

saveToast.append(saveToastMessage);
saveFeedback.append(saveToast);
document.body.append(saveFeedback);

function showSaveConfirmation(message) {
    saveToastMessage.textContent = message;

    if (window.bootstrap?.Toast) {
        window.bootstrap.Toast.getOrCreateInstance(saveToast).show();
    } else {
        searchStatus.textContent = message;
    }
}

// Reload saved films when the user opens Yet to watch after adding a film.
function refreshSavedList() {
    if (savedListNeedsRefresh && window.location.hash === '#yet-to-watch') {
        window.location.reload();
    }
}

window.addEventListener('hashchange', refreshSavedList);

// Build one search result.
function createFilmRow(film) {
    const row = document.createElement('li');
    row.className = 'film-row search-film-card';

    const poster = document.createElement('div');
    poster.className = 'search-film-poster';
    poster.setAttribute('aria-hidden', 'true');
    poster.textContent = 'No poster';

    if (
        typeof film.poster_path === 'string' &&
        /^\/[\w-]+\.(jpe?g|png|webp)$/i.test(film.poster_path)
    ) {
        const image = document.createElement('img');
        image.alt = '';
        image.loading = 'lazy';
        image.decoding = 'async';

        image.addEventListener('error', () => {
            poster.textContent = 'No poster';
        }, { once: true });

        image.src = `https://image.tmdb.org/t/p/w185${film.poster_path}`;
        poster.replaceChildren(image);
    }

    const info = document.createElement('div');
    info.className = 'search-film-info';

    const title = document.createElement('h3');
    title.textContent = film.title;
    info.append(title);

    const year = film.release_date?.slice(0, 4);

    if (year) {
        const releaseYear = document.createElement('p');
        releaseYear.className = 'search-film-year';
        releaseYear.textContent = year;
        info.append(releaseYear);
    }

    const filmLabel = year ? `${film.title} (${year})` : film.title;

    const addButton = document.createElement('button');
    addButton.type = 'button';
    addButton.textContent = 'Add to watchlist';
    addButton.setAttribute('aria-label', `Add ${filmLabel} to watchlist`);

    const saveError = document.createElement('p');
    saveError.className = 'error';
    saveError.setAttribute('role', 'alert');

    addButton.addEventListener('click', () => {
        saveFilm(film, filmLabel, addButton, saveError);
    });

    if (savedFilmIds.has(film.id)) {
        addButton.disabled = true;
        addButton.textContent = 'Added';
        addButton.setAttribute('aria-label', `${filmLabel} added to watchlist`);
    }

    const detailsButton = document.createElement('button');
    detailsButton.type = 'button';
    detailsButton.className = 'secondary';
    detailsButton.textContent = 'Film details';
    detailsButton.setAttribute('aria-label', `Film details for ${filmLabel}`);

    detailsButton.addEventListener('click', () => {
        showFilmDetails(film, detailsButton);
    });

    const actions = document.createElement('div');
    actions.className = 'd-flex flex-wrap gap-2';
    actions.append(addButton, detailsButton);

    info.append(actions, saveError);

    const watchLink = document.createElement('a');
    watchLink.textContent = 'Where to watch';
    watchLink.href =
        `https://www.themoviedb.org/movie/${encodeURIComponent(film.id)}/watch?locale=GB`;
    watchLink.setAttribute('aria-label', `Where to watch ${film.title} in the UK`);

    const options = document.createElement('div');
    options.className = 'search-film-options';
    options.append(watchLink);

    row.append(poster, info, options);

    return row;
}

// Save a film through Laravel without leaving the search results.
async function saveFilm(film, filmLabel, button, errorMessage) {
    if (savingFilm) {
        errorMessage.textContent = 'Another film is being saved. Try again in a moment.';
        return;
    }

    savingFilm = true;
    button.disabled = true;
    button.textContent = 'Adding…';
    errorMessage.textContent = '';

    const form = watchlistInput.form;
    const data = new FormData(form);

    data.set('title', film.title);
    data.set('tmdb_id', String(film.id));

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: data,
        });

        if (response.status !== 201) {
            throw new Error('Film could not be saved');
        }

        const result = await response.json();

        if (!Number.isInteger(result.unwatched_count)) {
            throw new Error('Unexpected save response');
        }

        savedFilmIds.add(film.id);
        savedListNeedsRefresh = true;

        document.querySelector('#unwatched-count').textContent =
            result.unwatched_count;

        button.textContent = 'Added';
        button.setAttribute('aria-label', `${filmLabel} added to watchlist`);

        showSaveConfirmation(`${filmLabel} added to your watchlist.`);
        refreshSavedList();
    } catch {
        button.disabled = false;
        button.textContent = 'Add to watchlist';

        errorMessage.textContent =
            'Could not confirm the save. Check your watchlist before trying again.';
    } finally {
        savingFilm = false;
    }
}

// Cancel the previous search and clear the displayed results.
function clearSearch() {
    clearTimeout(searchTimer);
    searchTimer = null;

    activeSearch?.abort();
    activeSearch = null;

    searchButton.disabled = false;
    searchResults.replaceChildren();
    searchResults.setAttribute('aria-busy', 'false');
    searchStatus.textContent = '';
}

// Start searching after the user pauses typing.
function scheduleFilmSearch(event) {
    clearSearch();

    if (event?.isComposing || searchInput.value.trim().length === 0) {
        return;
    }

    searchTimer = setTimeout(() => {
        searchTimer = null;
        searchForm.requestSubmit();
    }, 400);
}

searchInput.addEventListener('input', scheduleFilmSearch);
searchInput.addEventListener('compositionstart', clearSearch);
searchInput.addEventListener('compositionend', scheduleFilmSearch);

// Both the Search button and automatic search use this function.
async function searchFilms(event) {
    event.preventDefault();
    clearSearch();

    const query = searchInput.value.trim();

    if (query.length === 0) {
        searchStatus.textContent = 'Enter a film title.';
        return;
    }

    const request = new AbortController();
    activeSearch = request;

    const url = new URL(searchForm.action);
    url.searchParams.set('query', query);

    searchButton.disabled = true;
    searchResults.setAttribute('aria-busy', 'true');
    searchStatus.textContent = 'Searching for films…';

    try {
        const response = await fetch(url, {
            headers: { Accept: 'application/json' },
            signal: request.signal,
        });

        if (!response.ok) {
            throw new Error('Film search failed');
        }

        const data = await response.json();

        if (activeSearch !== request) {
            return;
        }

        if (!Array.isArray(data.results)) {
            throw new Error('Unexpected search response');
        }

        for (const film of data.results) {
            searchResults.append(createFilmRow(film));
        }

        searchStatus.textContent = data.results.length === 0
            ? 'No films found. Try a different title.'
            : `${data.results.length} matches shown.`;
    } catch {
        if (activeSearch === request) {
            searchResults.replaceChildren();
            searchStatus.textContent =
                'Film search is unavailable right now. Please try again.';
        }
    } finally {
        if (activeSearch === request) {
            activeSearch = null;
            searchButton.disabled = false;
            searchResults.setAttribute('aria-busy', 'false');
        }
    }
}

searchForm.addEventListener('submit', searchFilms);

// Cancel an unfinished details request when the modal closes.
filmDetailsModal.addEventListener('hide.bs.modal', () => {
    detailsRequest?.abort();
});

// Open the modal and fetch the film's synopsis from Laravel.
async function showFilmDetails(film, trigger) {
    if (!window.bootstrap?.Modal) {
        searchStatus.textContent =
            'Film details could not open. Refresh the page and try again.';
        return;
    }

    detailsRequest?.abort();

    const request = new AbortController();
    detailsRequest = request;

    filmDetailsTitle.textContent = film.title;
    filmDetailsContent.replaceChildren();
    filmDetailsStatus.textContent = 'Loading film details…';

    filmDetailsModal.addEventListener('hidden.bs.modal', () => {
        trigger.focus();
    }, { once: true });

    window.bootstrap.Modal.getOrCreateInstance(filmDetailsModal).show(trigger);

    try {
        const url = filmDetailsModal.dataset.detailsUrl.replace(
            'MOVIE_ID',
            encodeURIComponent(film.id),
        );

        const response = await fetch(url, {
            headers: { Accept: 'application/json' },
            signal: request.signal,
        });

        if (!response.ok) {
            throw new Error('Film details request failed');
        }

        const details = await response.json();

        if (request.signal.aborted) {
            return;
        }

        if (
            typeof film.poster_path === 'string' &&
            /^\/[\w-]+\.(jpe?g|png|webp)$/i.test(film.poster_path)
        ) {
            const poster = document.createElement('img');
            poster.alt = '';
            poster.width = 96;
            poster.height = 144;
            poster.className = 'rounded object-fit-cover';

            poster.addEventListener('error', () => {
                poster.remove();
            }, { once: true });

            poster.src = `https://image.tmdb.org/t/p/w185${film.poster_path}`;
            filmDetailsContent.append(poster);
        }

        const description = document.createElement('div');
        description.style.flex = '1 1 14rem';

        if (details.release_year) {
            const year = document.createElement('p');
            year.className = 'fw-semibold mb-2';
            year.textContent = details.release_year;
            description.append(year);
        }

        const synopsis = document.createElement('p');
        synopsis.textContent = details.overview || 'No synopsis available.';
        description.append(synopsis);

        filmDetailsContent.append(description);
        filmDetailsStatus.textContent = '';
    } catch {
        if (!request.signal.aborted) {
            filmDetailsStatus.textContent =
                'Could not load film details. Close this window and try again.';
        }
    }
}