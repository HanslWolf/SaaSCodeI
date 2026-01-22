<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Pago por QR</h3>
  <a class="btn btn-outline-secondary" href="<?= site_url('tienda') ?>">
    <i class="mdi mdi-store"></i> Volver a tienda
  </a>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="row">
  <div class="col-md-6">

    <div class="card mb-3">
      <div class="card-body">
        <h5 class="mb-2">Venta #<?= (int)$venta['id'] ?></h5>
        <p class="mb-1"><b>Total:</b> <?= number_format((float)$venta['total'], 2) ?> Bs</p>
        <p class="mb-1"><b>Estado:</b> <?= esc($venta['estado']) ?></p>
        <p class="text-muted mb-0">QR simulado (payload).</p>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h6>Payload QR (simulado)</h6>
        <textarea class="form-control" rows="4" readonly><?= esc($payload) ?></textarea>

        <div class="mt-3">
          <?php if ($venta['estado'] === 'pendiente_pago'): ?>
            <form method="post" action="<?= site_url('pago/'.(int)$venta['id'].'/confirmar') ?>">
              <?= csrf_field() ?>
              <button class="btn btn-primary" type="submit">
                <i class="mdi mdi-check"></i> Confirmar pago (demo)
              </button>
            </form>
          <?php else: ?>
            <a class="btn btn-success" href="<?= site_url('venta/'.(int)$venta['id'].'/pdf') ?>">
              <i class="mdi mdi-file-pdf-box"></i> Ver comprobante
            </a>
          <?php endif; ?>
        </div>

      </div>
    </div>

  </div>

  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h6>Instrucciones</h6>
        <ol class="mb-0">
          <li>Escanea el QR (simulado).</li>
          <li>Paga en tu app bancaria.</li>
          <li>Confirma pago para descontar stock.</li>
          <li>Se genera el comprobante PDF.</li>
          <li>El propietario valida entrega.</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
