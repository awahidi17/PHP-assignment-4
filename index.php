<?php
// Main Home Page
require_once __DIR__ . '/views/header.php';
?>

<!-- Page Title -->
<div class="text-center mb-5">
  <div class="badge rounded-pill text-bg-light border shadow-sm px-3 py-2 mb-3">
    <i class="bi bi-shield-check me-2"></i>Admin and Support Portal
  </div>
  <h1 class="display-5 fw-bold mb-2">SportsPro Technical Support</h1>
  <p class="text-secondary mb-0">Product management and technical support</p>
</div>

<div class="row g-4">

  <!-- Administrator Section -->
  <div class="col-12">
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
      <div class="card-body p-4">
        <!-- Section Heading -->
        <div class="d-flex align-items-start gap-3">
          <div class="icon-bubble bg-primary-subtle text-primary">
            <i class="bi bi-gear"></i>
          </div>
          <div>
            <h2 class="h4 mb-1">Administrators</h2>
            <div class="text-secondary">Manage products, customers, and incidents</div>
          </div>
        </div>
      </div>

      <!-- Admin Links -->
      <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= htmlspecialchars($base_url) ?>/views/admin/manage_products.php">
          <span><i class="bi bi-box-seam me-2"></i>Manage Products</span><i class="bi bi-chevron-right"></i>
        </a>
        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= htmlspecialchars($base_url) ?>/views/admin/manage_technicians.php">
          <span><i class="bi bi-people me-2"></i>Manage Technicians</span><i class="bi bi-chevron-right"></i>
        </a>
        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= htmlspecialchars($base_url) ?>/views/admin/manage_customers.php">
          <span><i class="bi bi-person-vcard me-2"></i>Manage Customers</span><i class="bi bi-chevron-right"></i>
        </a>
        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= htmlspecialchars($base_url) ?>/incidents/get_customer.php">
          <span><i class="bi bi-plus-circle me-2"></i>Create Incident</span><i class="bi bi-chevron-right"></i>
        </a>
        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= htmlspecialchars($base_url) ?>/incidents/assign_incident.php">
          <span><i class="bi bi-person-check me-2"></i>Assign Incident</span><i class="bi bi-chevron-right"></i>
        </a>
        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= htmlspecialchars($base_url) ?>/incidents/display_incidents.php">
          <span><i class="bi bi-list-check me-2"></i>Display Incidents</span><i class="bi bi-chevron-right"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- Technician Section -->
  <div class="col-12 col-lg-6">
    <div class="card shadow-sm border-0 rounded-4 h-100">
      <div class="card-body p-4">
        <div class="d-flex align-items-start gap-3">
          <div class="icon-bubble bg-warning-subtle text-warning">
            <i class="bi bi-tools"></i>
          </div>
          <div>
            <h2 class="h4 mb-1">Technicians</h2>
            <div class="text-secondary">Work on assigned incidents</div>
          </div>
        </div>
      </div>

      <!-- Technician Links -->
      <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= htmlspecialchars($base_url) ?>/incidents/update_incident.php">
          <span><i class="bi bi-wrench-adjustable me-2"></i>Update Incident</span><i class="bi bi-chevron-right"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- Customer Section -->
  <div class="col-12 col-lg-6">
    <div class="card shadow-sm border-0 rounded-4 h-100">
      <div class="card-body p-4">
        <div class="d-flex align-items-start gap-3">
          <div class="icon-bubble bg-success-subtle text-success">
            <i class="bi bi-person"></i>
          </div>
          <div>
            <h2 class="h4 mb-1">Customers</h2>
            <div class="text-secondary">Register products for support</div>
          </div>
        </div>
      </div>

      <!-- Customer Links -->
      <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= htmlspecialchars($base_url) ?>/registrations/login.php">
          <span><i class="bi bi-clipboard-check me-2"></i>Register Product</span><i class="bi bi-chevron-right"></i>
        </a>
      </div>
    </div>
  </div>

</div>

<?php require_once __DIR__ . '/views/footer.php'; ?>
