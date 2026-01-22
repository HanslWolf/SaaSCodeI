<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Nueva venta</h3>
  <a href="<?= base_url('microempresa/ventas') ?>" class="btn btn-light">Volver</a>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">

    <form method="post" action="<?= base_url('microempresa/ventas') ?>">
      <?= csrf_field() ?>

      <div class="table-responsive">
        <table class="table" id="tablaItems">
          <thead>
            <tr>
              <th style="width:55%;">Producto</th>
              <th style="width:15%;">Cantidad</th>
              <th style="width:30%;">Acción</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <select name="producto_id[]" class="form-control" required>
                  <option value="">-- Selecciona --</option>
                  <?php foreach ($productos as $p): ?>
                    <option value="<?= (int)$p['id'] ?>">
                      <?= esc($p['nombre']) ?> (Stock: <?= (int)($p['stock'] ?? 0) ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </td>
              <td><input type="number" min="1" name="cantidad[]" class="form-control" value="1" required></td>
              <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Quitar</button></td>
            </tr>
          </tbody>
        </table>
      </div>

      <button type="button" class="btn btn-outline-primary" onclick="addRow()">
        <i class="mdi mdi-plus"></i> Agregar producto
      </button>

      <div class="mt-4">
        <button type="submit" class="btn btn-primary">
          <i class="mdi mdi-content-save"></i> Guardar venta
        </button>
      </div>
    </form>

  </div>
</div>

<script>
function addRow(){
  const tbody = document.querySelector('#tablaItems tbody');
  const tr = tbody.querySelector('tr').cloneNode(true);
  tr.querySelectorAll('select,input').forEach(el => {
    if (el.tagName === 'SELECT') el.value = '';
    if (el.tagName === 'INPUT') el.value = 1;
  });
  tbody.appendChild(tr);
}
function removeRow(btn){
  const tbody = document.querySelector('#tablaItems tbody');
  if (tbody.querySelectorAll('tr').length <= 1) return;
  btn.closest('tr').remove();
}
</script>

<?= $this->endSection() ?>
