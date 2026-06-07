<?php
$pageTitle = 'Job Details';
require_once 'includes/header.php';

$job = null;

if (!empty($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    $job = $stmt->fetch();
}
?>

<div class="py-5">
    <?php if ($job): ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h1 class="h3"><?= sanitize($job['title']); ?></h1>
                            <p class="text-muted mb-1"><?= sanitize($job['company_name']); ?></p>
                            <small class="text-muted">
                                <?= sanitize($job['location']); ?>
                            </small>
                        </div>

                        <div class="text-end">
                            <span class="badge bg-primary">
                                <?= sanitize($job['salary']); ?>
                            </span>
                        </div>
                    </div>

                    <h5>Description</h5>
                    <p><?= nl2br(sanitize($job['description'])); ?></p>

                    <a href="login.php" class="btn btn-primary">Apply Now</a>
                    <a href="#" class="btn btn-outline-secondary">Save Job</a>

                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-4 p-4 text-center">

                    <h5><?= sanitize($job['company_name']); ?></h5>
                    <p class="text-muted">Company details not available</p>

                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="alert alert-warning">
            Job not found. Please return to the <a href="browse-jobs.php">job listing</a>.
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>