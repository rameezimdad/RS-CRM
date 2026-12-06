{{--
    Developed by Mohammad Rameez Imdad (Rameez Scripts)
    WhatsApp: https://wa.me/923435347417 (For Custom Projects)
    YouTube: https://www.youtube.com/@rameezimdad (Subscribe for more!)

    one white card: colour panel left (headline + art), login form right
--}}
<x-admin::layouts.anonymous>
    <!-- Page Title -->
    <x-slot:title>
        @lang('admin::app.users.login.title')
    </x-slot>

    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
        <link rel="stylesheet" href="{{ asset('rs/rs-auth.css') }}?v={{ filemtime(public_path('rs/rs-auth.css')) }}">
    @endpush

    <div class="rs-auth">
        <div class="rs-auth-card">
            <!-- colour panel -->
            <aside class="rs-auth-panel">
                <h1>Close more deals with one simple <span class="rs-auth-swoosh">CRM.</span></h1>
                <p>Leads, quotes, mail and follow-ups in one easy dashboard.</p>

                <!-- art: a small pipeline board -->
                <div class="rs-auth-art" aria-hidden="true">
                    <div class="rs-art-board">
                        <div class="rs-art-head">
                            <span class="rs-art-dot"></span>
                            <strong>Sales pipeline</strong>
                            <i class="fa-solid fa-ellipsis"></i>
                        </div>
                        <div class="rs-art-cols">
                            <div class="rs-art-col">
                                <small>New</small>
                                <span class="rs-art-lead"><b>AK</b><i></i></span>
                                <span class="rs-art-lead"><b>SR</b><i></i></span>
                                <span class="rs-art-lead"><b>MN</b><i></i></span>
                            </div>
                            <div class="rs-art-col">
                                <small>Quote sent</small>
                                <span class="rs-art-lead"><b>HZ</b><i></i></span>
                                <span class="rs-art-lead"><b>FA</b><i></i></span>
                            </div>
                            <div class="rs-art-col rs-art-won">
                                <small>Won</small>
                                <span class="rs-art-lead"><b><i class="fa-solid fa-check"></i></b><i></i></span>
                            </div>
                        </div>
                    </div>

                    <div class="rs-art-chip rs-art-chip-a"><i class="fa-solid fa-arrow-trend-up"></i> Deal won</div>
                    <div class="rs-art-chip rs-art-chip-b"><i class="fa-solid fa-calendar-check"></i> Follow-up today</div>
                </div>
            </aside>

            <!-- form side -->
            <div class="rs-auth-side">
                {!! view_render_event('admin.sessions.login.form_controls.before') !!}

                <form method="POST" action="{{ route('admin.session.store') }}" class="rs-auth-form">
                    @csrf

                    <div class="rs-auth-brand">
                        <span class="rs-auth-logo"><img src="{{ asset('rs/rs-mark-white.svg') }}" alt="" width="26" height="23"></span>
                        <strong>{{ config('app.name') }}</strong>
                    </div>

                    <h2>Welcome Back</h2>
                    <p class="rs-auth-sub">Please login to your account</p>

                    @if ($errors->any())
                        <p class="rs-auth-err" role="alert"><i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}</p>
                    @endif

                    <label class="rs-auth-sr" for="email">Email address</label>
                    <div class="rs-auth-field">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email address" autocomplete="username" required autofocus>
                    </div>

                    <label class="rs-auth-sr" for="password">Password</label>
                    <div class="rs-auth-field">
                        <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password" required>
                        <button type="button" class="rs-auth-eye" aria-label="Show password" onclick="rsAuthEye(this)"><i class="fa-regular fa-eye-slash"></i></button>
                    </div>

                    <div class="rs-auth-row">
                        <label class="rs-auth-check"><input type="checkbox" name="remember" value="1"> Remember me</label>
                        <a href="{{ route('admin.forgot_password.create') }}">Forgot password?</a>
                    </div>

                    <button type="submit" class="rs-auth-btn" onclick="rsAuthBusy(this)">Login</button>
                </form>

                {!! view_render_event('admin.sessions.login.form_controls.after') !!}

                <p class="rs-auth-foot">Don't have an account? <span>Ask your admin</span></p>
            </div>
        </div>

        <!-- contact -->
        <div class="rs-auth-contact">
            <strong><i class="fa-solid fa-handshake"></i> Let's Work Together</strong>
            <a href="https://wa.me/923435347417" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp: https://wa.me/923435347417</a>
            <a href="mailto:Contact@rameezscripts.com"><i class="fa-solid fa-envelope"></i> Email: Contact@rameezscripts.com</a>
        </div>
    </div>

    @push('scripts')
        <script>
            // show / hide pwd
            function rsAuthEye(btn) {
                const f = document.getElementById('password'), show = f.type === 'password';
                f.type = show ? 'text' : 'password';
                btn.querySelector('i').className = 'fa-regular ' + (show ? 'fa-eye' : 'fa-eye-slash');
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            }

            // busy state, no double submit
            function rsAuthBusy(btn) {
                if (!btn.form.checkValidity()) return;
                setTimeout(() => { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Logging in…'; }, 0);
            }
        </script>
    @endpush
</x-admin::layouts.anonymous>
