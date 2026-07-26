<?php
$pageTitle = 'Edit Car';

$carId = intval($_GET['id'] ?? 0);
if (!$carId) { header('Location: cars.php'); exit; }

require_once 'admin-header.php';

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$carId]);
$car = $stmt->fetch();
if (!$car) { header('Location: cars.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $brand = sanitize($_POST['brand'] ?? '');
    $model_year = intval($_POST['model_year'] ?? date('Y'));
    $car_type = sanitize($_POST['car_type'] ?? 'sedan');
    $seats = intval($_POST['seats'] ?? 4);
    $fuel_type = sanitize($_POST['fuel_type'] ?? 'petrol');
    $transmission = sanitize($_POST['transmission'] ?? 'automatic');
    $price_per_day = floatval($_POST['price_per_day'] ?? 0);
    $description = sanitize($_POST['description'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = sanitize($_POST['status'] ?? 'active');
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    $image = $car['image'];

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../assets/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($ext, $allowed)) {
            $image = uniqid('car_') . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);
        }
    }

    $stmt = $pdo->prepare("UPDATE cars SET name=?, brand=?, model_year=?, car_type=?, seats=?, fuel_type=?, transmission=?, price_per_day=?, description=?, image=?, featured=?, status=?, is_available=? WHERE id=?");
    $stmt->execute([$name, $brand, $model_year, $car_type, $seats, $fuel_type, $transmission, $price_per_day, $description, $image, $featured, $status, $is_available, $carId]);

    setFlash('success', 'Car updated successfully!');
    header('Location: cars.php');
    exit;
}
?>

<div class="admin-header">
    <h1>Edit Car</h1>
    <a href="cars.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="form-card">
    <h3><i class="fas fa-edit text-gold"></i> Edit — <?php echo sanitize($car['name']); ?></h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group form-group-static">
                <label>Car Name *</label>
                <input type="text" name="name" value="<?php echo sanitize($car['name']); ?>" required>
            </div>
            <div class="form-group form-group-static">
                <label>Brand *</label>
                <input type="text" name="brand" value="<?php echo sanitize($car['brand']); ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group form-group-static">
                <label>Model Year</label>
                <input type="number" name="model_year" value="<?php echo $car['model_year']; ?>" min="2000" max="2030">
            </div>
            <div class="form-group form-group-static">
                <label>Car Type</label>
                <select name="car_type">
                    <?php foreach (getCarTypes() as $val => $label): ?>
                    <option value="<?php echo $val; ?>" <?php echo $car['car_type'] === $val ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group form-group-static">
                <label>Seats</label>
                <input type="number" name="seats" value="<?php echo $car['seats']; ?>" min="1" max="10">
            </div>
            <div class="form-group form-group-static">
                <label>Fuel Type</label>
                <select name="fuel_type">
                    <?php foreach (getFuelTypes() as $val => $label): ?>
                    <option value="<?php echo $val; ?>" <?php echo $car['fuel_type'] === $val ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group form-group-static">
                <label>Transmission</label>
                <select name="transmission">
                    <?php foreach (getTransmissionTypes() as $val => $label): ?>
                    <option value="<?php echo $val; ?>" <?php echo $car['transmission'] === $val ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group form-group-static">
                <label>Price Per Day (₹) *</label>
                <input type="number" name="price_per_day" value="<?php echo $car['price_per_day']; ?>" step="0.01" min="0" required>
            </div>
        </div>
        <div class="form-group form-group-static">
            <label>Description</label>
            <textarea name="description" rows="4" style="width:100%; padding:16px; background:var(--black-card); border:1px solid var(--gray-dark); border-radius:var(--radius); color:var(--white); font-family:var(--font-body); resize:vertical;"><?php echo sanitize($car['description']); ?></textarea>
        </div>
        <div class="form-group form-group-static">
            <label>Current Image</label>
            <img src="<?php echo getCarImageAdmin($car['image'], $car['brand'], $car['name']); ?>" alt="<?php echo sanitize($car['name']); ?>" class="img-preview" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800&h=500&fit=crop&auto=format';">
        </div>
        <div class="form-group form-group-static">
            <label>Replace Image</label>
            <input type="file" name="image" accept="image/*" style="color:var(--white-muted);">
        </div>
        <div class="form-row">
            <div class="form-group form-group-static">
                <label>Status</label>
                <select name="status">
                    <option value="active" <?php echo $car['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo $car['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            <div style="display:flex; flex-direction:column; gap:12px; padding-top:8px;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <input type="checkbox" name="featured" id="featured" style="width:auto; accent-color:var(--gold);" <?php echo $car['featured'] ? 'checked' : ''; ?>>
                    <label for="featured" style="color:var(--white-muted); font-size:0.9rem;">Featured Car</label>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <input type="checkbox" name="is_available" id="is_available" style="width:auto; accent-color:var(--gold);" <?php echo $car['is_available'] ? 'checked' : ''; ?>>
                    <label for="is_available" style="color:var(--white-muted); font-size:0.9rem;">Available for Booking</label>
                </div>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Car</button>
            <a href="cars.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'admin-footer.php'; ?>
