<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Categorías</h3>
  <a href="<?= base_url('microempresa/categorias/create') ?>" class="btn btn-primary">
    <i class="mdi mdi-plus"></i> Nueva categoría
  </a>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">Listado</h4>

    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Activa</th>
            <th style="width:220px;">Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($categorias)): ?>
          <tr><td colspan="3" class="text-muted">No hay categorías todavía.</td></tr>
        <?php else: ?>
          <?php foreach($categorias as $c): ?>
            <tr>
              <td><?= esc($c['nombre']) ?></td>
              <td>
                <?php if ((int)$c['estado'] === 1): ?>
                  <span class="badge badge-success">SI</span>
                <?php else: ?>
                  <span class="badge badge-secondary">NO</span>
                <?php endif; ?>
              </td>
              <td>
                <a class="btn btn-warning btn-sm" href="<?= base_url('microempresa/categorias/'.$c['id'].'/edit') ?>">
                  Editar
                </a>

                <form method="post" action="<?= base_url('microempresa/categorias/'.$c['id'].'/delete') ?>" style="display:inline;">
                  <?= csrf_field() ?>
                  <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar categoría?')">
                    Eliminar
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
