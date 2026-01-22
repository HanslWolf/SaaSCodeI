<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Proveedores</h3>
  <a href="<?= base_url('microempresa/proveedores/create') ?>" class="btn btn-primary">
    <i class="mdi mdi-plus"></i> Nuevo proveedor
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
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Método pago</th>
            <th>Estado</th>
            <th style="width:340px;">Acciones</th>
          </tr>
        </thead>
        <tbody>

          <?php if (empty($proveedores)): ?>
            <tr>
              <td colspan="6" class="text-center text-muted">No hay proveedores</td>
            </tr>
          <?php else: ?>

            <?php foreach ($proveedores as $p): ?>
              <?php $activo = (int)($p['is_active'] ?? 0); ?>

              <tr>
                <td><?= esc($p['nombre'] ?? '') ?></td>
                <td><?= esc($p['telefono'] ?? '-') ?></td>
                <td><?= esc($p['email'] ?? '-') ?></td>
                <td><?= esc($p['metodo_pago'] ?? '-') ?></td>

                <td>
                  <?php if ($activo === 1): ?>
                    <span class="badge badge-success">Activo</span>
                  <?php else: ?>
                    <span class="badge badge-secondary">Inactivo</span>
                  <?php endif; ?>
                </td>

                <td>
                  <!-- ✅ Productos que suministra -->
                  <a class="btn btn-sm btn-outline-primary"
                     href="<?= base_url('microempresa/proveedores/'.$p['id'].'/productos') ?>">
                    Productos
                  </a>

<a class="btn btn-sm btn-warning"
   href="<?= base_url('microempresa/proveedores/'.$p['id'].'/edit') ?>">
  Editar
</a>

                  <form method="post"
                        action="<?= base_url('microempresa/proveedores/'.$p['id'].'/toggle') ?>"
                        style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm <?= ($activo === 1 ? 'btn-info' : 'btn-success') ?>">
                      <?= ($activo === 1) ? 'Desactivar' : 'Activar' ?>
                    </button>
                  </form>

                  <form method="post"
                        action="<?= base_url('microempresa/proveedores/'.$p['id'].'/delete') ?>"
                        style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('¿Eliminar proveedor?')">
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
