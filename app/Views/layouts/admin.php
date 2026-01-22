<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Panel') ?></title>

  <!-- AdminCelestial CSS -->
  <link rel="stylesheet" href="<?= base_url('AdminCelestial/vendors/mdi/css/materialdesignicons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('AdminCelestial/vendors/css/vendor.bundle.base.css') ?>">
  <link rel="stylesheet" href="<?= base_url('AdminCelestial/css/style.css') ?>">
</head>

<body>
<div class="container-scroller">

  <?= $this->include('partials/navbar') ?>

  <div class="container-fluid page-body-wrapper">

    <?= $this->include('partials/sidebar') ?>

    <div class="main-panel">
      <div class="content-wrapper">
        <?= $this->renderSection('content') ?>
      </div>

      <?= $this->include('partials/footer') ?>
    </div>
  </div>
</div>

<!-- AdminCelestial JS -->
<script src="<?= base_url('AdminCelestial/vendors/js/vendor.bundle.base.js') ?>"></script>
<script src="<?= base_url('AdminCelestial/js/off-canvas.js') ?>"></script>
<script src="<?= base_url('AdminCelestial/js/hoverable-collapse.js') ?>"></script>
<script src="<?= base_url('AdminCelestial/js/template.js') ?>"></script>
</body>
</html>
