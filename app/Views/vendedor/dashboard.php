<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Panel Vendedor</h3>
</div>

<div class="card">
  <div class="card-body">
    <h4>Bienvenido <?= esc(session()->get('user_name')) ?></h4>
    <p class="text-muted">Aquí irá el módulo de ventas (POS).</p>
  </div>
</div>

<?= $this->endSection() ?>
