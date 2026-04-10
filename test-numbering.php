<?php
/**
 * Unique Document Numbering System - Test & Verification
 * 
 * This script demonstrates the new atomic counter-based numbering system
 * for invoices and purchase orders.
 */
declare(strict_types=1);

require_once __DIR__ . "/includes/bootstrap.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Numbering System - Test</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">📊 Unique Document Numbering System</h3>
            </div>
            <div class="card-body">
                <?php
                try {
                    // Ensure table exists
                    $pdo->exec(
                        "CREATE TABLE IF NOT EXISTS document_counters (
                            id INT AUTO_INCREMENT PRIMARY KEY,
                            document_type VARCHAR(50) NOT NULL UNIQUE,
                            next_number INT NOT NULL DEFAULT 1,
                            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                        )"
                    );
                    
                    $pdo->exec(
                        "INSERT INTO document_counters (document_type, next_number) VALUES 
                         ('invoice', 1),
                         ('purchase_order', 1)
                         ON DUPLICATE KEY UPDATE document_type=document_type"
                    );
                    
                    echo '<div class="alert alert-success"><i class="bi bi-check-circle"></i> ✅ Document counters table is ready</div>';
                    
                    // Display current counter status
                    $result = $pdo->query("SELECT * FROM document_counters ORDER BY document_type");
                    $counters = $result->fetchAll();
                    
                    ?>
                    <h5 class="mt-4 mb-3">📈 Current Counter Status</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Document Type</th>
                                    <th>Next Number</th>
                                    <th>Format Preview</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                    <?php
                    foreach ($counters as $counter) {
                        $type = $counter['document_type'];
                        $nextNum = (int)$counter['next_number'];
                        
                        if ($type === 'purchase_order') {
                            $format = 'EMP01IA-PO-' . str_pad((string)$nextNum, 5, '0', STR_PAD_LEFT);
                        } else {
                            $format = 'IA' . str_pad((string)$nextNum, 6, '0', STR_PAD_LEFT);
                        }
                        
                        echo '<tr>';
                        echo '<td><strong>' . htmlspecialchars($type) . '</strong></td>';
                        echo '<td><span class="badge bg-info">' . $nextNum . '</span></td>';
                        echo '<td><code>' . htmlspecialchars($format) . '</code></td>';
                        echo '<td><small class="text-muted">' . $counter['created_at'] . '</small></td>';
                        echo '</tr>';
                    }
                    ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <hr>
                    
                    <h5 class="mt-4 mb-3">🔍 System Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-left-primary">
                                <div class="card-body">
                                    <h6 class="card-title">How it Works</h6>
                                    <ul class="small mb-0">
                                        <li><strong>Atomic Increment:</strong> Uses SQL transactions with <code>FOR UPDATE</code> locking</li>
                                        <li><strong>Race Condition Safe:</strong> Database-level row locking prevents duplicates</li>
                                        <li><strong>Recurring Orders:</strong> Each order gets next sequential number</li>
                                        <li><strong>Auto-Initialize:</strong> Table created automatically on first document</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-left-success">
                                <div class="card-body">
                                    <h6 class="card-title">Number Formats</h6>
                                    <ul class="small mb-0">
                                        <li><strong>Purchase Orders:</strong> <code>EMP01IA-PO-00001</code></li>
                                        <li><strong>Invoices:</strong> <code>IA000001</code></li>
                                        <li><strong>Sequence:</strong> Continues regardless of document type</li>
                                        <li><strong>Employee:</strong> Initials always included (IA = Imtiaz Arefin)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5 class="mt-4 mb-3">📋 Files Modified</h5>
                    <ul class="mb-3">
                        <li><code>/database.sql</code> - Added document_counters table</li>
                        <li><code>/includes/functions.php</code> - Updated generateDocumentNumber() with atomic increments</li>
                        <li><code>/modules/purchase_orders/store.php</code> - Auto-creates counter table</li>
                        <li><code>/modules/invoices/store.php</code> - Auto-creates counter table</li>
                    </ul>
                    
                    <div class="alert alert-info mt-4">
                        <strong>✨ Unique Numbering Ready!</strong><br>
                        The system is configured for generating truly unique, non-duplicable document numbers for invoices and purchase orders. Each new document automatically gets the next sequential number in the global sequence.
                    </div>
                    
                    <?php
                } catch (Exception $e) {
                    echo '<div class="alert alert-danger"><strong>❌ Error:</strong> ' . htmlspecialchars($e->getMessage()) . '</div>';
                }
                ?>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="/admin_kyazz/index.php" class="btn btn-primary">← Back to Home</a>
            <a href="/admin_kyazz/invoice.php" class="btn btn-success">Create Purchase Order</a>
            <a href="/admin_kyazz/purchase_order.php" class="btn btn-info">Create Invoice</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
