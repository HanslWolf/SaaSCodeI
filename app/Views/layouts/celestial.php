<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Panel') ?></title>

  <!-- CSS Celestial -->
  <link rel="stylesheet" href="<?= base_url('celestial/vendors/mdi/css/materialdesignicons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('celestial/vendors/css/vendor.bundle.base.css') ?>">
  <link rel="stylesheet" href="<?= base_url('celestial/css/vertical-layout-light/style.css') ?>">
</head>

<body>
<div class="container-scroller">

  <?= $this->include('partials/celestial/navbar') ?>

  <div class="container-fluid page-body-wrapper">

    <?= $this->include('partials/celestial/sidebar') ?>

    <div class="main-panel">
      <div class="content-wrapper">
        <?= $this->renderSection('content') ?>
      </div>

      <?= $this->include('partials/celestial/footer') ?>
    </div>

  </div>
</div>

<!-- JS Celestial -->
<script src="<?= base_url('celestial/vendors/js/vendor.bundle.base.js') ?>"></script>
<script src="<?= base_url('celestial/js/off-canvas.js') ?>"></script>
<script src="<?= base_url('celestial/js/hoverable-collapse.js') ?>"></script>
<script src="<?= base_url('celestial/js/template.js') ?>"></script>
</body>
</html>
