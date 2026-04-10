<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/bootstrap.php";

try {
    // Create document_counters table
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS document_counters (
            id INT AUTO_INCREMENT PRIMARY KEY,
            document_type VARCHAR(50) NOT NULL UNIQUE,
            next_number INT NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )"
    );
    
    // Initialize counters
    $pdo->exec(
        "INSERT INTO document_counters (document_type, next_number) VALUES 
         ('invoice', 1),
         ('purchase_order', 1)
         ON DUPLICATE KEY UPDATE document_type=document_type"
    );
    
    // Display results
    $result = $pdo->query("SELECT * FROM document_counters");
    $counters = $result->fetchAll();
    
    echo "<h2>✅ Document Counters Setup Complete</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Type</th><th>Next Number</th><th>Created</th><th>Updated</th></tr>";
    foreach ($counters as $counter) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($counter['document_type']) . "</td>";
        echo "<td><strong>" . $counter['next_number'] . "</strong></td>";
        echo "<td>" . $counter['created_at'] . "</td>";
        echo "<td>" . $counter['updated_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><a href='/index.php'>Return to Home</a></p>";
    
} catch (Exception $e) {
    echo "<h2>❌ Error Setting Up Counters</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}
?>
