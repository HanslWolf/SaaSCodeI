<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <div>
    <h3 class="page-title mb-0">Clientes</h3>
    <small class="text-muted">
      Cliente genérico: <b><?= esc($generico['nombre']) ?></b> (para venta rápida)
    </small>
  </div>

  <a href="<?= base_url('microempresa/clientes/create') ?>" class="btn btn-primary">
    <i class="mdi mdi-plus"></i> Nuevo cliente
  </a>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card mb-3">
  <div class="card-body">
    <form method="get" action="<?= base_url('microempresa/clientes') ?>" class="row g-2">
      <div class="col-md-6">
        <input class="form-control" name="q" value="<?= esc($q ?? '') ?>"
               placeholder="Buscar por nombre, NIT/CI, teléfono o email...">
      </div>
      <div class="col-md-2">
        <button class="btn btn-outline-primary w-100">
          <i class="mdi mdi-magnify"></i> Buscar
        </button>
      </div>
      <div class="col-md-2">
        <a class="btn btn-outline-secondary w-100" href="<?= base_url('microempresa/clientes') ?>">
          Limpiar
        </a>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table">
        <thead>
        <tr>
          <th>Nombre</th>
          <th>NIT/CI</th>
          <th>Teléfono</th>
          <th>Email</th>
          <th>Estado</th>
          <th style="width:360px;">Acciones</th>
        </tr>
        </thead>
        <tbody>

        <?php if (empty($clientes)): ?>
          <tr><td colspan="6" class="text-center text-muted">No hay clientes</td></tr>
        <?php else: ?>
          <?php foreach ($clientes as $c): ?>
            <?php
              $activo = (int)($c['is_active'] ?? 0);
              $generico = (int)($c['is_generico'] ?? 0);
              $role = session()->get('role_name');
              $esProp = ($role === 'microempresa_P');
            ?>
            <tr>
              <td>
                <?= esc($c['nombre']) ?>
                <?php if ($generico === 1): ?>
                  <span class="badge badge-dark ml-2">Genérico</span>
                <?php endif; ?>
              </td>
              <td><?= esc($c['nit_ci'] ?? '-') ?></td>
              <td><?= esc($c['telefono'] ?? '-') ?></td>
              <td><?= esc($c['email'] ?? '-') ?></td>
              <td>
                <?php if ($activo === 1): ?>
                  <span class="badge badge-success">Activo</span>
                <?php else: ?>
                  <span class="badge badge-secondary">Inactivo</span>
                <?php endif; ?>
              </td>
              <td>
                <a class="btn btn-sm btn-outline-primary"
                   href="<?= base_url('microempresa/clientes/'.$c['id'].'/historial') ?>">
                  Historial
                </a>

                <?php if ($generico === 0): ?>
                  <a class="btn btn-sm btn-warning"
                     href="<?= base_url('microempresa/clientes/'.$c['id'].'/edit') ?>">
                    Editar
                  </a>
                <?php endif; ?>

                <?php if ($esProp && $generico === 0): ?>
                  <form method="post"
                        action="<?= base_url('microempresa/clientes/'.$c['id'].'/toggle') ?>"
                        style="display:inline;">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm <?= ($activo===1?'btn-info':'btn-success') ?>">
                      <?= ($activo===1?'Desactivar':'Activar') ?>
                    </button>
                  </form>

                  <form method="post"
                        action="<?= base_url('microempresa/clientes/'.$c['id'].'/delete') ?>"
                        style="display:inline;">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-danger"
                            onclick="return confirm('¿Eliminar cliente?')">
                      Eliminar
                    </button>
                  </form>
                <?php endif; ?>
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
