<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0"><?= esc($p['nombre']) ?></h3>
  <a class="btn btn-outline-secondary" href="<?= site_url('tienda') ?>">
    <i class="mdi mdi-arrow-left"></i> Volver
  </a>
</div>

<div class="card">
  <div class="card-body">
    <p class="text-muted"><?= esc($p['descripcion'] ?? '') ?></p>
    <h4><?= number_format((float)$p['precio'], 2) ?> Bs</h4>

    <form method="post" action="<?= site_url('carrito/add') ?>" class="mt-3">
      <?= csrf_field() ?>
      <input type="hidden" name="producto_id" value="<?= (int)$p['id'] ?>">

      <div class="d-flex gap-2">
        <input type="number" class="form-control" name="cantidad" value="1" min="1" style="max-width:120px;">
        <button class="btn btn-primary" type="submit">
          <i class="mdi mdi-cart"></i> Agregar al carrito
        </button>
      </div>
    </form>

  </div>
</div>

<?= $this->endSection() ?>
