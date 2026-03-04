<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="/project-folder/assets/css/styles.css">
</head>
<body>

    <div class="auth-page">
        <div class="auth-page__brand">
            <img src="/project-folder/public/logo.png" alt="HalalKeeps" class="auth-page__brand-logo">
            <span class="auth-page__brand-name">HalalKeeps</span>
        </div>

        <div class="card card--auth animate-in">
            <h2 class="section-title mb-2">Create an Account</h2>
            <p class="mb-4 text-muted">
                Join HalalKeeps and keep your logins secure.
            </p>

            <?php if(isset($data['error'])): ?>
                <div class="alert alert--error mb-4">
                    <?php echo htmlspecialchars($data['error']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/project-folder/public/auth/register" class="form mt-4">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input
                        id="fullname"
                        type="text"
                        name="fullname"
                        placeholder="Your full name"
                        required
                    >
                </div>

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
                        placeholder="Create a strong password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn--primary btn--full mt-4">
                    Register
                </button>
            </form>

            <p class="mt-6 text-sm text-muted">
                Already have an account?
                <a href="/project-folder/public/auth/login" class="text-primary font-semibold">
                    Login
                </a>
            </p>
        </div>
    </div>

</body>
</html>