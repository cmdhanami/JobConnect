<?php
$pageTitle = 'Browse Jobs';
require_once 'includes/header.php';
$jobs = [];
if (function_exists('getLatestJobs')) {
    $jobs = getLatestJobs(12);
}
?>
<div class="py-5">
    <div class="mb-5 text-center">
        <h1 class="display-6">Browse Jobs</h1>
        <p class="text-secondary">Search the latest opportunities by title, location, industry, and more.</p>
    </div>
    <div class="row g-4">
        <?php if (count($jobs)): ?>
            <?php foreach ($jobs as $job): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-card h-100 p-3">
                        <div class="card-body">
                            <small class="text-muted"><?php echo sanitize($job['location']); ?> • <?php echo sanitize($job['job_type']); ?></small>
                            <h5 class="mt-3"><?php echo sanitize($job['title']); ?></h5>
                            <p class="text-secondary mb-2"><?php echo sanitize($job['company_name']); ?></p>
                            <p class="text-muted"><?php echo sanitize(substr($job['description'], 0, 90)); ?>...</p>
                            <a href="job-details.php?id=<?php echo $job['id']; ?>" class="stretched-link text-primary">View job</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">No jobs found yet. Please check back soon.</div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
