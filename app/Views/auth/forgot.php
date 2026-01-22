<?= $this->extend('layouts/celestial_auth') ?>
<?= $this->section('content') ?>

<div class="container-fluid page-body-wrapper full-page-wrapper">
  <div class="content-wrapper d-flex align-items-center auth px-0">
    <div class="row w-100 mx-0">
      <div class="col-lg-4 mx-auto">
        <div class="auth-form-light text-left py-5 px-4 px-sm-5">
          <h4>Recuperar contraseña</h4>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger mt-3"><?= esc(session()->getFlashdata('error')) ?></div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('msg')): ?>
            <div class="alert alert-info mt-3"><?= esc(session()->getFlashdata('msg')) ?></div>
          <?php endif; ?>

          <form class="pt-3" method="post" action="<?= base_url('forgot') ?>">
            <?= csrf_field() ?>
            <div class="form-group">
              <input type="email" name="email" class="form-control form-control-lg" placeholder="Tu email" required>
            </div>
            <button class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" type="submit">
              Generar enlace
            </button>
          </form>

          <div class="text-center mt-4">
            <a href="<?= base_url('login') ?>">Volver al login</a>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
