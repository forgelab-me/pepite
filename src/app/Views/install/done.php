<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Installation complete — Pépite</title>
<link rel="stylesheet" href="<?= base_url('vendor/bootstrap/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
<?= view('layout/_theme') ?>
</head>
<body>
<main class="container py-5 text-center" style="max-width: 32rem;">
    <i aria-hidden="true" class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
    <h1 class="h3 mt-3">Pépite is installed</h1>
    <p class="text-body-secondary">The administrator account has been created. This installer is now locked.</p>
    <a class="btn btn-primary" href="<?= site_url('login') ?>">Log in</a>
</main>
</body>
</html>
