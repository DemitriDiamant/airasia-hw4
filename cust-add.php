<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();

require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Add Customer - AirAsia Rewards';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $userName = trim($_POST['userName'] ?? '');
    $password = $_POST['password'] ?? '';
    $accountType = $_POST['accountType'] ?? '';

    if ($firstName === '' || strlen($firstName) > 100) {
        $errors[] = 'Enter a valid first name.';
    }

    if ($lastName === '' || strlen($lastName) > 100) {
        $errors[] = 'Enter a valid last name.';
    }

    if ($userName === '' || strlen($userName) > 100) {
        $errors[] = 'Enter a valid username.';
    }

    if (strlen($password) < 8 || strlen($password) > 72) {
        $errors[] = 'Password must be 8 to 72 bytes.';
    }

    if (!in_array($accountType, ['Standard', 'Premium'], true)) {
        $errors[] = 'Select a valid account type.';
    }

    $stmt = $pdo->prepare(
        'SELECT userId FROM USER WHERE userName = ?'
    );
    $stmt->execute([$userName]);

    if ($stmt->fetch()) {
        $errors[] = 'Username already exists.';
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO USER
                (userName, password, firstName, lastName, role)
                VALUES (?, ?, ?, ?, ?)'
            );

            $stmt->execute([
                $userName,
                $hash,
                $firstName,
                $lastName,
                'Customer'
            ]);

            $userId = $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                'INSERT INTO ACCOUNT
                (userId, accountType, points)
                VALUES (?, ?, ?)'
            );

            $stmt->execute([
                $userId,
                $accountType,
                0
            ]);

            $pdo->commit();

            $success = 'Customer successfully created.';

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] = 'Unable to create customer.';
        }
    }
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>

<main>
    <h2>Add Customer</h2>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <?php if ($success !== ''): ?>
        <p style="color: green;">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="cust-add.php">

        <label>First Name</label>
        <input type="text" name="firstName" required>

        <label>Last Name</label>
        <input type="text" name="lastName" required>

        <label>Username</label>
        <input type="text" name="userName" required>

        <label>Password</label>
        <input type="password" name="password"
               minlength="8" required>

        <label>Account Type</label>
        <select name="accountType" required>
            <option value="Standard">Standard</option>
            <option value="Premium">Premium</option>
        </select>

        <button type="submit" class="btn">
            Add Customer
        </button>

    </form>

    <p>
        <a href="card-list.php">Back to Gift Card List</a>
    </p>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>