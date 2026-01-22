<?= $this->extend('layouts/celestial_auth') ?>
<?= $this->section('content') ?>

<div class="container-fluid page-body-wrapper full-page-wrapper">
  <div class="content-wrapper d-flex align-items-center auth px-0">
    <div class="row w-100 mx-0">
      <div class="col-lg-4 mx-auto">
        <div class="auth-form-light text-left py-5 px-4 px-sm-5">
          <h4>Restablecer contraseña</h4>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger mt-3"><?= esc(session()->getFlashdata('error')) ?></div>
          <?php endif; ?>

          <form class="pt-3" method="post" action="<?= base_url('reset/'.$token) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
              <input type="password" name="password" class="form-control form-control-lg" placeholder="Nueva contraseña" required>
            </div>
            <div class="form-group">
              <input type="password" name="password_confirm" class="form-control form-control-lg" placeholder="Confirmar contraseña" required>
            </div>
            <button class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" type="submit">
              Actualizar
            </button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
