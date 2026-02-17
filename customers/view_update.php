<?php
require_once('../db/database.php');
require_once('../views/header.php');

// Get customer ID from URL
$customer_id = filter_input(INPUT_GET, 'customer_id', FILTER_VALIDATE_INT);

// Check if ID is valid
if (!$customer_id) {
    $error = 'Invalid customer.';
    require_once('../views/error.php');
    exit;
}

// Get customer from database
$stmt = $db->prepare('SELECT * FROM customers WHERE customerID = :id');
$stmt->execute([':id' => $customer_id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);
$stmt->closeCursor();

// If customer not found
if (!$customer) {
    $error = 'Customer not found.';
    require_once('../views/error.php');
    exit;
}

// Get country list for dropdown
$countries = $db->query('SELECT countryCode, countryName FROM countries ORDER BY countryName')
                ->fetchAll(PDO::FETCH_ASSOC);

$success = '';
$errors = [];

// If form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form values
    $firstName = trim(filter_input(INPUT_POST,'firstName',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $lastName = trim(filter_input(INPUT_POST,'lastName',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $address = trim(filter_input(INPUT_POST,'address',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $city = trim(filter_input(INPUT_POST,'city',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $state = trim(filter_input(INPUT_POST,'state',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $postalCode = trim(filter_input(INPUT_POST,'postalCode',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $countryCode = trim(filter_input(INPUT_POST,'countryCode',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $phone = trim(filter_input(INPUT_POST,'phone',FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $email = trim(filter_input(INPUT_POST,'email',FILTER_SANITIZE_EMAIL));

    // Check required fields
    if (!$firstName || !$lastName || !$address || !$city || !$state || !$postalCode || !$countryCode || !$phone || !$email) {
        $errors[] = 'All fields are required.';
    }

    // Validate email format
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    // If no errors, update customer
    if (!$errors) {
        $update = 'UPDATE customers SET
                    firstName = :firstName,
                    lastName = :lastName,
                    address = :address,
                    city = :city,
                    state = :state,
                    postalCode = :postalCode,
                    countryCode = :countryCode,
                    phone = :phone,
                    email = :email
                   WHERE customerID = :id';

        $stmt = $db->prepare($update);
        $stmt->execute([
            ':firstName'=>$firstName,
            ':lastName'=>$lastName,
            ':address'=>$address,
            ':city'=>$city,
            ':state'=>$state,
            ':postalCode'=>$postalCode,
            ':countryCode'=>$countryCode,
            ':phone'=>$phone,
            ':email'=>$email,
            ':id'=>$customer_id
        ]);

        // Reload updated customer
        $stmt = $db->prepare('SELECT * FROM customers WHERE customerID = :id');
        $stmt->execute([':id'=>$customer_id]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        $success = 'Customer updated successfully.';
    }
}
?>

<div class="container mt-4">
<h3>View / Update Customer</h3>
<p><strong>ID:</strong> <?= htmlspecialchars($customer_id) ?></p>

<?php if ($success): ?>
<div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if ($errors): ?>
<div class="alert alert-danger">
<?php foreach ($errors as $e): ?>
<div><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>
</div>
<?php endif; ?>

<form method="post">
<div class="row">
<div class="col-md-6 mb-2">
<label>First Name</label>
<input class="form-control" name="firstName" value="<?= htmlspecialchars($customer['firstName']) ?>">
</div>
<div class="col-md-6 mb-2">
<label>Last Name</label>
<input class="form-control" name="lastName" value="<?= htmlspecialchars($customer['lastName']) ?>">
</div>
<div class="col-12 mb-2">
<label>Address</label>
<input class="form-control" name="address" value="<?= htmlspecialchars($customer['address']) ?>">
</div>
<div class="col-md-4 mb-2">
<label>City</label>
<input class="form-control" name="city" value="<?= htmlspecialchars($customer['city']) ?>">
</div>
<div class="col-md-4 mb-2">
<label>State</label>
<input class="form-control" name="state" value="<?= htmlspecialchars($customer['state']) ?>">
</div>
<div class="col-md-4 mb-2">
<label>Postal Code</label>
<input class="form-control" name="postalCode" value="<?= htmlspecialchars($customer['postalCode']) ?>">
</div>
<div class="col-md-4 mb-2">
<label>Country</label>
<select class="form-select" name="countryCode">
<option value="">--Select--</option>
<?php foreach ($countries as $c): ?>
<option value="<?= $c['countryCode'] ?>" <?= ($customer['countryCode']===$c['countryCode'])?'selected':'' ?>>
<?= htmlspecialchars($c['countryName']) ?> (<?= $c['countryCode'] ?>)
</option>
<?php endforeach; ?>
</select>
</div>
<div class="col-md-4 mb-2">
<label>Phone</label>
<input class="form-control" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>">
</div>
<div class="col-md-4 mb-2">
<label>Email</label>
<input class="form-control" name="email" value="<?= htmlspecialchars($customer['email']) ?>">
</div>
</div>
<br>
<button class="btn btn-primary">Update Customer</button>
<a class="btn btn-secondary" href="index.php">Back</a>
</form>
</div>

<?php require_once('../views/footer.php'); ?>
