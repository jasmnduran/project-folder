<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Dashboard</title>
    <link rel="stylesheet" href="/project-folder/assets/css/styles.css">
</head>
<body>

    <div class="auth-page">
        <div class="card card--dashboard animate-in">
            <h1 class="section-title mb-2">Welcome!</h1>
            <p class="section-subtitle mb-6">
                Hello, <strong><?php echo htmlspecialchars($data['fullname']); ?></strong>. You are securely logged in.
            </p>

            <div class="flex justify-center">
                <a href="/project-folder/public/auth/logout"
                   class="btn btn--danger btn--full">
                    Logout
                </a>
            </div>
        </div>
    </div>

</body>
</html>