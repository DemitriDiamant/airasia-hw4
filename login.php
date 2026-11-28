
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AirAsia Rewards - Login</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>

<main>
    <div class="container">
        <h1>AirAsia Rewards</h1>
        <h2>Login</h2>

        <?php if (isset($_GET['error'])): ?>
            <p style="color: red;">
                Invalid username or password.
            </p>
        <?php endif; ?>

        <form action="authenticate.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username"
                   name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password"
                   name="password" required>

            <button type="submit">Login</button>
        </form>
    </div>
</main>

</body>
</html>
