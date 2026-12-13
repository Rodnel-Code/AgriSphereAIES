    <header class="bg-moss-olive text-on-moss-olive border-b border-light-outline-variant">
      <div class="login-bar">
        <div class="login-brand">
          <span class="login-mark bg-sprout-tint text-on-sprout-tint rounded" aria-hidden="true">
            <span class="material-symbols-outlined">eco</span>
          </span>
          <span class="font-headline tracking-tight">AgriSphere Integrated Enterprise System</span>
        </div>
        <nav class="login-links" aria-label="Account assistance">
          <a href="<?= $page === '02' ? '#fullName' : 'register.php' ?>">Request an account</a>
          <a href="<?= $page === '01a' ? '#helpIdentifier' : 'forgot-password.php' ?>" title="Get help signing in or resetting your password">
            <span class="material-symbols-outlined" aria-hidden="true">help</span>
            Help
          </a>
        </nav>
      </div>
    </header>
