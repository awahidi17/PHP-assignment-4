<?php
// Project 6-4 (Assignment 4) - Customer Login for Register Product

session_start();

require_once(__DIR__ . '/../db/database.php');
require_once(__DIR__ . '/../views/header.php');

$email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($email === '') {
        $error = 'Please enter an email address.';
    } else {
        $q = 'SELECT customerID, firstName, lastName, email FROM customers WHERE email = :email';
        $s = $db->prepare($q);
        $s->bindValue(':email', $email);
        $s->execute();
        $customer = $s->fetch(PDO::FETCH_ASSOC);
        $s->closeCursor();

        if (!$customer) {
            $error = 'No customer found for that email address.';
        } else {
            $_SESSION['customer_id'] = (int)$customer['customerID'];
            header('Location: register_product.php');
            exit;
        }
    }
}
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h1 class="h3 mb-1">Customer Login</h1>
    <p class="text-muted mb-0">You must login before you can register a product.</p>
  </div>
  <a class="btn btn-outline-secondary" href="<?= $base_url ?>/index.php">Home</a>
</div>

<?php if ($error): ?>
  <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow-sm" style="max-width: 640px;">
  <div class="card-body">
    <form method="post" action="">
      <label class="form-label">Email</label>
      <div class="d-flex gap-2">
        <input class="form-control" type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        <button class="btn btn-primary" type="submit">Login</button>
      </div>
    </form>
  </div>
</div>

<?php require_once(__DIR__ . '/../views/footer.php'); ?>
