<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Ajuste de inventario</h3>
  <a href="<?= base_url('microempresa/inventario') ?>" class="btn btn-secondary">Volver</a>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <h4 class="card-title mb-3"><?= esc($producto['nombre']) ?></h4>
    <p class="text-muted mb-4">
      Stock actual: <b><?= (int)($producto['stock'] ?? 0) ?></b>
      | Stock mínimo: <b><?= (int)($producto['stock_minimo'] ?? 0) ?></b>
    </p>

    <form method="post" action="<?= base_url('microempresa/inventario/'.$producto['id'].'/ajuste') ?>">
      <?= csrf_field() ?>

      <div class="form-group">
        <label>Cantidad (usa negativo para salida)</label>
        <input type="number" class="form-control" name="cantidad" value="1" required>
        <small class="text-muted">Ej: 10 (entrada) / -3 (salida)</small>
      </div>

      <div class="form-group">
        <label>Motivo</label>
        <input class="form-control" name="motivo" placeholder="Ej: Inventario físico / Merma / Ajuste por error">
      </div>

      <button class="btn btn-primary" type="submit">
        <i class="mdi mdi-content-save"></i> Guardar ajuste
      </button>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
