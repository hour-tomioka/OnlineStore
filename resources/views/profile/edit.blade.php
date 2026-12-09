<x-app-layout>
    <x-slot:title>Profile</x-slot:title>

    <x-slot name="header">
        <h1 class="h4 mb-0">Profile</h1>
    </x-slot>

    <div class="row g-4">
        {{-- Profile information --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5">Profile information</h2>
                    <p class="text-muted small">Update your name and email address.</p>

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   required autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required autocomplete="username">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Change password --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5">Change password</h2>
                    <p class="text-muted small">Use a long, random password to stay secure.</p>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current password</label>
                            <input id="current_password" type="password" name="current_password"
                                   class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                   autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">New password</label>
                            <input id="new_password" type="password" name="password"
                                   class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                   autocomplete="new-password">
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">Confirm new password</label>
                            <input id="new_password_confirmation" type="password" name="password_confirmation"
                                   class="form-control" autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-primary">Change password</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Delete account --}}
        <div class="col-12">
            <div class="card border-danger shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 text-danger">Delete account</h2>
                    <p class="text-muted small">
                        This permanently deletes your account. Enter your password to confirm.
                    </p>

                    <form method="POST" action="{{ route('profile.destroy') }}"
                          onsubmit="return confirm('Are you sure? This cannot be undone.');"
                          class="row g-2 align-items-start">
                        @csrf
                        @method('DELETE')

                        <div class="col-12 col-sm-6 col-md-4">
                            <input type="password" name="password" placeholder="Your password"
                                   class="form-control @error('password', 'userDeletion') is-invalid @enderror">
                            @error('password', 'userDeletion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-auto">
                            <button type="submit" class="btn btn-danger">Delete account</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>