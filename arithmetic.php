<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Arithmetic Sequence</title>
    <link rel="stylesheet" href="css/cal.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-helper {
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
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
            <a href="homepage.php" class="btn btn-outline-primary me-2">Home</a>
            <a href="logout.php" class="btn btn-outline-danger">Logout</a>
        </div>
        </div>
    </nav>

<!-- Calculator -->
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 400px;">
        <h4 class="text-center mb-4">Arithmetic Sequence</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Operation</label>
                <select name="operation" class="form-select" id="operationSelect" required>
                    <option value="">-- Select Operation --</option>
                    <option value="cari_b">Cari beda (b)</option>
                    <option value="cari_Un">Cari suku ke-n (Un)</option>
                    <option value="cari_Sn">Jumlah suku ke-n (Sn)</option>
                    <option value="tentukan_Un">Tentukan suku ke-n jika diketahui suku pertama dan beda</option>
                </select>
            </div>

            <div class="mb-3" id="inputA">
                <label class="form-label">Suku pertama (a)</label>
                <input type="number" name="a" class="form-control">
            </div>

            <div class="mb-3" id="inputBOrSecond">
                <label class="form-label" id="labelBOrSecond">Suku kedua (U2) atau beda (b)</label>
                <input type="number" name="b_or_second" class="form-control">
                <div class="form-helper" id="helperBOrSecond"></div>
            </div>

            <div class="mb-3" id="inputN">
                <label class="form-label">Suku ke-n (n)</label>
                <input type="number" name="n" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100 calculate">Calculate</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $operation = $_POST['operation'];
            $a = $_POST['a'] ?? null;
            $n = $_POST['n'] ?? null;
            $b_or_second = $_POST['b_or_second'] ?? null;
            $result = "";

            switch ($operation) {
                case "cari_b":
                    $b = $b_or_second - $a;
                    $result = "Beda (b): " . $b;
                    break;
                case "cari_Un":
                case "tentukan_Un":
                    $b = $b_or_second;
                    $Un = $a + ($n - 1) * $b;
                    $result = "Suku ke-$n (Un): " . $Un;
                    break;
                case "cari_Sn":
                    $b = $b_or_second;
                    $Sn = ($n / 2) * (2 * $a + ($n - 1) * $b);
                    $result = "Jumlah $n suku pertama (Sn) : " . $Sn;
                    break;
            }

            echo "<div class='alert alert-info mt-4 text-center'><strong>Hasil:</strong> $result</div>";
        }
        ?>
    </div>
</div>
<footer>
        <p>Muhammad Fathar Al Arsy &#169; 2025, 221</p>
</footer>

<script>
    const operationSelect = document.getElementById('operationSelect');
    const inputA = document.getElementById('inputA');
    const inputBOrSecond = document.getElementById('inputBOrSecond');
    const inputN = document.getElementById('inputN');
    const labelBOrSecond = document.getElementById('labelBOrSecond');
    const helperBOrSecond = document.getElementById('helperBOrSecond');

    function updateInputs() {
        const op = operationSelect.value;

        // Reset visibility
        inputA.style.display = 'block';
        inputBOrSecond.style.display = 'block';
        inputN.style.display = 'block';

        if (op === "cari_b") {
            labelBOrSecond.innerText = "Suku kedua (U2)";
            helperBOrSecond.innerText = "Masukkan suku kedua, bukan beda";
            inputN.style.display = 'none';
        } else if (op === "cari_Un" || op === "tentukan_Un") {
            labelBOrSecond.innerText = "Beda (b)";
            helperBOrSecond.innerText = "Masukkan nilai beda (b)";
        } else if (op === "cari_Sn") {
            labelBOrSecond.innerText = "Beda (b)";
            helperBOrSecond.innerText = "Masukkan nilai beda (b)";
        } else {
            inputA.style.display = 'none';
            inputBOrSecond.style.display = 'none';
            inputN.style.display = 'none';
        }
    }

    operationSelect.addEventListener('change', updateInputs);
    window.onload = updateInputs;
</script>

</body>
</html>
