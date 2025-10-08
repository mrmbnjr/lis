<?php
$pageTitle = 'Dashboard';
define('ROOT_PATH', dirname(dirname(__DIR__)));
require_once ROOT_PATH . '/includes/header.php';

// Ensure Database class is available
require_once ROOT_PATH . '/classes/Database.php';

$db = new Database();

// Fallback helpers if not provided in includes/functions.php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount) {
        $symbol = defined('CURRENCY_SYMBOL') ? CURRENCY_SYMBOL : '$';
        return $symbol . number_format((float)$amount, 2);
    }
}
if (!function_exists('formatDateTime')) {
    function formatDateTime($datetime) {
        $fmt = defined('DISPLAY_DATETIME_FORMAT') ? DISPLAY_DATETIME_FORMAT : 'd/m/Y h:i A';
        return $datetime ? date($fmt, strtotime($datetime)) : 'N/A';
    }
}

// Default values
$totalMedicines = 0;
$lowStock = 0;
$expiringSoon = 0;
$expired = 0;
$recentSales = [];

try {
    // Total medicines
    $row = $db->fetchOne("SELECT COUNT(*) AS count FROM medicines");
    $totalMedicines = (int) ($row['count'] ?? 0);

    // Low stock (threshold 10)
    $threshold = 10;
    $row = $db->fetchOne("SELECT COUNT(*) AS count FROM medicines WHERE stock <= ?", [$threshold]);
    $lowStock = (int) ($row['count'] ?? 0);

    // Expiring soon (next 30 days)
    $row = $db->fetchOne("SELECT COUNT(*) AS count FROM medicines WHERE expiry_date IS NOT NULL AND expiry_date BETWEEN DATE(NOW()) AND DATE_ADD(DATE(NOW()), INTERVAL 30 DAY)");
    $expiringSoon = (int) ($row['count'] ?? 0);

    // Expired
    $row = $db->fetchOne("SELECT COUNT(*) AS count FROM medicines WHERE expiry_date IS NOT NULL AND expiry_date < DATE(NOW())");
    $expired = (int) ($row['count'] ?? 0);

    // Recent sales
    $recentSales = $db->fetchAll("SELECT * FROM sales ORDER BY created_at DESC LIMIT 5");
} catch (Exception $e) {
    // Log error to server logs and continue with defaults
    error_log("Dashboard data error: " . $e->getMessage());
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-calendar"></i> Today: <?php echo date('d M Y'); ?>
            </button>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Medicines</h6>
                        <h2 class="mb-0"><?php echo $totalMedicines; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-pills fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?php echo APP_URL; ?>/modules/medicines/list.php" class="text-white text-decoration-none">
                    View Details <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Low Stock</h6>
                        <h2 class="mb-0"><?php echo $lowStock; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?php echo APP_URL; ?>/modules/inventory/low-stock.php" class="text-white text-decoration-none">
                    View Details <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Expiring Soon</h6>
                        <h2 class="mb-0"><?php echo $expiringSoon; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-clock fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?php echo APP_URL; ?>/modules/inventory/expiry-alerts.php" class="text-white text-decoration-none">
                    View Details <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Expired</h6>
                        <h2 class="mb-0"><?php echo $expired; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-times-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?php echo APP_URL; ?>/modules/inventory/expiry-alerts.php" class="text-white text-decoration-none">
                    View Details <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="<?php echo APP_URL; ?>/modules/sales/new-sale.php" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-cash-register"></i><br>New Sale
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="<?php echo APP_URL; ?>/modules/medicines/add.php" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-plus-circle"></i><br>Add Medicine
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="<?php echo APP_URL; ?>/modules/purchases/new-purchase.php" class="btn btn-info btn-lg w-100">
                            <i class="fas fa-shopping-cart"></i><br>New Purchase
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="<?php echo APP_URL; ?>/modules/customers/add.php" class="btn btn-warning btn-lg w-100">
                            <i class="fas fa-user-plus"></i><br>Add Customer
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Sales -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-history"></i> Recent Sales</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recentSales)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Customer</th>
                                    <th>Total Amount</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentSales as $sale): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($sale['invoice_number']); ?></td>
                                        <td><?php echo htmlspecialchars($sale['customer_name'] ?? 'Walk-in'); ?></td>
                                        <td><?php echo formatCurrency($sale['total_amount']); ?></td>
                                        <td><?php echo formatDateTime($sale['created_at']); ?></td>
                                        <td>
                                            <a href="<?php echo APP_URL; ?>/modules/sales/invoice.php?id=<?php echo $sale['id']; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No recent sales</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
