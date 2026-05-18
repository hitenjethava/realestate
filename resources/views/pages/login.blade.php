
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In - Luxe Estates</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="auth-page">
  <div class="auth-bg"></div>

  <!-- Back link -->
  <a href="{{route('home')}}" style="position: fixed; top: 28px; left: 32px; z-index: 10; display: flex; align-items: center; gap: 8px; color: rgba(255,255,255,0.6); font-size: 0.88rem; font-family: var(--font-body); transition: color 0.3s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">
    ← Back to Home
  </a>

  <div class="auth-card">
    <!-- Logo -->
    <div class="auth-logo">
      <div class="mark">L</div>
      <h2>LuxeEstates</h2>
      <p style="color: rgba(255,255,255,0.45); font-size: 0.85rem; margin-top: 4px;">Your luxury property platform</p>
    </div>

    <!-- Tabs -->
    <div class="auth-tabs">
      <div class="auth-tab active" data-target="login-form" onclick="switchTab(this)">Sign In</div>
      <div class="auth-tab" data-target="register-form" onclick="switchTab(this)">Create Account</div>
    </div>

    <!-- LOGIN FORM -->
    <div class="auth-form active" id="login-form">
      @if ($errors->has('login'))
        <div style="margin-bottom: 18px; padding: 12px 14px; border-radius: 14px; background: rgba(224, 85, 85, 0.12); color: #ffb8b8; border: 1px solid rgba(224, 85, 85, 0.25);">
          {{ $errors->first('login') }}
        </div>
      @endif

      <form id="login-form-el" method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" id="login-email" name="email" class="form-input" placeholder="you@example.com" autocomplete="email" value="{{ old('email') }}">
          @error('email')<div style="margin-top: 6px; color: #ffb8b8; font-size: 0.82rem;">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label" style="display:flex; justify-content: space-between;">
            Password
            <a href="#" style="color: var(--accent); font-weight: 500;">Forgot password?</a>
          </label>
          <input type="password" id="login-pw" name="password" class="form-input" placeholder="••••••••" autocomplete="current-password">
          @error('password')<div style="margin-top: 6px; color: #ffb8b8; font-size: 0.82rem;">{{ $message }}</div>@enderror
        </div>
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 24px;">
          <input type="checkbox" id="remember" name="remember" value="1" style="accent-color: var(--accent); width:16px; height:16px;" {{ old('remember') ? 'checked' : '' }}>
          <label for="remember" style="color: rgba(255,255,255,0.55); font-size: 0.85rem; cursor: pointer;">Remember me for 30 days</label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:16px; font-size:1rem;">
          Sign In
        </button>
      </form>

      <div class="auth-divider">or continue with</div>

      <div class="social-auth">
        <button class="social-btn" onclick="showToast('Google auth coming soon!', 'info')">
          🌐 Google
        </button>
        <button class="social-btn" onclick="showToast('Apple auth coming soon!', 'info')">
          🍎 Apple
        </button>
      </div>
    </div>

    <!-- REGISTER FORM -->
    <div class="auth-form" id="register-form">
      <form id="register-form-el" method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input type="text" id="reg-name" name="name" class="form-input" placeholder="John Doe" autocomplete="name" value="{{ old('name') }}">
          @error('name')<div style="margin-top: 6px; color: #ffb8b8; font-size: 0.82rem;">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" id="reg-email" name="email" class="form-input" placeholder="you@example.com" autocomplete="email" value="{{ old('email') }}">
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" id="reg-password" name="password" class="form-input" placeholder="Min. 8 characters" autocomplete="new-password">
          <div class="password-strength">
            <div class="strength-bar" id="strength-bar"></div>
          </div>
          <p style="font-size: 0.75rem; color: rgba(255,255,255,0.35); margin-top: 4px;">Use uppercase, numbers & symbols for a stronger password</p>
          @error('password')<div style="margin-top: 6px; color: #ffb8b8; font-size: 0.82rem;">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Confirm Password</label>
          <input type="password" id="reg-confirm" name="password_confirmation" class="form-input" placeholder="Re-enter password" autocomplete="new-password">
        </div>
        <div style="display: flex; align-items: flex-start; gap: 8px; margin-bottom: 24px;">
          <input type="checkbox" id="terms" required style="accent-color: var(--accent); width:16px; height:16px; margin-top: 2px;">
          <label for="terms" style="color: rgba(255,255,255,0.55); font-size: 0.82rem; line-height: 1.5; cursor: pointer;">
            I agree to the <a href="#" style="color: var(--accent);">Terms of Service</a> and <a href="#" style="color: var(--accent);">Privacy Policy</a>
          </label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:16px; font-size:1rem;">
          Create Account
        </button>
      </form>

      <div class="auth-divider">or sign up with</div>
      <div class="social-auth">
        <button class="social-btn" onclick="showToast('Google auth coming soon!', 'info')">🌐 Google</button>
        <button class="social-btn" onclick="showToast('Apple auth coming soon!', 'info')">🍎 Apple</button>
      </div>
    </div>

    <div class="auth-footer">
      <span id="auth-footer-text">Don't have an account? <a href="#" onclick="document.querySelector('[data-target=register-form]').click()">Create one →</a></span>
    </div>
  </div>
</div>

<div class="toast-container"></div>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/storage.js') }}"></script>
<script>
function switchTab(tab) {
  document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
  tab.classList.add('active');
  document.getElementById(tab.dataset.target)?.classList.add('active');

  const footer = document.getElementById('auth-footer-text');
  if (tab.dataset.target === 'login-form') {
    footer.innerHTML = "Don't have an account? <a href='#' onclick=\"document.querySelector('[data-target=register-form]').click()\">Create one →</a>";
  } else {
    footer.innerHTML = "Already have an account? <a href='#' onclick=\"document.querySelector('[data-target=login-form]').click()\">Sign in →</a>";
  }
}

@if ($errors->has('name') || ($errors->has('email') && ! $errors->has('login')) || ($errors->has('password') && old('name')))
document.addEventListener('DOMContentLoaded', () => {
  const registerTab = document.querySelector('[data-target="register-form"]');
  if (registerTab) switchTab(registerTab);
});
@endif
</script>
</body>
</html>
