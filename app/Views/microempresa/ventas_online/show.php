<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <div>
    <h3 class="page-title mb-0">Venta <?= esc($venta['codigo']) ?></h3>
    <small class="text-muted">ID: <?= (int)$venta['id'] ?></small>
  </div>

  <a href="<?= base_url('microempresa/ventas-online') ?>" class="btn btn-light">Volver</a>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="row">
  <div class="col-md-7">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Detalle</h5>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Producto</th>
                <th>Cant.</th>
                <th>Precio</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($detalles as $d): ?>
                <tr>
                  <td><?= esc($d['producto_nombre'] ?? '-') ?></td>
                  <td><?= (int)$d['cantidad'] ?></td>
                  <td><?= number_format((float)$d['precio'],2) ?></td>
                  <td><?= number_format((float)$d['subtotal'],2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-end">
          <div class="h5 mb-0">TOTAL: <?= number_format((float)$venta['total'],2) ?> Bs</div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-5">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Estado</h5>

        <?php
          $estado = $venta['estado'] ?? 'pendiente_pago';
          $badge = 'badge-secondary';
          if ($estado === 'pendiente_pago') $badge = 'badge-warning';
          if ($estado === 'pagado') $badge = 'badge-info';
          if ($estado === 'entregado') $badge = 'badge-success';
          if ($estado === 'cancelado') $badge = 'badge-danger';
        ?>
        <span class="badge <?= $badge ?>"><?= esc($estado) ?></span>

        <div class="mt-3">
          <b>Fecha:</b> <?= esc($venta['created_at'] ?? '-') ?>
        </div>

        <div class="mt-4">

          <!-- ✅ MARCAR PAGADO (descuenta stock automático) -->
          <?php if ($estado === 'pendiente_pago'): ?>
            <form method="post" action="<?= base_url('microempresa/ventas-online/'.$venta['id'].'/pagar') ?>">
              <?= csrf_field() ?>
              <button class="btn btn-info btn-block"
                      onclick="return confirm('¿Confirmar pago? Esto descontará stock.')">
                <i class="mdi mdi-cash"></i> Marcar PAGADO (descuenta stock)
              </button>
            </form>

            <form class="mt-2" method="post" action="<?= base_url('microempresa/ventas-online/'.$venta['id'].'/cancelar') ?>">
              <?= csrf_field() ?>
              <button class="btn btn-danger btn-block"
                      onclick="return confirm('¿Cancelar venta?')">
                <i class="mdi mdi-close"></i> Cancelar
              </button>
            </form>
          <?php endif; ?>

          <!-- ✅ MARCAR ENTREGADO -->
          <?php if ($estado === 'pagado'): ?>
            <form method="post" action="<?= base_url('microempresa/ventas-online/'.$venta['id'].'/entregar') ?>">
              <?= csrf_field() ?>
              <button class="btn btn-success btn-block"
                      onclick="return confirm('¿Marcar como ENTREGADO?')">
                <i class="mdi mdi-truck-check"></i> Marcar ENTREGADO
              </button>
            </form>
          <?php endif; ?>

          <!-- PDF (usa el token guardado) -->
          <div class="mt-3">
            <a class="btn btn-outline-primary btn-block"
               target="_blank"
               href="<?= base_url('tienda/venta/'.$venta['id'].'/pdf/'.$venta['token']) ?>">
              <i class="mdi mdi-file-pdf"></i> Descargar PDF comprobante
            </a>
          </div>

        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5>QR (del cliente)</h5>
        <img
          src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?= urlencode($venta['qr_payload'] ?? '') ?>"
          alt="QR" />
        <div class="mt-2 text-muted" style="word-break: break-all;">
          <?= esc($venta['qr_payload'] ?? '') ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
