<?php
$pageTitle = 'Home';
require_once 'includes/header.php';
$featuredJobs = [];
$topCompanies = [];
if (function_exists('getLatestJobs')) {
    $featuredJobs = getLatestJobs(6);
}
if (function_exists('getFeaturedCompanies')) {
    $topCompanies = getFeaturedCompanies(6);
}
?>
<div class="hero-section py-5 text-white" style="background: linear-gradient(135deg, #0d6efd 0%, #2563eb 100%);">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-white text-primary mb-3">Online (Web Based) • High Priority</span>
                <h1 class="display-5 fw-bold">Job Boards & Career Portals</h1>
                <p class="lead text-white-75">Job search engines that match employers looking for talent with candidates seeking employment.</p>
                <form id="heroSearchForm" class="row g-2 g-md-3 mt-4" action="browse-jobs.php" method="get">
                    <div class="col-md-5">
                        <input id="keyword" type="text" name="keyword" class="form-control form-control-lg" placeholder="Job title, keywords">
                    </div>
                    <div class="col-md-5">
                        <input id="location" type="text" name="location" class="form-control form-control-lg" placeholder="Location">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-light btn-lg">Search</button>
                    </div>
                </form>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <div class="card bg-white bg-opacity-10 border-0 shadow-lg">
                    <div class="card-body p-4">
                        <h5 class="text-white">Find your next role with JobConnect</h5>
                        <p class="text-white-75 mb-0">Resume uploads, alerts, applicant tracking, and company reviews all in one platform.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stats-card p-4 text-center h-100">
                <h6 class="text-uppercase text-secondary">Total Jobs</h6>
                <h2><?php echo number_format(getJobCount()); ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card p-4 text-center h-100">
                <h6 class="text-uppercase text-secondary">Total Companies</h6>
                <h2><?php echo number_format(getCompanyCount()); ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card p-4 text-center h-100">
                <h6 class="text-uppercase text-secondary">Total Applicants</h6>
                <h2><?php echo number_format(getApplicantCount()); ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card p-4 text-center h-100">
                <h6 class="text-uppercase text-secondary">Total Hires</h6>
                <h2><?php echo number_format(getHireCount()); ?></h2>
            </div>
        </div>
    </div>

    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4">Featured Jobs</h2>
                <p class="text-secondary mb-0">Browse latest openings from trusted employers.</p>
            </div>
            <a href="browse-jobs.php" class="text-primary">View all jobs</a>
        </div>
        <div class="row g-4">
            <?php if (count($featuredJobs)): ?>
                <?php foreach ($featuredJobs as $job): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card feature-card h-100 p-3">
                            <div class="card-body d-flex flex-column">
                                <small class="text-muted"><?php echo sanitize($job['location']); ?> • <?php echo sanitize($job['job_type']); ?></small>
                                <h5 class="mt-3"><?php echo sanitize($job['title']); ?></h5>
                                <p class="text-secondary mb-3"><?php echo sanitize($job['company_name']); ?></p>
                                <p class="text-muted mb-4"><?php echo sanitize(substr($job['description'], 0, 80)); ?>...</p>
                                <div class="mt-auto">
                                    <a href="job-details.php?id=<?php echo $job['id']; ?>" class="stretched-link text-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">No featured jobs available yet.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4">Popular Categories</h2>
                <p class="text-secondary mb-0">Explore trending industries and roles.</p>
            </div>
        </div>
        <div class="row g-3">
            <?php $categories = ['Information Technology', 'Engineering', 'Healthcare', 'Education', 'Finance', 'Marketing', 'Customer Service']; ?>
            <?php foreach ($categories as $category): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card feature-card p-3 h-100">
                        <div class="card-body">
                            <h6 class="mb-0"><?php echo sanitize($category); ?></h6>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4">Featured Companies</h2>
                <p class="text-secondary mb-0">Trusted brands hiring now.</p>
            </div>
        </div>
        <div class="row g-4">
            <?php if (count($topCompanies)): ?>
                <?php foreach ($topCompanies as $company): ?>
                    <div class="col-md-4 col-lg-2">
                        <div class="card feature-card h-100 text-center p-3">
                            <img src="<?php echo sanitize($company['logo_url'] ?: 'assets/img/company-placeholder.png'); ?>" alt="<?php echo sanitize($company['name']); ?>" class="company-logo mb-3 mx-auto">
                            <h6><?php echo sanitize($company['name']); ?></h6>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">No featured companies available yet.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="testimonial-card p-4 bg-white shadow-sm">
                <p class="text-secondary">"JobConnect helped me land my dream job in under two weeks. The resume upload and job alerts made the process effortless."</p>
                <div class="mt-3">
                    <strong>Maria Santos</strong><br>
                    <small>Marketing Specialist</small>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="testimonial-card p-4 bg-white shadow-sm">
                <p class="text-secondary">"As an employer, I love the applicant tracking workflow and candidate review tools. JobConnect keeps our hiring pipeline organized."</p>
                <div class="mt-3">
                    <strong>Joshua Lee</strong><br>
                    <small>HR Manager</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
