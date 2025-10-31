<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Geometry Sequence</title>
    <link rel="stylesheet" href="css/cal.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
    function toggleInputs() {
        // Hide all fields first
        document.getElementById('a-section').style.display = 'none';
        document.getElementById('r-section').style.display = 'none';
        document.getElementById('Un-section').style.display = 'none';
        document.getElementById('Sn-section').style.display = 'none';

        var operation = document.getElementById("operation").value;

        // Always show suku pertama (a) for any operation except empty
        if (operation !== "") {
            document.getElementById('a-section').style.display = 'block';
        }

        if (operation === "r") {
            document.getElementById('r-section').style.display = 'block';
        } else if (operation === "Un") {
            document.getElementById('Un-section').style.display = 'block';
        } else if (operation === "Sn") {
            document.getElementById('Sn-section').style.display = 'block';
        }
    }

    // Ensure correct inputs are shown if the form was submitted
    window.onload = toggleInputs;
</script>

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid px-4">
            <span class="navbar-brand fw-bold">
                <span id="dua">221</span>
                <span id="LAB">Lab</span>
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
            <h4 class="text-center mb-4">Geometric Sequence</h4>
            <form method="POST">
                <!-- Operasi Dropdown -->
                <div class="mb-3">
                    <label class="form-label">Operation</label>
                    <select id="operation" name="operation" class="form-select" onchange="toggleInputs()" required>
                        <option value="" disabled selected>-- Select Operation --</option>
                        <option value="r">Cari rasio (r)</option>
                        <option value="Un">Cari suku ke-n (Un)</option>
                        <option value="Sn">Jumlah suku ke-n (Sn)</option>
                    </select>
                </div>

                <!-- Input for "Suku Pertama (a)" -->
                <div id="a-section" class="mb-3" style="display:none;">
                    <label class="form-label">Suku Pertama (a)</label>
                    <input type="number" name="a" class="form-control">
                </div>

                <!-- Input for "Cari rasio (r)" -->
                <div id="r-section" class="mb-3" style="display:none;">
                    <label class="form-label">Suku Kedua (U2)</label>
                    <input type="number" name="U2" class="form-control">
                </div>

                <!-- Input for "Cari suku ke-n (Un)" -->
                <div id="Un-section" class="mb-3" style="display:none;">
                    <label class="form-label">Rasio (r)</label>
                    <input type="number" name="r" class="form-control">
                    <label class="form-label">Suku ke-n yang ingin dicari (n)</label>
                    <input type="number" name="n" class="form-control">
                </div>

                <!-- Input for "Jumlah suku ke-n (Sn)" -->
                <div id="Sn-section" class="mb-3" style="display:none;">
                    <label class="form-label">Rasio (r)</label>
                    <input type="number" name="r" class="form-control">
                    <label class="form-label">Suku ke-n yang ingin dicari (n)</label>
                    <input type="number" name="n" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary w-100 calculate">Hitung</button>
            </form>

            <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $operation = $_POST['operation'];
    $result = '';

    // Sanitize and validate input
    $a = isset($_POST['a']) && is_numeric($_POST['a']) ? floatval($_POST['a']) : null;
    $r = isset($_POST['r']) && is_numeric($_POST['r']) ? floatval($_POST['r']) : null;
    $n = isset($_POST['n']) && is_numeric($_POST['n']) ? intval($_POST['n']) : null;
    $U2 = isset($_POST['U2']) && is_numeric($_POST['U2']) ? floatval($_POST['U2']) : null;

    if ($operation == "r") {
        if (!is_null($a) && !is_null($U2)) {
            if ($a == 0) {
                $result = "Suku pertama (a) tidak boleh 0 untuk mencari rasio.";
            } else {
                $result = "Rasio (r): " . ($U2 / $a);
            }
        } else {
            $result = "Pastikan suku pertama dan suku kedua diisi.";
        }
    } elseif ($operation == "Un") {
        if (!is_null($a) && !is_null($r) && !is_null($n)) {
            if ($n <= 0) {
                $result = "Nilai n harus lebih besar dari 0.";
            } else {
                $Un = $a * pow($r, $n - 1);
                $result = "Suku ke-$n (Un): " . $Un;
            }
        } else {
            $result = "Pastikan semua input (a, r, dan n) telah diisi dengan benar.";
        }
    } elseif ($operation == "Sn") {
        if (!is_null($a) && !is_null($r) && !is_null($n)) {
            if ($n <= 0) {
                $result = "Nilai n harus lebih besar dari 0.";
            } else {
                if ($r == 1) {
                    $Sn = $a * $n;
                } else {
                    $Sn = $a * (1 - pow($r, $n)) / (1 - $r);
                }
                $result = "Jumlah suku ke-$n (Sn): " . $Sn;
            }
        } else {
            $result = "Pastikan semua input (a, r, dan n) telah diisi dengan benar.";
        }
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
