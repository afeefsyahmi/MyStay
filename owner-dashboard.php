<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/owner_layout.php';

$ownerId = (int) ($activeUser['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM accommodations WHERE owner_id = :oid ORDER BY id DESC');
$stmt->execute([':oid' => $ownerId]);
$myListings = $stmt->fetchAll();

$allCount = (int) $pdo->query('SELECT COUNT(*) FROM accommodations')->fetchColumn();
$ownedCount = count($myListings);
$availableOwned = 0;
$monthlyPotential = 0.0;
foreach ($myListings as $row) {
    if ($row['status'] === 'Available') {
        $availableOwned++;
    }
    $monthlyPotential += (float) $row['monthly_rent'];
}

$reqStmt = $pdo->prepare(
    'SELECT v.move_in_date, a.title, u.full_name, u.email, u.phone
     FROM viewing_requests v
     JOIN accommodations a ON a.id = v.accommodation_id
     JOIN users u ON u.id = v.user_id
     WHERE a.owner_id = :oid
     ORDER BY v.created_at DESC'
);
$reqStmt->execute([':oid' => $ownerId]);
$requests = $reqStmt->fetchAll();

renderOwnerHeader('Owner Dashboard', 'owner-dashboard.php');
?>
<div class="dash-welcome">
    <h1><?= htmlspecialchars($greeting . ', ' . $firstName) ?></h1>
    <p>Manage your student accommodations, availability status, and monthly rental listings in Melaka.</p>
</div>

<div class="dash-stats-grid">
    <div class="dash-stat-card">
        <span class="stat-label">My Listed Units</span>
        <div class="stat-value"><?= $ownedCount ?></div>
        <span class="stat-sub"><?= $allCount ?> total stays in Melaka database</span>
    </div>
    <div class="dash-stat-card">
        <span class="stat-label">Available Now</span>
        <div class="stat-value"><?= $availableOwned ?></div>
        <span class="stat-sub">Visible to students on MyStay</span>
    </div>
    <div class="dash-stat-card">
        <span class="stat-label">Monthly Rent Total</span>
        <div class="stat-value">RM <?= number_format($monthlyPotential, 0) ?></div>
        <span class="stat-sub">Across your assigned properties</span>
    </div>
</div>

<div class="detail-header-row" style="margin-top: 8px;">
    <h2 class="section-title" style="font-size:1.25rem;">Your Properties</h2>
    <a href="owner-add-listing.php" class="btn btn-primary btn-sm">+ Add New Property</a>
</div>

<?php if (empty($myListings)): ?>
    <div class="dash-user-card">
        <h3>No properties assigned to your account yet</h3>
        <p>Add a new house or room listing to start receiving student views and move-in calculations.</p>
        <a href="owner-add-listing.php" class="btn btn-primary" style="margin-top:12px;">+ Add Property</a>
    </div>
<?php else: ?>
    <div class="listings-grid-2col">
        <?php foreach (array_slice($myListings, 0, 4) as $stay): ?>
            <div class="property-card">
                <div class="card-img-wrapper">
                    <span class="badge-available"><?= htmlspecialchars($stay['status']) ?></span>
                    <img src="<?= htmlspecialchars($stay['image_url']) ?>" alt="<?= htmlspecialchars($stay['title']) ?>">
                </div>
                <div class="card-body">
                    <h3 class="property-title"><?= htmlspecialchars($stay['title']) ?></h3>
                    <p class="property-location"><?= htmlspecialchars($stay['location']) ?></p>
                    <div class="property-price">RM <?= number_format((float) $stay['monthly_rent'], 0) ?> <span>/ month</span></div>
                    <div class="property-specs"><?= htmlspecialchars($stay['specs']) ?></div>
                    <div class="card-actions">
                        <a href="accommodation-detail.php?id=<?= (int) $stay['id'] ?>" class="btn btn-outline btn-sm">Preview Listing</a>
                        <a href="owner-listings.php" class="btn btn-primary btn-sm">Manage Status</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<h2 class="section-title" style="font-size:1.25rem; margin-top:24px;">Viewing Requests</h2>
<?php if (empty($requests)): ?>
    <div class="dash-user-card"><p>No viewing requests yet.</p></div>
<?php else: ?>
    <div class="compare-table-wrapper">
        <table class="compare-table">
            <thead><tr><th>Property</th><th>Student</th><th>Contact</th><th>Move-in Date</th></tr></thead>
            <tbody>
                <?php foreach ($requests as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['title']) ?></td>
                        <td><?= htmlspecialchars($r['full_name']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?><br><?= htmlspecialchars($r['phone'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['move_in_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php renderOwnerFooter(); ?>