<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Tienda</h3>
  <a class="btn btn-outline-primary" href="<?= base_url("tienda/$microId/carrito") ?>">
    <i class="mdi mdi-cart"></i> Ver carrito
  </a>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="row">
  <?php foreach($productos as $p): ?>
    <div class="col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <h5><?= esc($p['nombre']) ?></h5>
          <p class="text-muted"><?= esc($p['descripcion'] ?? '') ?></p>
          <h6><?= number_format((float)$p['precio'], 2) ?> Bs</h6>

          <form method="post" action="<?= base_url("tienda/$microId/carrito/add") ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="producto_id" value="<?= (int)$p['id'] ?>">

            <div class="d-flex gap-2">
              <input type="number" class="form-control" name="cantidad" value="1" min="1" style="max-width:120px;">
              <button class="btn btn-primary" type="submit">Agregar</button>
            </div>
          </form>

        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?= $this->endSection() ?>