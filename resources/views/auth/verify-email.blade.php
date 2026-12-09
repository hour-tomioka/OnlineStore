<x-guest-layout>
    <x-slot:title>Verify email</x-slot:title>

    <h1 class="h4 text-center mb-3">Verify your email</h1>
    <p class="text-muted small mb-4">
        Thanks for signing up! Please click the link we just emailed you.
        Didn't get it? We can send another one.
    </p>

    <div class="d-flex justify-content-between align-items-center">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Resend email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link">Log out</button>
        </form>
    </div>
</x-guest-layout>