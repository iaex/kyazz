<?php
declare(strict_types=1);
require_once __DIR__ . "/includes/auth.php";
requireAuth();

$storageDirectories = [
    [
        'type' => 'Uploaded Invoice PDFs',
        'dir' => UPLOADS_DIR . '/invoices',
        'urlBase' => UPLOADS_URL_BASE . '/invoices',
    ],
    [
        'type' => 'Uploaded Purchase Order PDFs',
        'dir' => UPLOADS_DIR . '/purchase_orders',
        'urlBase' => UPLOADS_URL_BASE . '/purchase_orders',
    ],
    [
        'type' => 'Stored Invoice PDFs',
        'dir' => STORAGE_DIR . '/invoices',
        'urlBase' => '/storage/invoices',
    ],
    [
        'type' => 'Stored Purchase Order PDFs',
        'dir' => STORAGE_DIR . '/purchase_orders',
        'urlBase' => '/storage/purchase_orders',
    ],
];

$files = [];
foreach ($storageDirectories as $storage) {
    if (!is_dir($storage['dir'])) {
        continue;
    }

    $pattern = $storage['dir'] . '/*.pdf';
    foreach (glob($pattern) as $filePath) {
        if (!is_file($filePath)) {
            continue;
        }

        $files[] = [
            'type' => $storage['type'],
            'name' => basename($filePath),
            'url' => $storage['urlBase'] . '/' . basename($filePath),
            'size' => filesize($filePath) ?: 0,
            'modified' => filemtime($filePath) ?: time(),
        ];
    }
}

usort($files, static function ($a, $b) {
    return $b['modified'] <=> $a['modified'];
});

?>
<?php include "include/head.php" ?>
<?php include "include/header.php" ?>
<?php include "include/sidebar.php" ?>

<section role="main" class="content-body">
    <header class="page-header">
        <h2>Generated PDF Storage</h2>
        <div class="right-wrapper text-end">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="bx bx-home-alt"></i>
                    </a>
                </li>
                <li><span>Documents</span></li>
                <li><span>Storage</span></li>
            </ol>
            <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fas fa-chevron-left"></i></a>
        </div>
    </header>

    <div class="row">
        <div class="col-lg-12 mb-3">
            <section class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="mb-0">PDF Document Storage</h4>
                            <p class="text-muted">Browse all generated invoice and purchase order PDFs from the storage folders.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>/modules/invoices/list.php" class="btn btn-outline-info">View All Invoices</a>
                            <a href="<?= BASE_URL ?>/modules/purchase_orders/list.php" class="btn btn-outline-info">View All POs</a>
                            <a href="index.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                        </div>
                    </div>

                    <?php if (count($files) === 0): ?>
                        <div class="alert alert-warning">No PDF files were found in storage yet.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>File</th>
                                        <th>Size</th>
                                        <th>Created</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($files as $file): ?>
                                        <tr>
                                            <td><?= e($file['type']) ?></td>
                                            <td><?= e($file['name']) ?></td>
                                            <td><?= number_format($file['size'] / 1024, 2) ?> KB</td>
                                            <td><?= date('Y-m-d H:i:s', $file['modified']) ?></td>
                                            <td>
                                                <a href="<?= BASE_URL . $file['url'] ?>" class="btn btn-sm btn-primary" target="_blank">Open</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>
</section>

<?php include "include/footer.php" ?>
