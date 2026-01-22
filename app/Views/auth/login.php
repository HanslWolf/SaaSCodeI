<?= $this->extend('layouts/celestial_auth') ?>
<?= $this->section('content') ?>

<div class="container-fluid page-body-wrapper full-page-wrapper">
  <div class="content-wrapper d-flex align-items-center auth px-0">
    <div class="row w-100 mx-0">
      <div class="col-lg-4 mx-auto">
        <div class="auth-form-light text-left py-5 px-4 px-sm-5">

          <div class="brand-logo">
            <h3 style="margin:0;"><b>SaaS Microempresas</b></h3>
          </div>

          <h4>Bienvenido</h4>
          <h6 class="font-weight-light">Inicia sesión para continuar</h6>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger mt-3">
              <?= esc(session()->getFlashdata('error')) ?>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('msg')): ?>
            <div class="alert alert-success mt-3">
              <?= esc(session()->getFlashdata('msg')) ?>
            </div>
          <?php endif; ?>

          <form class="pt-3" method="post" action="<?= base_url('login') ?>">
            <?= csrf_field() ?>

            <div class="form-group">
              <input type="email" class="form-control form-control-lg" name="email" placeholder="Correo" required>
            </div>

            <div class="form-group">
              <input type="password" class="form-control form-control-lg" name="password" placeholder="Contraseña" required>
            </div>

            <div class="mt-3">
              <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                Entrar
              </button>
            </div>

            <!-- ✅ Links SaaS -->
            <div class="text-center mt-3">
              <a href="<?= base_url('forgot') ?>" class="text-primary">
                ¿Olvidaste tu contraseña?
              </a>
            </div>

            <div class="text-center mt-2 font-weight-light">
              ¿No tienes empresa?
              <a href="<?= base_url('registro') ?>" class="text-primary">
                Crear microempresa
              </a>
            </div>

            <div class="text-center mt-4 font-weight-light">
              <small class="text-muted">Sistema de ventas e inventarios para microempresas</small>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
