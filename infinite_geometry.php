<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Infinite Geometric Series</title>
    <link rel="stylesheet" href="css/cal.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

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
            <a href="homepage.php" class="btn btn-outline-primary me-2">Home</a>
            <a href="logout.php" class="btn btn-outline-danger">Logout</a>
        </div>
        </div>
    </nav>

    <!-- Calculator -->
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow p-4" style="width: 400px;">
            <h4 class="text-center mb-4">Infinite Geometric Series</h4>
            <form method="POST">
                <!-- Input for Suku Pertama (a) -->
                <div class="mb-3">
                    <label class="form-label">Suku Pertama (a)</label>
                    <input type="number" name="a" class="form-control" required>
                </div>

                <!-- Input for Rasio (r) -->
                <div class="mb-3">
                    <label class="form-label">Rasio (r)</label>
                    <input type="number" name="r_infinite" class="form-control" step="0.01" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 calculate">Calculate</button>
            </form>

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $a = $_POST['a'];
                $r_infinite = $_POST['r_infinite'];
                $result = '';

                if (abs($r_infinite) < 1) {
                    // Deret Geometri Tak Hingga (Sum Infinita)
                    $sum_infinite = $a / (1 - $r_infinite);
                    $result = "Jumlah Deret Geometri : " . $sum_infinite;
                } else {
                    $result = "Deret tersebut tidak konvergen (|r| harus kurang dari 1).";
                }

                echo "<div class='alert alert-info mt-4 text-center'><strong>Result: </strong> $result</div>";
            }
            ?>
        </div>
    </div>
<footer>
        <p>Muhammad Fathar Al Arsy &#169; 2025, 221</p>
</footer>
</body>
</html>
