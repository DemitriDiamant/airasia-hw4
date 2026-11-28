<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

requireCustomer();

$stmt = $pdo->prepare(
    "SELECT u.firstName, u.lastName, u.userName,
            a.accountType, a.points
     FROM USER u
     JOIN ACCOUNT a ON u.userId = a.userId
     WHERE u.userId = ?"
);

$stmt->execute([$_SESSION['userId']]);
$customer = $stmt->fetch();

if (!$customer) {
    exit('Customer account not found.');
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>

<main>
    <div class="container">
        <h2>Customer Profile</h2>

        <p><strong>First Name:</strong>
            <?= htmlspecialchars($customer['firstName']) ?>
        </p>

        <p><strong>Last Name:</strong>
            <?= htmlspecialchars($customer['lastName']) ?>
        </p>

        <p><strong>Username:</strong>
            <?= htmlspecialchars($customer['userName']) ?>
        </p>

        <p><strong>Account Type:</strong>
            <?= htmlspecialchars($customer['accountType']) ?>
        </p>

        <p><strong>Available Points:</strong>
            <?= number_format($customer['points']) ?>
        </p>

        <a href="card-list.php">Back to Gift Card List</a>
    </div>
</main>

<?php
require __DIR__ . '/includes/footer.php';
?>