<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/project-folder/assets/css/styles.css">
</head>
<body>

    <div class="auth-page">
        <div class="auth-page__brand">
            <img src="/project-folder/public/logo.png" alt="HalalKeeps" class="auth-page__brand-logo">
            <span class="auth-page__brand-name">HalalKeeps</span>
        </div>

        <div class="card card--auth animate-in">
            <h2 class="section-title mb-2">Login</h2>

            <?php if(isset($data['message'])): ?>
                <div class="alert alert--success mb-4">
                    <?php echo htmlspecialchars($data['message']); ?>
                </div>
            <?php endif; ?>

            <?php if(isset($data['error'])): ?>
                <div class="alert alert--error mb-4">
                    <?php echo htmlspecialchars($data['error']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/project-folder/public/auth/login" class="form mt-4">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                    >
                </div>

            <button type="submit" class="btn btn--primary btn--full mt-4">
                Login
            </button>
        </form>

        <div class="divider mt-6 mb-4">
            <span>or continue with</span>
        </div>

        <?php if(isset($data['googleLoginUrl'])): ?>
            <a href="<?php echo htmlspecialchars($data['googleLoginUrl']); ?>" class="btn btn--google btn--full">
                Sign in with Google
            </a>
        <?php endif; ?>

        <p class="mt-6 text-sm text-muted">
            Don't have an account?
            <a href="/project-folder/public/auth/register" class="text-primary font-semibold">
                Register
            </a>
        </p>
        </div>
    </div>

</body>
</html>