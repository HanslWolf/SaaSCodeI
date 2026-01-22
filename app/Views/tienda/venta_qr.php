<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex justify-content-between align-items-center">
  <h3 class="page-title mb-0">Pedido <?= esc($venta['codigo']) ?></h3>
  <span class="badge badge-info"><?= esc($venta['estado']) ?></span>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h5>Escanea para pagar</h5>

        <!-- QR SIMPLE (sin librería): usando api pública -->
        <!-- Si quieres QR 100% local te lo pongo en el Paso 7 -->
        <img
          src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?= urlencode($venta['qr_payload'] ?? '') ?>"
          alt="QR" />

        <div class="mt-3 text-muted" style="word-break: break-all;">
          <?= esc($venta['qr_payload'] ?? '') ?>
        </div>

        <div class="mt-3">
          <b>Total:</b> <?= number_format((float)$venta['total'],2) ?> Bs
        </div>

        <div class="mt-3">
          <a class="btn btn-outline-primary"
             href="<?= base_url('tienda/venta/'.$venta['id'].'/pdf/'.$venta['token']) ?>">
            Descargar comprobante (PDF)
          </a>
        </div>

      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h5>Detalle</h5>
        <ul class="list-group">
          <?php foreach($detalles as $d): ?>
            <li class="list-group-item d-flex justify-content-between">
              <div><?= esc($d['producto_nombre'] ?? '-') ?> x <?= (int)$d['cantidad'] ?></div>
              <div><?= number_format((float)$d['subtotal'],2) ?></div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
