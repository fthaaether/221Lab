<?php
session_start();
include("connect.php");

$userName = '';
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if ($row = mysqli_fetch_assoc($query)) {
        $userName = htmlspecialchars($row['firstName'] . ' ' . $row['lastName']);
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/homepage.css">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid px-4">
            <span class="navbar-brand fw-bold">
                <span id="dua">
                    221
                </span>
                <span id="LAB">
                    Lab
                </span>
                <!-- <?php echo $userName; ?> -->
        </span>
            <div class="ms-auto">
                <a href="logout.php" class="btn btn-outline-danger">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Section -->
    <div class="container py-5 justify-content-center align-items-center">
        <div class="row g-4 justify-content-center">
            <!-- Card 1 -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Arithmetic</h5>
                        <p class="card-text"><i class="fa-solid fa-calculator"></i> Calculate Arithmetic</p>
                        <a href="arithmetic.php" class="btn btn-primary">Aritmethic Calculator</a>
                    </div>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Geometric</h5>
                        <p class="card-text"><i class="fa-solid fa-calculator"></i> Calculate Geometry</p>
                        <a href="geometry.php" class="btn btn-primary">Geometry Calculator</a>
                    </div>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Infinite Geometric Series</h5>
                        <p class="card-text"><i class="fa-solid fa-calculator"></i> Calculate Infinite Geometry</p>
                        <a href="infinite_geometry.php" class="btn btn-primary">Infinite Geometry Calculator</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer>
        <p>Muhammad Fathar Al Arsy &#169; 2025, 221</p>
    </footer>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>