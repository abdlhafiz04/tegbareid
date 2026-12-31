<?php
session_start();
require 'config.php';

$error = '';
$username = '';
$choice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $choice = $_POST['choice'] ?? '';

    if (strlen($username) < 3 || strlen($password) < 6) {
        $error = 'Username must be at least 3 characters and password at least 6 characters.';
    } elseif (!in_array($choice, ['abdlhafiz', 'aimiro'], true)) {
        $error = 'Please choose either Abdlhafiz or Aimiro portfolio.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'Username is already taken.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $insert->execute([$username, $hashedPassword]);

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $pdo->lastInsertId();
            $_SESSION['username'] = $username;
            $_SESSION['choice'] = $choice;

            if ($choice === 'aimiro') {
                $_SESSION['choice'] = 'aimiro';
            } else {
                $_SESSION['choice'] = 'abdlhafiz';
            }
            header('Location: customer_request.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Portfolio — Abdlhafiz or Aimiro</title>
    <link rel="stylesheet" href="ph.css">
</head>
<body>

<main class="customer-page">
    <header class="customer-header">
        <p class="eyebrow">Welcome &bull; Customer Portal</p>
        <h1>Choose Your <span class="name-glow">Wish</span></h1>
        <p class="lead">
            Pick between <strong>Abdlhafiz</strong> and <strong>Aimiro</strong> portfolio,
            or register below to jump straight to your chosen page.
        </p>
    </header>

    <!-- Two Big Portfolio Choice Cards -->
    <section class="portfolio-grid" aria-label="Choose a portfolio">
        <article class="portfolio-card">
            <div class="badge">Portfolio 1</div>
            <h2>Abdlhafiz</h2>
            <p class="role">Coding &bull; Video Editing &bull; Graphic Design</p>
            <p class="desc">
                Clean websites, engaging video edits, and creative graphic designs built to make your ideas stand out.
            </p>
            <a href="index.html" class="btn-outline-warm">View Abdlhafiz Portfolio &rarr;</a>
        </article>

        <article class="portfolio-card">
            <div class="badge">Portfolio 2</div>
            <h2>Aimiro</h2>
            <p class="role">Business &bull; Tech &bull; Learning &amp; Science</p>
            <p class="desc">
                Explore Aimiro's hobbies: business, computer skills, programming, discovering knowledge, English, and science books.
            </p>
            <a href="aimiro.html" class="btn-outline-warm">View Aimiro Portfolio &rarr;</a>
        </article>
    </section>

    <!-- Customer Registration + Choice Form -->
    <form class="login-card" method="POST" action="login.php">
        <div class="card-header">
            <h2>Register &amp; Open Your Choice</h2>
            <p>Create your account and pick which portfolio to visit</p>
        </div>

        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required minlength="3"
                           placeholder="At least 3 characters"
                           value="<?= htmlspecialchars($username) ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required minlength="6"
                           placeholder="At least 6 characters">
                </div>
            </div>

            <div class="form-group">
                <label>Your Portfolio Wish</label>
                <div class="choice-group">
                    <label class="choice-option">
                        <input type="radio" name="choice" value="abdlhafiz" required
                               <?= $choice === 'abdlhafiz' ? 'checked' : '' ?>>
                        <span class="choice-content">
                            <strong>Abdlhafiz</strong>
                            <small>Coding, Video Editing &amp; Design</small>
                        </span>
                    </label>

                    <label class="choice-option">
                        <input type="radio" name="choice" value="aimiro" required
                               <?= $choice === 'aimiro' ? 'checked' : '' ?>>
                        <span class="choice-content">
                            <strong>Aimiro</strong>
                            <small>Hobbies &amp; Interests</small>
                        </span>
                    </label>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn-login">Register &amp; Continue</button>
        </div>
    </form>
</main>

</body>
</html>
