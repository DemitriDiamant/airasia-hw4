<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

requireCustomer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Invalid request.');
}

$token = $_POST['csrf_token'] ?? '';

if (!is_string($token) ||
    empty($_SESSION['redeem_token']) ||
    !hash_equals($_SESSION['redeem_token'], $token)) {
    http_response_code(403);
    exit('Invalid security token.');
}

$cardId = filter_input(
    INPUT_POST,
    'cardId',
    FILTER_VALIDATE_INT
);

$userId = $_SESSION['userId'];

if (!$cardId || $cardId < 1) {
    exit('Invalid gift card.');
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'SELECT cardId, cardName, points
         FROM GIFTCARD WHERE cardId = ?'
    );
    $stmt->execute([$cardId]);
    $card = $stmt->fetch();

    if (!$card) {
        $pdo->rollBack();
        exit('Gift card not found.');
    }

    $stmt = $pdo->prepare(
        'SELECT accountId, points
         FROM ACCOUNT WHERE userId = ?'
    );
    $stmt->execute([$userId]);
    $account = $stmt->fetch();

    if (!$account) {
        $pdo->rollBack();
        exit('Customer account not found.');
    }

    $pointsRequired = (int)$card['points'];

    if ($pointsRequired <= 0) {
        $pdo->rollBack();
        exit('Invalid reward points.');
    }

    $stmt = $pdo->prepare(
        'UPDATE ACCOUNT
         SET points = points - ?
         WHERE accountId = ? AND points >= ?'
    );

    $stmt->execute([
        $pointsRequired,
        $account['accountId'],
        $pointsRequired
    ]);

    if ($stmt->rowCount() !== 1) {
        $pdo->rollBack();
        exit('Insufficient reward points.');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO REDEMPTION
         (date, accountId, cardId, pointsRedeemed)
         VALUES (?, ?, ?, ?)'
    );

    $stmt->execute([
        date('Y-m-d H:i:s'),
        $account['accountId'],
        $cardId,
        $pointsRequired
    ]);

    $pdo->commit();

    unset($_SESSION['redeem_token']);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());
    exit('Redemption failed.');
}

$pageTitle = 'Redemption Successful';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>

<main>
    <div class="container">
        <h2>Redemption Successful</h2>

        <p>Your gift card was successfully redeemed.</p>

        <p>
            <strong>Gift Card:</strong>
            <?= htmlspecialchars($card['cardName']) ?>
        </p>

        <p>
            <strong>Points Redeemed:</strong>
            <?= number_format($pointsRequired) ?>
        </p>

        <p>
            <a href="customer-profile.php">
                View Customer Profile
            </a>
        </p>

        <p>
            <a href="card-list.php">
                Back to Gift Card List
            </a>
        </p>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>