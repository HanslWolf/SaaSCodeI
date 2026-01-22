<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<?php
  // ✅ Defaults seguros para evitar "Undefined array key"
  $empresa = $empresa ?? [];

  $monedaActual = $empresa['moneda'] ?? 'BOB';
  $impuestoNombre = $empresa['impuesto_nombre'] ?? 'IVA';
  $impuestoPorcentaje = $empresa['impuesto_porcentaje'] ?? 0;

  // ✅ Horario seguro (si viene null o JSON inválido)
  $horario = [];
  if (!empty($empresa['horario'])) {
    $tmp = json_decode($empresa['horario'], true);
    if (is_array($tmp)) $horario = $tmp;
  }

  // valores default por día
  $defaultDay = ['active'=>0,'open'=>'08:00','close'=>'18:00'];
?>

<div class="page-header">
  <h3 class="page-title">Configuración de Microempresa</h3>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card mb-4">
  <div class="card-body">
    <h4 class="card-title">Datos generales</h4>

    <form method="post" action="<?= base_url('microempresa/config') ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="row">
        <div class="col-md-6 form-group">
          <label>Nombre</label>
          <input class="form-control" name="nombre" value="<?= esc($empresa['nombre'] ?? '') ?>" required>
        </div>

        <div class="col-md-6 form-group">
          <label>NIT</label>
          <input class="form-control" name="nit" value="<?= esc($empresa['nit'] ?? '') ?>" required>
        </div>

        <div class="col-md-6 form-group">
          <label>Dirección</label>
          <input class="form-control" name="direccion" value="<?= esc($empresa['direccion'] ?? '') ?>">
        </div>

        <div class="col-md-6 form-group">
          <label>Teléfono</label>
          <input class="form-control" name="telefono" value="<?= esc($empresa['telefono'] ?? '') ?>">
        </div>
      </div>

      <hr>

      <h4 class="card-title">Moneda e impuestos</h4>

      <div class="row">
        <div class="col-md-4 form-group">
          <label>Moneda</label>
          <select name="moneda" class="form-control">
            <?php
              $monedas = ['BOB'=>'Boliviano (BOB)','USD'=>'Dólar (USD)','EUR'=>'Euro (EUR)'];
              foreach($monedas as $k=>$v):
            ?>
              <option value="<?= esc($k) ?>" <?= ($monedaActual === $k ? 'selected' : '') ?>>
                <?= esc($v) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4 form-group">
          <label>Nombre impuesto</label>
          <input class="form-control" name="impuesto_nombre" value="<?= esc($impuestoNombre) ?>">
        </div>

        <div class="col-md-4 form-group">
          <label>Porcentaje (%)</label>
          <input type="number" step="0.01" class="form-control" name="impuesto_porcentaje"
                 value="<?= esc($impuestoPorcentaje) ?>">
        </div>
      </div>

      <hr>

      <h4 class="card-title">Logo</h4>
      <div class="row">
        <div class="col-md-6 form-group">
          <input type="file" name="logo" class="form-control">
          <small class="text-muted">JPG/PNG. Se guardará en /public/uploads/logos</small>
        </div>

        <div class="col-md-6 form-group">
          <?php if (!empty($empresa['logo'])): ?>
            <img src="<?= base_url('uploads/logos/'.$empresa['logo']) ?>" style="max-height:60px;">
          <?php else: ?>
            <span class="text-muted">Sin logo</span>
          <?php endif; ?>
        </div>
      </div>

      <hr>

      <h4 class="card-title">Horario de atención</h4>

      <div class="table-responsive">
        <table class="table">
          <thead>
          <tr>
            <th>Día</th>
            <th>Activo</th>
            <th>Apertura</th>
            <th>Cierre</th>
          </tr>
          </thead>
          <tbody>

          <?php
          $dias = [
            'lun' => 'Lunes', 'mar' => 'Martes', 'mie' => 'Miércoles',
            'jue' => 'Jueves', 'vie' => 'Viernes', 'sab' => 'Sábado', 'dom' => 'Domingo'
          ];

          foreach($dias as $k=>$nombre):
            $d = $horario[$k] ?? $defaultDay;
          ?>
            <tr>
              <td><?= esc($nombre) ?></td>
              <td>
                <input type="checkbox" name="<?= esc($k) ?>_active" value="1" <?= ((int)($d['active'] ?? 0) === 1 ? 'checked' : '') ?>>
              </td>
              <td>
                <input type="time" name="<?= esc($k) ?>_open" value="<?= esc($d['open'] ?? '08:00') ?>" class="form-control">
              </td>
              <td>
                <input type="time" name="<?= esc($k) ?>_close" value="<?= esc($d['close'] ?? '18:00') ?>" class="form-control">
              </td>
            </tr>
          <?php endforeach; ?>

          </tbody>
        </table>
      </div>

      <div class="mt-4">
        <button class="btn btn-primary" type="submit">
          <i class="mdi mdi-content-save"></i> Guardar cambios
        </button>
      </div>

    </form>
  </div>
</div>

<?= $this->endSection() ?>
