<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | After Credits</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f7f3ed;
            color: #382f3a;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            line-height: 1.6;
        }

        a {
            color: #583e5c;
            text-underline-offset: 0.2em;
        }

        .page-header {
            background: #392d3b;
        }

        .page-header nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            width: min(70rem, calc(100% - 2rem));
            margin-inline: auto;
            padding-block: 0.75rem;
        }

        .page-header a {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            color: #ffffff;
            font-weight: 650;
        }

        .brand {
            font-size: 1.15rem;
            text-decoration: none;
        }

        main {
            width: min(29rem, calc(100% - 2rem));
            margin: clamp(1.5rem, 6vw, 4rem) auto;
        }

        .account-card {
            padding: clamp(1.25rem, 4vw, 2rem);
            border: 1px solid #d8cdd9;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 8px 24px rgb(57 45 59 / 8%);
        }

        h1 {
            margin: 0;
            font-size: 1.9rem;
            line-height: 1.2;
        }

        .intro {
            margin: 0.75rem 0 1.5rem;
            color: #5e5260;
        }

        .field {
            margin-bottom: 1.1rem;
        }

        label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: 650;
        }

        input {
            width: 100%;
            min-width: 0;
            min-height: 48px;
            padding: 0.7rem 0.85rem;
            border: 1px solid #806d83;
            border-radius: 0.65rem;
            background: #ffffff;
            color: #382f3a;
            font: inherit;
        }

        input[aria-invalid="true"] {
            border: 2px solid #8b263b;
        }

        button {
            width: 100%;
            min-height: 48px;
            padding: 0.75rem 1rem;
            border: 1px solid #583e5c;
            border-radius: 0.65rem;
            background: #583e5c;
            color: #ffffff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            background: #402c44;
        }

        .help {
            margin: 0.4rem 0 0;
            color: #5e5260;
            font-size: 0.9rem;
        }

        .error {
            margin: 0.4rem 0 0;
            color: #8b263b;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .account-link {
            margin: 1.25rem 0 0;
            text-align: center;
        }

        .account-link a {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            font-weight: 650;
        }

        :focus-visible {
            outline: 3px solid #392d3b;
            outline-offset: 3px;
        }

        .page-header a:focus-visible {
            outline-color: #ffdf80;
        }

        p,
        a {
            overflow-wrap: anywhere;
        }
    </style>
</head>

<body>
    <header class="page-header">
        <nav aria-label="Main navigation">
            <a class="brand" href="{{ url('/watchlist') }}">
                ▶ After Credits
            </a>

            <a href="{{ route('credits.index') }}">Credits</a>
        </nav>
    </header>

    <main>
        <section class="account-card" aria-labelledby="account-title">
            @yield('content')
        </section>
    </main>
</body>
</html>