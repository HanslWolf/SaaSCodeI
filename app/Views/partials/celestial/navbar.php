<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
  <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
    <a class="navbar-brand brand-logo" href="<?= base_url('admin/users') ?>">
      <b>SaaS</b>
    </a>
  </div>

  <div class="navbar-menu-wrapper d-flex align-items-stretch">
    <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
      <span class="mdi mdi-menu"></span>
    </button>

    <ul class="navbar-nav navbar-nav-right ms-auto">
      <li class="nav-item nav-profile">
        <span class="nav-link">
          <?= esc(session()->get('user_name') ?? 'Usuario') ?>
        </span>
      </li>
      <li class="nav-item">
        <a class="nav-link text-danger" href="<?= base_url('logout') ?>">
          <i class="mdi mdi-logout me-1"></i> Salir
        </a>
      </li>
    </ul>
  </div>
</nav>
