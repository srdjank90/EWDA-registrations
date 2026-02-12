<!-- Styles / Scripts -->
@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
@endif

<form action="{{ route('backend.password.email') }}" method="POST">
    @csrf
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit" class="btn-loader">
        Send Password Reset Link
    </button>
</form>
@if ($errors->any())
    <div class="response-errors">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('status'))
    <div class="response-status">
        {{ session('status') }}
    </div>
@endif
