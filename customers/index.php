<?php
require_once('../db/database.php');
require_once('../views/header.php');

// Get last name from search form
$last_name = trim(filter_input(INPUT_GET, 'last_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$customers = [];

// If user entered a last name, search database
if ($last_name) {

    $sql = "SELECT customerID, firstName, lastName, city, state, countryCode, email
            FROM customers
            WHERE lastName = :lastName
            ORDER BY firstName";

    $stmt = $db->prepare($sql);
    $stmt->bindValue(':lastName', $last_name);
    $stmt->execute();

    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
}
?>

<div class="container mt-4">

<h3>Search Customers</h3>
<p>Enter a last name to find customers.</p>

<!-- Search Form -->
<form method="get" class="row mb-3">
  <div class="col-md-6">
    <input type="text" name="last_name" class="form-control"
           value="<?= htmlspecialchars($last_name ?? '') ?>"
           placeholder="Enter last name" required>
  </div>
  <div class="col-md-6">
    <button class="btn btn-primary">Search</button>
    <a class="btn btn-secondary" href="index.php">Clear</a>
    <a class="btn btn-outline-dark" href="../index.php">Home</a>
  </div>
</form>

<?php if ($last_name): ?>

<h5>Results (<?= count($customers) ?> found)</h5>

<table class="table table-bordered">
  <tr>
    <th>Name</th>
    <th>Location</th>
    <th>Email</th>
    <th>Action</th>
  </tr>

<?php if (count($customers) === 0): ?>

  <tr>
    <td colspan="4">No customers found.</td>
  </tr>

<?php else: ?>

<?php foreach ($customers as $c): ?>
  <tr>
    <td><?= htmlspecialchars($c['firstName'] . ' ' . $c['lastName']) ?></td>
    <td><?= htmlspecialchars($c['city'] . ', ' . $c['state'] . ' ' . $c['countryCode']) ?></td>
    <td><?= htmlspecialchars($c['email']) ?></td>
    <td>
      <a class="btn btn-sm btn-primary"
         href="view_update.php?customer_id=<?= $c['customerID'] ?>">
         Select
      </a>
    </td>
  </tr>
<?php endforeach; ?>

<?php endif; ?>

</table>

<?php endif; ?>

</div>

<?php require_once('../views/footer.php'); ?>
