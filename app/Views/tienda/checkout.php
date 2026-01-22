<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Checkout</h3>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= base_url("tienda/$microId/checkout") ?>">
      <?= csrf_field() ?>

      <div class="form-group">
        <label>Nombre *</label>
        <input class="form-control" name="nombre" required>
      </div>

      <div class="form-group">
        <label>Teléfono</label>
        <input class="form-control" name="telefono">
      </div>

      <div class="form-group">
        <label>Email</label>
        <input class="form-control" name="email" type="email">
      </div>

      <button type="submit" class="btn btn-primary">Crear pedido y generar QR</button>
      
      <a href="<?= base_url("tienda/$microId/carrito") ?>" class="btn btn-light">Volver</a>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
