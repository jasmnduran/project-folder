<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <link rel="stylesheet" href="/project-folder/assets/css/styles.css">
</head>
<body>

    <div class="auth-page">
        <div class="auth-page__brand">
            <img src="/project-folder/public/logo.png" alt="HalalKeeps" class="auth-page__brand-logo">
            <span class="auth-page__brand-name">HalalKeeps</span>
        </div>

        <div class="card card--auth animate-in">
            <h2 class="section-title mb-2">Email Verification</h2>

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

            <a href="/project-folder/public/index.php?url=auth/login"
               class="btn btn--primary btn--full mt-4">
                Go to Login
            </a>
        </div>
    </div>


</body>
</html>