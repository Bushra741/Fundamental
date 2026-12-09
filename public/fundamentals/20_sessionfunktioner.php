
<?php

$isHttps = (
    isset($_SERVER['HTTPS']) &&
    $_SERVER['HTTPS'] !== 'off'
);

session_name('LEARN_SESSION');


session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax'
]);

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');


session_start();

$status = session_status();

if ($status !== PHP_SESSION_ACTIVE) {
    exit('Sessionen kunde inte startas.');
}

$currentSessionId = session_id();
$currentSessionName = session_name();


$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


if (isset($_POST['logout'])) {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        exit('Ogiltig förfrågan.');
    }

    $cookieParams = session_get_cookie_params();

    session_unset();

    if (ini_get('session.use_cookies')) {

        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 3600,
                'path' => $cookieParams['path'],
                'domain' => $cookieParams['domain'],
                'secure' => $cookieParams['secure'],
                'httponly' => $cookieParams['httponly'],
                'samesite' => $cookieParams['samesite']
            ]
        );
    }

    session_destroy();

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}


$error = '';

if (isset($_POST['submit'])) {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        exit('Otillåten förfrågan.');
    }
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        exit('Ogiltig förfrågan.');
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    
    if ($username === 'Jane' && $password === 'Doe') {

        session_regenerate_id(true);

        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'admin';
        $_SESSION['login_time'] = time();

        session_write_close();

        header('Location: /learn/anotherfolder/loginpage.php');
        exit;

    } else {

        $error = 'Användarnamnet eller lösenordet matchade inte.';
    }
}


$isLoggedIn = isset($_SESSION['username']);

$duration = 0;

if ($isLoggedIn && isset($_SESSION['login_time'])) {
    $duration = time() - $_SESSION['login_time'];
}

$cookieParams = session_get_cookie_params();

session_write_close();

?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Sessions</title>
</head>

<body>

    <h1>PHP Sessions</h1>

    <?php if ($error !== ''): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>


    <?php if ($isLoggedIn): ?>

        <h2>Välkommen!</h2>

        <p>
            Användare:
            <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>
            Roll:
            <?= htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>
            Antal sidbesök:
            <?= (int) $_SESSION['visits'] ?>
        </p>

        <p>
            Inloggad i:
            <?= (int) $duration ?> sekunder
        </p>

        <h3>Logga ut</h3>

        <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit" name="logout" value="1">
                Logga ut
            </button>

        </form>

    <?php else: ?>

        <h2>Logga in</h2>

        <form
            action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>"
            method="POST"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <div>
                <label for="username">Användarnamn</label><br>

                <input
                    type="text"
                    name="username"
                    id="username"
                    required
                >
            </div>

            <br>

            <div>
                <label for="password">Lösenord</label><br>

                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                >
            </div>

            <br>

            <button type="submit" name="submit" value="1">
                Logga in
            </button>

        </form>

    <?php endif; ?>


    <hr>

    <h2>Session Information</h2>

    <p>
        Session status:
        <?= session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive' ?>
    </p>

    <p>
        Session name:
        <?= htmlspecialchars($currentSessionName, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        Cookie lifetime:
        <?= (int) $cookieParams['lifetime'] ?>
    </p>

    <p>
        Secure cookie:
        <?= $cookieParams['secure'] ? 'Yes' : 'No' ?>
    </p>

    <p>
        HttpOnly:
        <?= $cookieParams['httponly'] ? 'Yes' : 'No' ?>
    </p>

</body>
</html>
