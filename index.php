<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$loggedInUser = currentUser();
$portalUrl = ($loggedInUser && ($loggedInUser['role'] ?? '') === 'Property Owner')
    ? 'owner-dashboard.php'
    : 'dashboard.php';

$location = trim($_GET['location'] ?? '');
$budget = $_GET['budget'] ?? 'all';
$roomType = $_GET['room_type'] ?? 'all';

$sql = "SELECT * FROM accommodations WHERE status = 'Available'";
$params = [];

if ($location !== '') {
    $sql .= " AND (location LIKE :loc OR nearby_campus LIKE :loc OR title LIKE :loc)";
    $params[':loc'] = '%' . $location . '%';
}
if ($budget !== 'all' && is_numeric($budget)) {
    $sql .= " AND monthly_rent <= :budget";
    $params[':budget'] = (float) $budget;
}
if ($roomType !== 'all') {
    $sql .= " AND room_type = :room_type";
    $params[':room_type'] = $roomType;
}

$sql .= " ORDER BY id ASC LIMIT 6";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$listings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyStay - Find Your Perfect Student Accommodation</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=4">
</head>

<body>
    <header>
        <div class="container navbar">
            <a href="index.php" class="logo">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                MyStay
            </a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="#featured">Find Accommodation</a></li>
                <li><a href="#features">About Us</a></li>
                <li><a href="#footer">Contact</a></li>
            </ul>
            <div class="auth-buttons">
                <?php if ($loggedInUser): ?>
                    <a href="<?= $portalUrl ?>" class="btn btn-primary">My Workspace</a>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="register.php" class="btn btn-primary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <section class="hero-wrapper">
        <div class="container hero-grid">
            <div>
                <span class="hero-tag">YOUR NEXT CHAPTER STARTS HERE</span>
                <h1 class="hero-title">Find Your Perfect Student Accommodation</h1>
                <p class="hero-desc">A place to settle in. A space to thrive. Discover student-friendly homes near UTeM &amp; MMU in Melaka, with costs you can plan for.</p>
                <a href="#featured" class="btn btn-primary">Explore accommodation &rarr;</a>
                <div class="hero-meta">
                    <span>Verified listings</span><span>&bull;</span><span>Clear pricing</span><span>&bull;</span><span>Malaysian student living</span>
                </div>
            </div>
            <div class="hero-image-box">
                <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80" alt="Student Bedroom">
            </div>
        </div>
    </section>

    <div class="container search-section">
        <form action="index.php#featured" method="GET" class="search-bar-card">
            <div class="form-group">
                <label for="location">Where would you like to stay?</label>
                <input type="text" id="location" name="location" class="form-control" value="<?= htmlspecialchars($location) ?>" placeholder="Durian Tunggal, Ayer Keroh, Melaka...">
            </div>
            <div class="form-group">
                <label for="budget">Monthly rental budget</label>
                <select id="budget" name="budget" class="form-control">
                    <option value="all" <?= $budget === 'all' ? 'selected' : '' ?>>All budgets</option>
                    <option value="500" <?= $budget === '500' ? 'selected' : '' ?>>Below RM 500</option>
                    <option value="900" <?= $budget === '900' ? 'selected' : '' ?>>Below RM 900</option>
                    <option value="1300" <?= $budget === '1300' ? 'selected' : '' ?>>Below RM 1,300</option>
                </select>
            </div>
            <div class="form-group">
                <label for="room-type">Room type</label>
                <select id="room-type" name="room_type" class="form-control">
                    <option value="all" <?= $roomType === 'all' ? 'selected' : '' ?>>All room types</option>
                    <?php foreach (['Single Room', 'Shared Room', 'Master Room', 'Apartment'] as $rt): ?>
                        <option value="<?= $rt ?>" <?= $roomType === $rt ? 'selected' : '' ?>><?= $rt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary search-btn">Search stays</button>
        </form>
    </div>

    <section id="featured" class="container">
        <div class="section-header">
            <div>
                <h2 class="section-title">Find a place that feels like home</h2>
                <p class="section-subtitle">Featured stays near popular university campuses in Melaka.</p>
            </div>
            <a href="find-accommodation.php" class="view-all-link">View all accommodation &rarr;</a>
        </div>

        <div class="listings-grid">
            <?php foreach ($listings as $stay): ?>
                <a href="accommodation-detail.php?id=<?= (int) $stay['id'] ?>" class="property-card">
                    <div class="card-img-wrapper">
                        <span class="badge-available"><?= htmlspecialchars($stay['status']) ?></span>
                        <img src="<?= htmlspecialchars($stay['image_url']) ?>" alt="<?= htmlspecialchars($stay['title']) ?>">
                    </div>
                    <div class="card-body">
                        <h3 class="property-title"><?= htmlspecialchars($stay['title']) ?></h3>
                        <p class="property-location"><?= htmlspecialchars($stay['location']) ?></p>
                        <div class="property-price">RM <?= number_format((float) $stay['monthly_rent'], 0) ?> <span>/ month</span></div>
                        <div class="property-specs"><?= htmlspecialchars($stay['specs']) ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="features" class="container features-section">
        <h2 class="section-title">More clarity. Less house-hunting.</h2>
        <div class="features-grid">
            <div class="feature-item">
                <span class="feature-num">01</span>
                <div class="feature-content">
                    <h3>Find your fit</h3>
                    <p>Filter by location, budget and the facilities you need.</p>
                </div>
            </div>
            <div class="feature-item">
                <span class="feature-num">02</span>
                <div class="feature-content">
                    <h3>Compare with confidence</h3>
                    <p>See rent, deposits and rental terms side by side.</p>
                </div>
            </div>
            <div class="feature-item">
                <span class="feature-num">03</span>
                <div class="feature-content">
                    <h3>Plan your move</h3>
                    <p>Know your estimated move-in cost before you decide.</p>
                </div>
            </div>
        </div>
    </section>

    <footer id="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="footer-logo">MyStay</div>
                    <p class="footer-tagline">Built for better student living.</p>
                    <p class="footer-desc">MyStay helps Malaysian students discover off-campus homes, compare their options and plan a more confident move.</p>
                </div>
                <div class="footer-contact">
                    <h4>CONTACT</h4>
                    <p>hello@mystay.my &nbsp;&bull;&nbsp; +60 6-270 1000</p>
                    <p>Ayer Keroh, Melaka, Malaysia</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 MyStay. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>