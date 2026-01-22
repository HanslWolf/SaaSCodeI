<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex justify-content-between align-items-center">
  <h3 class="page-title mb-0">Carrito</h3>
  <a href="<?= base_url("tienda/$microId") ?>" class="btn btn-light">Seguir comprando</a>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <?php if (empty($cart)): ?>
      <div class="text-muted">Tu carrito está vacío.</div>
    <?php else: ?>

      <form method="post" action="<?= base_url("tienda/$microId/carrito/update") ?>">
        <?= csrf_field() ?>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Producto</th>
                <th style="width:110px;">Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($cart as $it): ?>
                <tr>
                  <td><?= esc($it['nombre']) ?></td>
                  <td>
                    <input type="number" min="1"
                      name="cantidad[<?= (int)$it['id'] ?>]"
                      value="<?= (int)$it['cantidad'] ?>"
                      class="form-control">
                  </td>
                  <td><?= number_format((float)$it['precio'],2) ?></td>
                  <td><?= number_format((float)$it['precio']*(int)$it['cantidad'],2) ?></td>
                  <td>
                    <form method="post" action="<?= base_url("tienda/$microId/carrito/remove") ?>">
                      <?= csrf_field() ?>
                      <input type="hidden" name="producto_id" value="<?= (int)$it['id'] ?>">
                      <button class="btn btn-sm btn-danger">Quitar</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
          <div class="h5 mb-0">Total: <?= number_format((float)$total,2) ?> Bs</div>
          <div>
            <button class="btn btn-outline-primary">Actualizar</button>
            <a class="btn btn-success" href="<?= base_url("tienda/$microId/checkout") ?>">Continuar</a>
          </div>
        </div>

      </form>

    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
