<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Nueva compra</h3>
  <a href="<?= base_url('microempresa/compras') ?>" class="btn btn-light">
    <i class="mdi mdi-arrow-left"></i> Volver
  </a>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card mb-4">
  <div class="card-body">

    <form method="post" action="<?= base_url('microempresa/compras') ?>">
      <?= csrf_field() ?>

      <div class="row">
        <div class="col-md-6 form-group">
          <label>Proveedor *</label>
          <select class="form-control" name="proveedor_id" required>
            <option value="">-- Selecciona --</option>
            <?php foreach($proveedores as $p): ?>
              <option value="<?= $p['id'] ?>" <?= old('proveedor_id') == $p['id'] ? 'selected' : '' ?>>
                <?= esc($p['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3 form-group">
          <label>Fecha</label>
          <input type="date" class="form-control" name="fecha" value="<?= old('fecha') ?: date('Y-m-d') ?>">
        </div>

        <div class="col-md-3 form-group">
          <label>Estado</label>
          <input type="text" class="form-control" value="confirmado" disabled>
        </div>

        <div class="col-md-12 form-group">
          <label>Notas</label>
          <textarea class="form-control" name="notas" rows="2"><?= old('notas') ?></textarea>
        </div>
      </div>

      <hr>

      <h4 class="card-title">Detalle</h4>

      <div class="table-responsive">
        <table class="table" id="tabla-detalle">
          <thead>
            <tr>
              <th style="min-width:260px;">Producto</th>
              <th style="width:120px;">Cantidad</th>
              <th style="width:140px;">Precio compra</th>
              <th style="width:120px;">Acción</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <select class="form-control" name="producto_id[]">
                  <option value="">-- Selecciona --</option>
                  <?php foreach($productos as $pr): ?>
                    <option value="<?= $pr['id'] ?>"><?= esc($pr['nombre']) ?></option>
                  <?php endforeach; ?>
                </select>
              </td>
              <td><input type="number" class="form-control" name="cantidad[]" min="1" value="1"></td>
              <td><input type="number" step="0.01" class="form-control" name="precio[]" min="0" value="0"></td>
              <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Quitar</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <button type="button" class="btn btn-outline-primary mt-2" onclick="addRow()">
        <i class="mdi mdi-plus"></i> Agregar producto
      </button>

      <div class="mt-4">
        <button class="btn btn-primary" type="submit">
          <i class="mdi mdi-content-save"></i> Guardar compra
        </button>
      </div>

    </form>

  </div>
</div>

<script>
function addRow() {
  const tbody = document.querySelector('#tabla-detalle tbody');
  const tr = tbody.querySelector('tr').cloneNode(true);

  // reset values
  tr.querySelectorAll('select, input').forEach(el => {
    if (el.tagName.toLowerCase() === 'select') el.value = '';
    else if (el.name.includes('cantidad')) el.value = 1;
    else el.value = 0;
  });

  tbody.appendChild(tr);
}

function removeRow(btn) {
  const tbody = document.querySelector('#tabla-detalle tbody');
  if (tbody.querySelectorAll('tr').length <= 1) return;
  btn.closest('tr').remove();
}
</script>

<?= $this->endSection() ?>
