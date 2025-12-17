<?php
// =============================
// Panggil API Bank Negara
// =============================
$url = "https://api.bnm.gov.my/public/base-rate";

$context = stream_context_create([
    "http" => [
        "method" => "GET",
        "header" => "Accept: application/vnd.BNM.API.v1+json",
        "timeout" => 10
    ]
]);

$response = @file_get_contents($url, false, $context);
if ($response === false) {
    die("<h2 style='text-align:center;color:red;'>Gagal mendapatkan data API BNM</h2>");
}

$data = json_decode($response, true);

// =============================
// Senarai Bank & Logo
// =============================
$targetBanks = [
    "Malayan Banking Berhad",
    "Maybank Islamic Berhad",
    "CIMB Bank Berhad",
    "Bank Simpanan Nasional"
];

$logos = [
    "Malayan Banking Berhad" => "image/maybank.png",
    "Maybank Islamic Berhad" => "image/maybank.png",
    "CIMB Bank Berhad" => "image/cimb.png",
    "Bank Simpanan Nasional" => "image/bsn.png"
];

// =============================
// Proses Data
// =============================
$banks = [];
foreach ($data['data'] as $bank) {
    if (in_array($bank['bank_name'], $targetBanks)) {
        $banks[] = [
            "name" => $bank['bank_name'],
            "br"   => number_format($bank['base_rate'], 2) . "%",
            "blr"  => number_format(
                        $bank['base_lending_rate'] ?? $bank['base_financing_rate'],
                        2
                    ) . "%",
            "ielr" => number_format($bank['indicative_eff_lending_rate'], 2) . "%",
            "logo" => $logos[$bank['bank_name']] ?? ""
        ];
    }
}

$effectiveDate = date("d M Y", strtotime($data['meta']['effective_date']));
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kadar Pinjaman Perumahan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS ASING -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <h1>Dashboard Kadar Pinjaman Perumahan</h1>
    <p>Data Rasmi Bank Negara Malaysia · Dikemaskini pada <strong><?= $effectiveDate ?></strong></p>
</header>

<main class="grid">
<?php foreach ($banks as $b): ?>
    <div class="card">
        <div class="bank-header">
            <?php if ($b['logo']): ?>
                <img src="<?= $b['logo'] ?>" alt="<?= $b['name'] ?>">
            <?php endif; ?>
            <h2><?= $b['name'] ?></h2>
        </div>

        <div class="rate">
            <span>Base Rate (BR)</span>
            <strong><?= $b['br'] ?></strong>
        </div>

        <div class="rate">
            <span>Base Lending / Financing Rate</span>
            <strong><?= $b['blr'] ?></strong>
        </div>

        <div class="rate">
            <span>Indicative Effective Lending Rate</span>
            <strong><?= $b['ielr'] ?></strong>
        </div>
    </div>
<?php endforeach; ?>
</main>

<footer class="footer">
    © <?= date('Y') ?> Sistem Paparan Kadar Pinjaman · Tugasan Amali API
</footer>

</body>
</html>
