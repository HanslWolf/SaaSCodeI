<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Editar categoría</h3>
  <a href="<?= base_url('microempresa/categorias') ?>" class="btn btn-light">Volver</a>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">

    <form method="post" action="<?= base_url('microempresa/categorias/'.$categoria['id'].'/update') ?>">
      <?= csrf_field() ?>

      <div class="form-group">
        <label>Nombre</label>
        <input class="form-control" name="nombre" required value="<?= esc(old('nombre') ?? $categoria['nombre']) ?>">
      </div>

      <div class="form-group">
        <label>Estado</label>
        <select class="form-control" name="estado">
          <option value="1" <?= ((int)($categoria['estado'] ?? 1) === 1 ? 'selected' : '') ?>>Activa</option>
          <option value="0" <?= ((int)($categoria['estado'] ?? 1) === 0 ? 'selected' : '') ?>>Inactiva</option>
        </select>
      </div>

      <button class="btn btn-primary" type="submit">
        <i class="mdi mdi-content-save"></i> Guardar cambios
      </button>
    </form>

    <div class="mt-2">
      <form method="post" action="<?= base_url('microempresa/categorias/'.$categoria['id'].'/delete') ?>" style="display:inline;">
        <?= csrf_field() ?>
        <button class="btn btn-danger" onclick="return confirm('¿Eliminar categoría?')">
          <i class="mdi mdi-delete"></i> Eliminar
        </button>
      </form>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
