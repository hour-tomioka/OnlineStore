<x-guest-layout>
    <x-slot:title>Forgot password</x-slot:title>

    <h1 class="h4 text-center mb-3">Forgot your password?</h1>
    <p class="text-muted small mb-4">
        Enter your email and we will send you a link to choose a new password.
    </p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Email reset link</button>

        <p class="text-center small mt-3 mb-0">
            <a href="{{ route('login') }}">Back to log in</a>
        </p>
    </form>
</x-guest-layout>