<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Microempresas</h3>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">Listado</h4>

    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>NIT</th>
            <th>Plan</th>
            <th>Activa</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($empresas as $e): ?>
          <tr>
            <td><?= esc($e['nombre']) ?></td>
            <td><?= esc($e['nit']) ?></td>
            <td><?= esc($e['plan_id'] ?? '-') ?></td>
            <td><span class="badge <?= ((int)$e['estado']===1?'badge-success':'badge-danger') ?>">
              <?= ((int)$e['estado']===1?'SI':'NO') ?>
            </span></td>
            <td>
              <form method="post" action="<?= base_url('admin/empresas/'.$e['id'].'/toggle') ?>">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-danger" type="submit">
                  <?= ((int)$e['estado']===1?'Desactivar':'Activar') ?>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
