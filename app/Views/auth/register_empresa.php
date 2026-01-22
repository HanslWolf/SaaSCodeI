<?= $this->extend('layouts/celestial_auth') ?>
<?= $this->section('content') ?>

<div class="container-fluid page-body-wrapper full-page-wrapper">
  <div class="content-wrapper d-flex align-items-center auth px-0">
    <div class="row w-100 mx-0">
      <div class="col-lg-6 mx-auto">
        <div class="auth-form-light text-left py-5 px-4 px-sm-5">
          <h4>Registrar Microempresa</h4>
          <h6 class="font-weight-light">Crea tu cuenta y elige un plan.</h6>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger mt-3"><?= esc(session()->getFlashdata('error')) ?></div>
          <?php endif; ?>

          <form class="pt-3" method="post" action="<?= base_url('registro') ?>">
            <?= csrf_field() ?>

            <h5 class="mt-2">Datos de la empresa</h5>

            <div class="form-group">
              <input type="text" name="empresa_nombre" class="form-control form-control-lg"
                     placeholder="Nombre de la microempresa" value="<?= esc(old('empresa_nombre') ?? '') ?>" required>
            </div>

            <div class="form-group">
              <input type="text" name="nit" class="form-control form-control-lg"
                     placeholder="NIT" value="<?= esc(old('nit') ?? '') ?>" required>
            </div>

            <div class="form-group">
              <select name="plan_id" class="form-control form-control-lg" required>
                <option value="">-- Selecciona un plan --</option>
                <?php foreach($planes as $p): ?>
                  <option value="<?= esc($p['id']) ?>"><?= esc($p['nombre']) ?> (<?= esc($p['precio_mensual']) ?> / mes)</option>
                <?php endforeach; ?>
              </select>
            </div>

            <hr>

            <h5>Dueño (microempresa_P)</h5>

            <div class="form-group">
              <input type="text" name="owner_nombre" class="form-control form-control-lg"
                     placeholder="Nombre del propietario" value="<?= esc(old('owner_nombre') ?? '') ?>" required>
            </div>

            <div class="form-group">
              <input type="email" name="email" class="form-control form-control-lg"
                     placeholder="Email" value="<?= esc(old('email') ?? '') ?>" required>
            </div>

            <div class="form-group">
              <input type="password" name="password" class="form-control form-control-lg"
                     placeholder="Contraseña (mín 6)" required>
            </div>

            <div class="form-group">
              <input type="password" name="password_confirm" class="form-control form-control-lg"
                     placeholder="Confirmar contraseña" required>
            </div>

            <div class="mt-3">
              <button class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" type="submit">
                Registrar
              </button>
            </div>

            <div class="text-center mt-4 font-weight-light">
              ¿Ya tienes cuenta? <a href="<?= base_url('login') ?>" class="text-primary">Inicia sesión</a>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
