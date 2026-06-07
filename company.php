<?php
$pageTitle = 'Company Profile';
require_once 'includes/header.php';
$company = null;
if (!empty($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM companies WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    $company = $stmt->fetch();
}
?>
<div class="py-5">
    <?php if ($company): ?>
        <div class="card shadow-sm border-0 rounded-4 p-4">
            <div class="row g-4 align-items-center">
                <div class="col-md-3 text-center">
                    <img src="<?php echo sanitize($company['logo_url'] ?: 'https://via.placeholder.com/160x80?text=Logo'); ?>" alt="Company logo" class="company-logo mb-3">
                </div>
                <div class="col-md-9">
                    <h1 class="h3"><?php echo sanitize($company['name']); ?></h1>
                    <p class="text-secondary"><?php echo sanitize($company['location']); ?> • <?php echo sanitize($company['industry']); ?></p>
                    <p><?php echo nl2br(sanitize($company['description'])); ?></p>
                    <a href="browse-jobs.php?company=<?php echo $company['id']; ?>" class="btn btn-primary">View Open Jobs</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">Company not found.</div>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
