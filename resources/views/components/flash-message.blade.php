@php
    $statusText = match (session('status')) {
        'profile-updated' => 'Your profile has been updated.',
        'password-updated' => 'Your password has been changed.',
        'verification-link-sent' => 'A new verification link has been sent to your email.',
        default => session('status'),
    };

    $messages = [
        'success' => session('success'),
        'danger' => session('error'),
        'info' => $statusText,
    ];
@endphp

@foreach ($messages as $type => $message)
    @if ($message)
        <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
@endforeach