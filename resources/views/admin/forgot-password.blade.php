<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Forgot password | Driftwood Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="root.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>
<div class="auth">
  <aside class="auth-visual">
    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=75" data-fb="../images/hero.jpg" alt="" onerror="this.onerror=null;this.src=this.dataset.fb;">
    <a href="../index.html" class="brandx text-white"><i class="bi bi-water"></i><span><b>driftwood homes</b><small>Admin panel</small></span></a>
    <div class="auth-quote">
      <h2>Good homes.<br><em>Calm workdays.</em></h2>
      <p>Manage listings, inquiries and your team's tasks from one quiet place.</p>
    </div>
  </aside>
  <main class="auth-panel">
    <div class="auth-card">

      <div id="fpIntro">
        <a href="login.html" class="small-x fw-600 d-inline-block mb-4" style="color:var(--c-sea)"><i class="bi bi-arrow-left"></i> Back to sign in</a><br>
        <span class="eyebrow">Reset password</span>
        <h1>Forgot your <em>password?</em></h1>
        <p class="muted mb-4">No worries. Enter the email you use for the admin panel and we will send a reset link.</p>
      </div>
      <form id="forgotForm" novalidate>
        <div class="fld">
          <label for="femail">Email address <span class="req">*</span></label>
          <div class="in-wrap"><i class="bi bi-envelope"></i><input class="in" type="email" id="femail" placeholder="you@example.com" required data-error="Please enter your email address."></div>
        </div>
        <button type="submit" class="btnx btnx-block py-3">Send reset link <i class="bi bi-send"></i></button>
      </form>
      <div class="auth-success" id="fpDone">
        <div class="big-ico"><i class="bi bi-envelope-check"></i></div>
        <h1 style="font-size:1.8rem">Check your <em>inbox</em></h1>
        <p class="muted">If an account exists for <b id="sentTo"></b>, a reset link is on its way. It may take a minute.</p>
        <p class="small-x muted">Demo only: no email is actually sent.</p>
        <a href="login.html" class="btnx btnx-block py-3 mt-3">Back to sign in</a>
        <button type="button" class="btnx btnx-ghost btnx-block mt-2" id="fpAgain">Use a different email</button>
      </div>

    </div>
  </main>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js/ui.js"></script>
<script src="js/app.js"></script>
<script src="js/auth.js"></script>
</body>
</html>
