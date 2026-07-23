<x-guest-layout>
    <h5>Masuk ke Akun Anda</h5>
    <p class="sub-title">Silakan masukkan email dan kata sandi untuk melanjutkan.</p>

    @if (session('status'))
        <div class="alert alert-success py-2 mb-3" style="font-size:0.85rem;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   id="email"
                   name="email"
                   placeholder="contoh@email.com"
                   value="{{ old('email') }}"
                   required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <div class="password-wrapper">
                <input type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       id="password"
                       name="password"
                       placeholder="Masukkan kata sandi"
                       required>
                <span class="toggle-pw" onclick="togglePassword()">
                    <i class="bi bi-eye" id="eye-icon"></i>
                </span>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Remember & Forgot -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-muted" for="remember" style="font-size:0.82rem;">
                    Ingat saya
                </label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-decoration-none"
                   style="font-size:0.82rem; color:#3d5a99; font-weight:500;">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-login w-100">
            Masuk
        </button>
    </form>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</x-guest-layout>