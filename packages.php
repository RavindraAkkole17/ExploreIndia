<?php
// Database connection
$pdo = new PDO("mysql:host=localhost;dbname=users_db", "root", ""); // Adjust credentials

// Fetch places with associated packages
$stmt = $pdo->prepare("
    SELECT p.id AS place_id, p.name AS place_name, p.description AS place_description, p.image_url AS place_image,
           pk.id AS package_id, pk.package_name, pk.cost, pk.details
    FROM places p
    LEFT JOIN packages pk ON p.id = pk.place_id
    ORDER BY p.name, pk.package_name
");
$stmt->execute();
$places = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group packages by place
$grouped_places = [];
foreach ($places as $row) {
    $grouped_places[$row['place_id']]['place_name'] = $row['place_name'];
    $grouped_places[$row['place_id']]['place_description'] = $row['place_description'];
    $grouped_places[$row['place_id']]['place_image'] = $row['place_image'];
    $grouped_places[$row['place_id']]['packages'][] = [
        'package_name' => $row['package_name'],
        'cost' => $row['cost'],
        'details' => $row['details'],
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tourist Packages</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
    background-image: url('img/p5.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

            .package-card { transition: transform 0.3s ease-in-out; }
            .package-card:hover { transform: scale(1.05); }
            .place-img { height: 200px; object-fit: cover; }
        </style>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    </head>
    <body>

    <!-- Navbar (Optional) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" style="padding-left : 10px; font-weight: bold;"href="#">Tourism Packages</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php" style = "color:white; font-weight: bold;">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active"  href="Pages-inside/About.html" style = "color:white; font-weight: bold;">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active"  href="login.php" style = "color:white; font-weight: bold;">Log Out</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <h2 class="text-center mb-5" style = "color:white; font-weight: bold;">Explore Our Tourist Packages</h2>
        
        <div class="row">
            <?php foreach ($grouped_places as $place): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($place['place_image']); ?>" alt="<?php echo htmlspecialchars($place['place_name']); ?>" class="card-img-top place-img">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($place['place_name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($place['place_description']); ?></p>

                            <h6>Available Packages:</h6>
                            <ul class="list-unstyled">
                                <?php foreach ($place['packages'] as $package): ?>
                                    <li class="package-card mb-3">
                                        <div class="card p-3">
                                            <h6 class="card-title"><?php echo htmlspecialchars($package['package_name']); ?></h6>
                                            <p class="card-text"><?php echo htmlspecialchars($package['details']); ?></p>
                                            <p><strong>Cost: Rs.<?php echo number_format($package['cost'], 2); ?></strong></p>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Footer (Optional) -->
    <footer class="bg-dark text-white py-3 text-center">
        <p>&copy; 2024 Explore India. All rights reserved.</p>
    </footer>
    </body>
</html>
