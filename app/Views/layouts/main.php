<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'Gemar Tani') ?> | Gemar Tani</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon.png') ?>">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-[#FAF8F2] text-[#1A1D1B] min-h-screen">
    <header class="border-b border-[#E6E2D6]">
        <div class="w-full px-6 lg:px-10 h-20 flex items-center justify-between">
            <a href="<?= base_url() ?>">
                <img src="<?= base_url('assets/images/logo-gemar-tani.png') ?>" alt="Gemar Tani" class="h-11 w-auto">
            </a>
            <span class="text-sm text-gray-500">Kerangka CodeIgniter 4</span>
        </div>
    </header>

    <main class="px-6 lg:px-10 py-10">
        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>