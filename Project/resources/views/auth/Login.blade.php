{{-- filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\resources\views\auth\login.blade.php --}}
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <main class="login-page">
        <section class="login-card">
            <h1>Login</h1>

            @auth
                <div class="alert success">
                    Je bent al ingelogd als <strong>{{ auth()->user()->name }}</strong>.
                </div>

                <a href="{{ route('dashboard') }}" class="button">Naar dashboard</a>
            @else
                @if ($errors->any())
                    <div class="alert error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="login-form">
                    @csrf

                    <div class="field">
                        <label for="email">E-mail</label>
                        <input
                            id="email"s
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                        >
                    </div>

                    <div class="field">
                        <label for="password">Wachtwoord</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                        >
                    </div>

                    <button type="submit" class="button">Inloggen</button>
                </form>

                <p class="hint">
                    Dev account: <strong>admin@local.test</strong> / <strong>Admin</strong>
                </p>
            @endauth
        </section>
    </main>
</body>
</html>