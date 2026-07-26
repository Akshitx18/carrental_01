<?php
$pageTitle = 'Add Car';
require_once 'admin-header.php';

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
    $image = 'default-car.jpg';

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

    $stmt = $pdo->prepare("INSERT INTO cars (name, brand, model_year, car_type, seats, fuel_type, transmission, price_per_day, description, image, featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $brand, $model_year, $car_type, $seats, $fuel_type, $transmission, $price_per_day, $description, $image, $featured, $status]);

    setFlash('success', 'Car added successfully!');
    header('Location: cars.php');
    exit;
}
?>

<div class="admin-header">
    <h1>Add New Car</h1>
    <a href="cars.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="form-card">
    <h3><i class="fas fa-plus-circle text-gold"></i> Car Details</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group form-group-static">
                <label>Car Name *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group form-group-static">
                <label>Brand *</label>
                <input type="text" name="brand" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group form-group-static">
                <label>Model Year</label>
                <input type="number" name="model_year" value="<?php echo date('Y'); ?>" min="2000" max="2030">
            </div>
            <div class="form-group form-group-static">
                <label>Car Type</label>
                <select name="car_type">
                    <?php foreach (getCarTypes() as $val => $label): ?>
                    <option value="<?php echo $val; ?>" <?php echo $val === 'luxury' ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group form-group-static">
                <label>Seats</label>
                <input type="number" name="seats" value="4" min="1" max="10">
            </div>
            <div class="form-group form-group-static">
                <label>Fuel Type</label>
                <select name="fuel_type">
                    <?php foreach (getFuelTypes() as $val => $label): ?>
                    <option value="<?php echo $val; ?>" <?php echo $val === 'petrol' ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group form-group-static">
                <label>Transmission</label>
                <select name="transmission">
                    <?php foreach (getTransmissionTypes() as $val => $label): ?>
                    <option value="<?php echo $val; ?>" <?php echo $val === 'automatic' ? 'selected' : ''; ?>><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group form-group-static">
                <label>Price Per Day (₹) *</label>
                <input type="number" name="price_per_day" step="0.01" min="0" required>
            </div>
        </div>
        <div class="form-group form-group-static">
            <label>Description</label>
            <textarea name="description" rows="4" style="width:100%; padding:16px; background:var(--black-card); border:1px solid var(--gray-dark); border-radius:var(--radius); color:var(--white); font-family:var(--font-body); resize:vertical;"></textarea>
        </div>
        <div class="form-group form-group-static">
            <label>Car Image</label>
            <input type="file" name="image" accept="image/*" style="color:var(--white-muted);">
        </div>
        <div class="form-row">
            <div class="form-group form-group-static">
                <label>Status</label>
                <select name="status">
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="form-group form-group-static" style="display:flex; align-items:center; gap:10px; padding-top:28px;">
                <input type="checkbox" name="featured" id="featured" style="width:auto; accent-color:var(--gold);">
                <label for="featured" style="position:static; padding:0; background:transparent; color:var(--white-muted);">Featured Car</label>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Car</button>
            <a href="cars.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'admin-footer.php'; ?>
