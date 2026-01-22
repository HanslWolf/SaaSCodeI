<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Nuevo producto</h3>
  <a href="<?= base_url('microempresa/productos') ?>" class="btn btn-light">Volver</a>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= base_url('microempresa/productos') ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="row">
        <div class="col-md-6 form-group">
          <label>Nombre</label>
          <input class="form-control" name="nombre" required value="<?= esc(old('nombre') ?? '') ?>">
        </div>

        <div class="col-md-6 form-group">
          <label>Categoría</label>
          <select class="form-control" name="categoria_id">
            <option value="">-- Sin categoría --</option>
            <?php foreach($categorias as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= (string)old('categoria_id') === (string)$c['id'] ? 'selected' : '' ?>>
                <?= esc($c['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4 form-group">
          <label>SKU (opcional)</label>
          <input class="form-control" name="sku" value="<?= esc(old('sku') ?? '') ?>">
        </div>

        <div class="col-md-4 form-group">
          <label>Precio</label>
          <input type="number" step="0.01" class="form-control" name="precio" required value="<?= esc(old('precio') ?? '0') ?>">
        </div>

        <div class="col-md-4 form-group">
          <label>Costo</label>
          <input type="number" step="0.01" class="form-control" name="costo" required value="<?= esc(old('costo') ?? '0') ?>">
        </div>

        <!-- ✅ NUEVO: Imagen -->
        <div class="col-md-6 form-group">
          <label>Imagen del producto (opcional)</label>
          <input type="file" class="form-control" name="imagen" accept="image/*">
          <small class="text-muted">Formatos recomendados: JPG/PNG. (Ideal: 800x800 o similar)</small>
        </div>

        <div class="col-md-12 form-group">
          <label>Descripción</label>
          <textarea class="form-control" name="descripcion" rows="3"><?= esc(old('descripcion') ?? '') ?></textarea>
        </div>
      </div>

      <button class="btn btn-primary">
        <i class="mdi mdi-content-save"></i> Guardar
      </button>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
