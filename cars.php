<?php
$pageTitle = 'Our Fleet';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Fetch all active cars, featured first
$stmt = $pdo->query("SELECT * FROM cars WHERE status = 'active' ORDER BY featured DESC, created_at DESC");
$cars = $stmt->fetchAll();

// Car type display labels
$typeLabels = [
    'sedan'      => 'Sedan',
    'suv'        => 'SUV',
    'sports'     => 'Sports',
    'luxury'     => 'Luxury',
    'convertible'=> 'Convertible',
    'coupe'      => 'Coupe',
    'hatchback'  => 'Hatchback',
    'minivan'    => 'Minivan',
    'electric'   => 'Electric',
];
?>

<section class="page-wrapper">
    <div class="page-header">
        <div class="container">
            <span class="label" style="display:inline-block; color:var(--gold); font-size:0.85rem; font-weight:600; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Our Collection</span>
            <h1>Luxury <span class="text-gold">Fleet</span></h1>
            <p>Browse our hand-picked collection of the world's finest automobiles.</p>
        </div>
    </div>

    <div class="container">
        <!-- Results Count -->
        <p style="color:var(--gray); margin-bottom:30px; font-size:1.1rem;">
            <?php if (!empty($cars)): ?>
                Showing <strong style="color:var(--gold);"><?php echo count($cars); ?></strong> vehicle<?php echo count($cars) !== 1 ? 's' : ''; ?> in our fleet
            <?php else: ?>
                <span style="color:var(--gold);"><i class="fas fa-info-circle"></i> No vehicles available at the moment.</span>
            <?php endif; ?>
        </p>

        <!-- Car Grid -->
        <?php if (!empty($cars)): ?>
            <div class="car-grid">
                <?php foreach ($cars as $car): ?>
                <div class="car-card">
                    <div class="car-card-image">
                        <img src="<?php echo getCarImageByName($car['brand'], $car['name'], $car['image']); ?>"
                             alt="<?php echo sanitize($car['brand']); ?> <?php echo sanitize($car['name']); ?>"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800&h=500&fit=crop&auto=format';">
                        <span class="car-card-badge"><?php echo $typeLabels[$car['car_type']] ?? ucfirst($car['car_type']); ?></span>
                        <?php if ($car['featured']): ?>
                            <span style="position:absolute; top:16px; right:16px; padding:5px 10px; background:rgba(212,175,55,0.9); color:var(--black); border-radius:6px; font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px;"><i class="fas fa-star"></i> Featured</span>
                        <?php endif; ?>
                        <div class="car-card-hover-overlay">
                            <div class="hover-specs">
                                <div class="hover-spec-item"><i class="fas fa-car"></i> <span class="hover-spec-label">Type</span> <span class="hover-spec-value"><?php echo $typeLabels[$car['car_type']] ?? ucfirst($car['car_type']); ?></span></div>
                                <div class="hover-spec-item"><i class="fas fa-users"></i> <span class="hover-spec-label">Seats</span> <span class="hover-spec-value"><?php echo $car['seats']; ?></span></div>
                                <div class="hover-spec-item"><i class="fas fa-gas-pump"></i> <span class="hover-spec-label">Fuel</span> <span class="hover-spec-value"><?php echo ucfirst($car['fuel_type']); ?></span></div>
                                <div class="hover-spec-item"><i class="fas fa-cog"></i> <span class="hover-spec-label">Trans</span> <span class="hover-spec-value"><?php echo ucfirst($car['transmission']); ?></span></div>
                                <div class="hover-spec-item"><i class="fas fa-calendar"></i> <span class="hover-spec-label">Year</span> <span class="hover-spec-value"><?php echo $car['model_year']; ?></span></div>
                                <div class="hover-spec-item"><i class="fas fa-tag"></i> <span class="hover-spec-label">Rate</span> <span class="hover-spec-value"><?php echo formatCurrency($car['price_per_day']); ?>/day</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="car-card-body">
                        <div class="car-card-brand"><?php echo sanitize($car['brand']); ?></div>
                        <h3 class="car-card-name"><?php echo sanitize($car['name']); ?></h3>
                        <div class="car-card-specs">
                            <span class="car-card-spec"><i class="fas fa-gas-pump"></i> <?php echo ucfirst($car['fuel_type']); ?></span>
                            <span class="car-card-spec"><i class="fas fa-cog"></i> <?php echo ucfirst($car['transmission']); ?></span>
                            <span class="car-card-spec"><i class="fas fa-users"></i> <?php echo $car['seats']; ?> Seats</span>
                            <span class="car-card-spec"><i class="fas fa-calendar"></i> <?php echo $car['model_year']; ?></span>
                        </div>
                        <div class="car-card-footer">
                            <div class="car-card-price">
                                <?php echo formatCurrency($car['price_per_day']); ?> <small>/day</small>
                            </div>
                            <a href="car-details.php?id=<?php echo $car['id']; ?>" class="btn-card">View Details</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- No Results — show clear CTA, never blank -->
            <div style="text-align:center; padding:80px 24px;">
                <div style="width:80px; height:80px; border-radius:50%; background:rgba(212,175,55,0.1); border:2px solid rgba(212,175,55,0.3); display:flex; align-items:center; justify-content:center; margin:0 auto 24px;">
                    <i class="fas fa-car-side" style="font-size:2rem; color:var(--gold);"></i>
                </div>
                <h3 style="font-family:var(--font-heading); font-size:1.5rem; margin-bottom:12px;">No Matching Vehicles</h3>
                <p style="color:var(--gray); margin-bottom:28px; max-width:500px; margin-left:auto; margin-right:auto;">
                    We couldn't find any vehicles matching your selected filters.<br>
                    Try adjusting or clearing your filters to see our full fleet.
                </p>
                <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
                    <a href="cars.php" class="btn btn-primary"><i class="fas fa-th"></i> View All Vehicles</a>
                    <a href="javascript:history.back()" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Go Back</a>
                </div>
            </div>
        <?php endif; ?>

        <div style="height:80px;"></div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
