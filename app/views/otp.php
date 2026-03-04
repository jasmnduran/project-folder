<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <link rel="stylesheet" href="/project-folder/assets/css/styles.css">
</head>
<body>

    <div class="auth-page">
        <div class="auth-page__brand">
            <img src="/project-folder/public/logo.png" alt="HalalKeeps" class="auth-page__brand-logo">
            <span class="auth-page__brand-name">HalalKeeps</span>
        </div>

        <div class="card card--auth animate-in">
            <h2 class="section-title mb-2">Two-Factor Authentication</h2>
            <p class="mb-4">
                We've sent a 6-digit OTP to your email.<br>
                It expires in 5 minutes.
            </p>

            <?php if(isset($data['error'])): ?>
                <div class="alert alert--error mb-4">
                    <?php echo htmlspecialchars($data['error']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/project-folder/public/auth/otp" class="form mt-4">
                <div class="form-group">
                    <label for="otp">One-Time Passcode</label>
                    <input
                        id="otp"
                        type="text"
                        name="otp"
                        class="input--otp"
                        placeholder="123456"
                        required
                        maxlength="6"
                        pattern="\d{6}"
                        title="Please enter a 6-digit number"
                    >
                </div>

                <button type="submit" class="btn btn--primary btn--full mt-4">
                    Verify OTP
                </button>
            </form>

            <p class="mt-6 text-sm text-muted">
                <a href="/project-folder/public/auth/login" class="btn btn--ghost btn--full mt-2">
                    Cancel and return to login
                </a>
            </p>
        </div>
    </div>

</body>
</html>