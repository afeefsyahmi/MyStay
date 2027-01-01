<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/owner_layout.php';

$ownerId = (int) ($activeUser['id'] ?? 0);
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accId = (int) ($_POST['accommodation_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($accId > 0 && $action === 'update_status') {
        $newStatus = $_POST['status'] ?? 'Available';
        if (!in_array($newStatus, ['Available', 'Booked', 'Unavailable'], true)) {
            $newStatus = 'Available';
        }
        $upd = $pdo->prepare('UPDATE accommodations SET status = :st WHERE id = :id AND owner_id = :oid');
        $upd->execute([':st' => $newStatus, ':id' => $accId, ':oid' => $ownerId]);
        $msg = 'Updated listing availability status to ' . $newStatus . '.';
    } elseif ($accId > 0 && $action === 'delete') {
        $del = $pdo->prepare('DELETE FROM accommodations WHERE id = :id AND owner_id = :oid');
        $del->execute([':id' => $accId, ':oid' => $ownerId]);
        $msg = 'Property listing removed.';
    }
}

$stmt = $pdo->prepare('SELECT * FROM accommodations WHERE owner_id = :oid ORDER BY id DESC');
$stmt->execute([':oid' => $ownerId]);
$listings = $stmt->fetchAll();

renderOwnerHeader('My Properties', 'owner-listings.php');
?>
<div class="detail-header-row">
    <div class="dash-welcome" style="margin-bottom:0;">
        <h1>My Properties</h1>
        <p>Update room availability or remove listings you manage.</p>
    </div>
    <a href="owner-add-listing.php" class="btn btn-primary">+ Add Property</a>
</div>

<?php if ($msg !== ''): ?><div class="alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="compare-table-wrapper">
    <table class="compare-table">
        <thead>
            <tr>
                <th>Property</th>
                <th>Area &amp; Campus</th>
                <th>Room Type</th>
                <th>Monthly Rent</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listings as $stay): ?>
                <tr>
                    <td>
                        <div class="compare-title"><?= htmlspecialchars($stay['title']) ?></div>
                        <div class="compare-loc"><?= htmlspecialchars($stay['specs']) ?></div>
                    </td>
                    <td>
                        <div><?= htmlspecialchars($stay['location']) ?></div>
                        <div class="compare-loc"><?= htmlspecialchars($stay['nearby_campus'] ?? '-') ?></div>
                    </td>
                    <td><?= htmlspecialchars($stay['room_type']) ?></td>
                    <td class="highlight-price">RM <?= number_format((float) $stay['monthly_rent'], 0) ?></td>
                    <td><span class="badge-available" style="position:static;"><?= htmlspecialchars($stay['status']) ?></span></td>
                    <td>
                        <form method="POST" style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                            <input type="hidden" name="accommodation_id" value="<?= (int) $stay['id'] ?>">
                            <input type="hidden" name="action" value="update_status">
                            <select name="status" class="form-control" style="height:34px; width:auto; font-size:0.82rem; padding:0 8px;">
                                <?php foreach (['Available', 'Booked', 'Unavailable'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $stay['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-outline btn-sm">Update</button>
                        </form>
                        <?php if ((int) ($stay['owner_id'] ?? 0) === $ownerId): ?>
                            <form method="POST" style="margin-top:6px;" onsubmit="return confirm('Delete this property listing?');">
                                <input type="hidden" name="accommodation_id" value="<?= (int) $stay['id'] ?>">
                                <input type="hidden" name="action" value="delete">
                                <button type="submit" class="btn btn-outline btn-sm" style="color:var(--danger-text); border-color:var(--danger-border);">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php renderOwnerFooter(); ?>