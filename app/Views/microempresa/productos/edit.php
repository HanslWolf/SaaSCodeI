<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Editar producto</h3>
  <a href="<?= base_url('microempresa/productos') ?>" class="btn btn-light">Volver</a>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">

    <!-- ✅ Form principal: editar -->
    <form method="post" action="<?= base_url('microempresa/productos/'.$producto['id'].'/update') ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="row">
        <div class="col-md-6 form-group">
          <label>Nombre</label>
          <input class="form-control" name="nombre" required value="<?= esc($producto['nombre']) ?>">
        </div>

        <div class="col-md-6 form-group">
          <label>Categoría</label>
          <select class="form-control" name="categoria_id">
            <option value="">-- Sin categoría --</option>
            <?php foreach($categorias as $c): ?>
              <option value="<?= (int)$c['id'] ?>"
                <?= ((int)($producto['categoria_id'] ?? 0) === (int)$c['id'] ? 'selected' : '') ?>>
                <?= esc($c['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4 form-group">
          <label>SKU (opcional)</label>
          <input class="form-control" name="sku" value="<?= esc($producto['sku'] ?? '') ?>">
        </div>

        <div class="col-md-4 form-group">
          <label>Precio</label>
          <input type="number" step="0.01" class="form-control" name="precio" required value="<?= esc($producto['precio']) ?>">
        </div>

        <div class="col-md-4 form-group">
          <label>Costo</label>
          <input type="number" step="0.01" class="form-control" name="costo" required value="<?= esc($producto['costo']) ?>">
        </div>

        <!-- ✅ NUEVO: Imagen + preview -->
        <div class="col-md-6 form-group">
          <label>Imagen del producto (opcional)</label>
          <input type="file" class="form-control" name="imagen" accept="image/*">
          <small class="text-muted">Si subes una nueva imagen, reemplazará la actual.</small>

          <?php if (!empty($producto['imagen'])): ?>
            <div class="mt-2">
              <div class="text-muted mb-1">Imagen actual:</div>
              <img
                src="<?= base_url($producto['imagen']) ?>"
                alt="Imagen actual"
                style="max-width: 220px; height: auto; border-radius: 10px; border: 1px solid rgba(0,0,0,.1);"
              >
            </div>
          <?php endif; ?>
        </div>

        <div class="col-md-12 form-group">
          <label>Descripción</label>
          <textarea class="form-control" name="descripcion" rows="3"><?= esc($producto['descripcion'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary" type="submit">
          <i class="mdi mdi-content-save"></i> Guardar cambios
        </button>
      </div>
    </form>

    <!-- ✅ Form separado: eliminar (evita form anidado) -->
    <div class="mt-2">
      <form method="post" action="<?= base_url('microempresa/productos/'.$producto['id'].'/delete') ?>" style="display:inline;">
        <?= csrf_field() ?>
        <button class="btn btn-danger" type="submit" onclick="return confirm('¿Eliminar producto?')">
          <i class="mdi mdi-delete"></i> Eliminar
        </button>
      </form>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
