<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Login | {{ $siteSettings['site_name'] ?? 'School' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root{--brand:#15396b;--brand-2:#1d4e96;--brand-ink:#0d2748;--accent:#f0a81c;}
        body{min-height:100vh;background:linear-gradient(135deg,var(--brand-ink) 0%,var(--brand) 50%,var(--brand-2) 100%);display:flex;align-items:center;justify-content:center;font-family:'Plus Jakarta Sans',system-ui,sans-serif;padding:1.25rem}
        body::before{content:'';position:fixed;inset:0;background-image:url("data:image/svg+xml,%3Csvg width='48' height='48' viewBox='0 0 48 48' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.045'%3E%3Ccircle cx='24' cy='24' r='3'/%3E%3C/g%3E%3C/svg%3E");}
        .login-card{position:relative;width:100%;max-width:420px;background:#fff;border-radius:22px;box-shadow:0 30px 70px rgba(0,0,0,.3);overflow:hidden}
        .login-header{background:linear-gradient(135deg,var(--brand),var(--brand-ink));padding:2.25rem 2rem 1.75rem;text-align:center;color:#fff}
        .login-logo{width:64px;height:64px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:1.9rem;font-weight:800;font-family:'Playfair Display',serif;margin:0 auto .85rem}
        .login-header h4{font-family:'Playfair Display',serif;font-weight:800;margin:0}
        .login-body{padding:2rem}
        .form-label{font-weight:600;font-size:.85rem;color:#33425c}
        .form-control{border-radius:11px;border-color:#e2e8f0;padding:.7rem 1rem;font-size:.9rem}
        .form-control:focus{border-color:var(--brand-2);box-shadow:0 0 0 3px rgba(29,78,150,.14)}
        .btn-login{background:var(--brand);border:none;border-radius:11px;padding:.8rem;font-weight:700;width:100%;color:#fff;transition:background .2s}
        .btn-login:hover{background:var(--brand-ink);color:#fff}
        .input-icon{position:relative}
        .input-icon>.bi{position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:#94a3b8}
        .input-icon input{padding-left:2.5rem}
        .toggle-password{position:absolute;right:.9rem;top:50%;transform:translateY(-50%);color:#94a3b8;cursor:pointer;background:none;border:none}
        a{color:var(--brand-2);text-decoration:none}
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        <div class="login-logo">
            @if(!empty($siteSettings['logo']))
                <img src="{{ $siteSettings['logo'] }}" alt="Logo" style="height:42px">
            @else
                {{ strtoupper(substr($siteSettings['site_name'] ?? 'S', 0, 1)) }}
            @endif
        </div>
        <h4 class="mb-1">{{ $siteSettings['site_name'] ?? 'School' }}</h4>
        <p class="mb-0 opacity-75 small">Sign in to continue</p>
    </div>

    <div class="login-body">
        @if($errors->any())
        <div class="alert alert-danger py-2 small">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-icon">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com"
                        value="{{ old('email') }}" required autocomplete="email" autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-icon">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" id="passwordInput" class="form-control"
                        placeholder="Enter password" required autocomplete="current-password">
                    <button class="toggle-password" type="button" onclick="togglePwd()"><i class="bi bi-eye" id="eyeIcon"></i></button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Remember me</label>
                </div>
                <a href="{{ route('password.forgot') }}" class="small">Forgot password?</a>
            </div>

            <button type="submit" class="btn-login"><i class="bi bi-box-arrow-in-right me-2"></i>Sign In</button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to website</a>
        </div>
    </div>
</div>

<script>
function togglePwd(){
    const i=document.getElementById('passwordInput'),e=document.getElementById('eyeIcon');
    if(i.type==='password'){i.type='text';e.className='bi bi-eye-slash';}else{i.type='password';e.className='bi bi-eye';}
}
</script>
</body>
</html>
