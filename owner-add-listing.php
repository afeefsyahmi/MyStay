<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/owner_layout.php';

$ownerId = (int) ($activeUser['id'] ?? 0);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $nearbyCampus = trim($_POST['nearby_campus'] ?? '');
    $monthlyRent = (float) ($_POST['monthly_rent'] ?? 0);
    $depositMonths = (float) ($_POST['security_deposit_months'] ?? 2.0);
    $utilityDeposit = (float) ($_POST['utility_deposit'] ?? 150.0);
    $agreementFee = (float) ($_POST['agreement_fee'] ?? 100.0);
    $roomType = trim($_POST['room_type'] ?? 'Single Room');
    $specs = trim($_POST['specs'] ?? '');
    $status = $_POST['status'] ?? 'Available';
    $imageUrl = trim($_POST['image_url'] ?? '');

    if ($imageUrl === '') {
        $imageUrl = 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80';
    }
    if ($specs === '') {
        $specs = $roomType . ' • Wi-Fi • Furnished';
    }

    if ($title === '' || $location === '' || $monthlyRent <= 0) {
        $error = 'Please fill in the property title, location, and a valid monthly rent.';
    } elseif ($monthlyRent > 100000 || $depositMonths < 0 || $depositMonths > 12
        || $utilityDeposit < 0 || $utilityDeposit > 100000 || $agreementFee < 0 || $agreementFee > 100000) {
        $error = 'Deposit months must be 0-12, and amounts must be between RM 0 and RM 100,000.';
    } elseif (strlen($title) > 150 || strlen($location) > 150 || strlen($nearbyCampus) > 120
        || strlen($specs) > 255 || strlen($imageUrl) > 500) {
        $error = 'One of the text fields is too long.';
    } elseif (!in_array($roomType, ['Single Room', 'Shared Room', 'Master Room', 'Apartment'], true)) {
        $error = 'Please choose a valid room type.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO accommodations (
                owner_id, title, location, nearby_campus, monthly_rent,
                security_deposit_months, utility_deposit, agreement_fee,
                room_type, specs, status, image_url
            ) VALUES (
                :owner_id, :title, :location, :nearby_campus, :monthly_rent,
                :deposit_months, :utility_deposit, :agreement_fee,
                :room_type, :specs, :status, :image_url
            )'
        );
        $stmt->execute([
            ':owner_id' => $ownerId,
            ':title' => $title,
            ':location' => $location,
            ':nearby_campus' => $nearbyCampus !== '' ? $nearbyCampus : 'UTeM / MMU Melaka',
            ':monthly_rent' => $monthlyRent,
            ':deposit_months' => $depositMonths,
            ':utility_deposit' => $utilityDeposit,
            ':agreement_fee' => $agreementFee,
            ':room_type' => $roomType,
            ':specs' => $specs,
            ':status' => in_array($status, ['Available', 'Booked', 'Unavailable'], true) ? $status : 'Available',
            ':image_url' => $imageUrl,
        ]);
        $success = 'Property listing "' . htmlspecialchars($title) . '" added successfully!';
    }
}

renderOwnerHeader('Add Property', 'owner-add-listing.php');
?>
<div class="detail-header-row">
    <div class="dash-welcome" style="margin-bottom:0;">
        <h1>Add Property</h1>
        <p>Publish a new room or house in Melaka for students to browse and compare.</p>
    </div>
    <a href="owner-listings.php" class="back-link">&larr; Back to My Properties</a>
</div>

<?php if ($error !== ''): ?><p class="auth-error-msg"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if ($success !== ''): ?><div class="alert-success"><?= $success ?> <a href="owner-listings.php" class="auth-inline-link">View in My Properties &rarr;</a></div><?php endif; ?>

<form method="POST" class="dash-user-card" style="max-width: 680px;">
    <h3>Property Details</h3>
    <div class="auth-field">
        <label for="title">Property Title</label>
        <input type="text" id="title" name="title" class="form-control" placeholder="e.g. Residensi Melaka Single Room" required>
    </div>
    <div class="auth-field">
        <label for="location">Location (Melaka)</label>
        <input type="text" id="location" name="location" class="form-control" placeholder="e.g. Ayer Keroh, Melaka" required>
    </div>
    <div class="auth-field">
        <label for="nearby_campus">Nearby Campus</label>
        <input type="text" id="nearby_campus" name="nearby_campus" class="form-control" placeholder="e.g. MMU Melaka / UTeM">
    </div>
    <div class="auth-field">
        <label for="room_type">Room Type</label>
        <select id="room_type" name="room_type" class="form-control">
            <?php foreach (['Single Room', 'Shared Room', 'Master Room', 'Apartment'] as $rt): ?>
                <option value="<?= $rt ?>"><?= $rt ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="auth-field">
        <label for="monthly_rent">Monthly Rent (RM)</label>
        <input type="number" step="0.01" id="monthly_rent" name="monthly_rent" class="form-control" placeholder="550.00" required>
    </div>
    <div class="specs-table" style="margin-bottom: 16px;">
        <div style="background:none; padding:0;">
            <label for="security_deposit_months" style="display:block; font-size:0.84rem; font-weight:600; margin-bottom:6px;">Security Deposit (Months)</label>
            <input type="number" step="0.5" id="security_deposit_months" name="security_deposit_months" class="form-control" value="2.0" required>
        </div>
        <div style="background:none; padding:0;">
            <label for="utility_deposit" style="display:block; font-size:0.84rem; font-weight:600; margin-bottom:6px;">Utility Deposit (RM)</label>
            <input type="number" step="0.01" id="utility_deposit" name="utility_deposit" class="form-control" value="150.00" required>
        </div>
    </div>
    <div class="auth-field">
        <label for="agreement_fee">Tenancy Agreement Fee (RM)</label>
        <input type="number" step="0.01" id="agreement_fee" name="agreement_fee" class="form-control" value="100.00" required>
    </div>
    <div class="auth-field">
        <label for="specs">Facilities &amp; Specs</label>
        <input type="text" id="specs" name="specs" class="form-control" placeholder="Single Room • Wi-Fi • Air-Cond • Furnished">
    </div>
    <div class="auth-field">
        <label for="status">Availability Status</label>
        <select id="status" name="status" class="form-control">
            <option value="Available">Available</option>
            <option value="Booked">Booked</option>
            <option value="Unavailable">Unavailable</option>
        </select>
    </div>
    <div class="auth-field">
        <label for="image_url">Photo URL (Optional)</label>
        <input type="url" id="image_url" name="image_url" class="form-control" placeholder="https://...">
    </div>
    <button type="submit" class="btn btn-primary auth-submit-btn">Publish Property</button>
</form>

<?php renderOwnerFooter(); ?>