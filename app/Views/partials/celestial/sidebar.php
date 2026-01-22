<?php
$role = session()->get('role_name'); // admin | microempresa_P | vendedor
$microId = (int) session()->get('microempresa_id');
?>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">

    <!-- ===================== ADMIN ===================== -->
    <?php if ($role === 'admin'): ?>

      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/users') ?>">
          <i class="mdi mdi-account-multiple menu-icon"></i>
          <span class="menu-title">Usuarios</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/planes') ?>">
          <i class="mdi mdi-crown menu-icon"></i>
          <span class="menu-title">Planes</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/empresas') ?>">
          <i class="mdi mdi-store menu-icon"></i>
          <span class="menu-title">Microempresas</span>
        </a>
      </li>

    <?php endif; ?>
    <!-- ===================== /ADMIN ==================== -->


    <!-- ================= MICROEMPRESA PROPIETARIO ================= -->
    <?php if ($role === 'microempresa_P'): ?>

      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('microempresa/dashboard') ?>">
          <i class="mdi mdi-storefront menu-icon"></i>
          <span class="menu-title">Mi Panel</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('microempresa/config') ?>">
          <i class="mdi mdi-cog-outline menu-icon"></i>
          <span class="menu-title">Configuración</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('microempresa/categorias') ?>">
          <i class="mdi mdi-tag-multiple menu-icon"></i>
          <span class="menu-title">Categorías</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('microempresa/productos') ?>">
          <i class="mdi mdi-cube-outline menu-icon"></i>
          <span class="menu-title">Productos</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('microempresa/proveedores') ?>">
          <i class="mdi mdi-truck menu-icon"></i>
          <span class="menu-title">Proveedores</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('microempresa/compras') ?>">
          <i class="mdi mdi-basket menu-icon"></i>
          <span class="menu-title">Compras</span>
        </a>
      </li>

      <!-- ✅ Inventario -->
      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('microempresa/inventario') ?>">
          <i class="mdi mdi-warehouse menu-icon"></i>
          <span class="menu-title">Inventario</span>
        </a>
      </li>

      <!-- ✅ Clientes -->
      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('microempresa/clientes') ?>">
          <i class="mdi mdi-account-multiple-outline menu-icon"></i>
          <span class="menu-title">Clientes</span>
        </a>
      </li>

      <!-- ================== ✅ VENTAS ONLINE ================== -->
      <li class="nav-item nav-category mt-3">
        <span class="nav-link">VENTAS ONLINE</span>
      </li>

      <!-- ✅ Tienda pública -->
      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('tienda/'.$microId) ?>" target="_blank">
          <i class="mdi mdi-web menu-icon"></i>
          <span class="menu-title">Tienda Online</span>
        </a>
      </li>

      <!-- ✅ Historial / administración -->
      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('microempresa/ventas-online') ?>">
          <i class="mdi mdi-receipt menu-icon"></i>
          <span class="menu-title">Ventas Online</span>
        </a>
      </li>
      <!-- ================== ✅ /VENTAS ONLINE ================== -->

    <?php endif; ?>
    <!-- ================= /MICROEMPRESA PROPIETARIO ================= -->


    <!-- ===================== VENDEDOR ===================== -->
    <?php if ($role === 'vendedor'): ?>

      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('vendedor/dashboard') ?>">
          <i class="mdi mdi-view-dashboard menu-icon"></i>
          <span class="menu-title">Panel</span>
        </a>
      </li>

      <!-- ✅ POS Ventas -->
      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('vendedor/ventas') ?>">
          <i class="mdi mdi-cart menu-icon"></i>
          <span class="menu-title">Ventas</span>
        </a>
      </li>

      <!-- ✅ Historial -->
      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('vendedor/ventas/historial') ?>">
          <i class="mdi mdi-history menu-icon"></i>
          <span class="menu-title">Historial</span>
        </a>
      </li>

      <!-- ✅ Clientes (si quieres que el vendedor registre / busque clientes) -->
      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('microempresa/clientes') ?>">
          <i class="mdi mdi-account-multiple-outline menu-icon"></i>
          <span class="menu-title">Clientes</span>
        </a>
      </li>

      <!-- ✅ Tienda Online (opcional) -->
      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('tienda/'.$microId) ?>" target="_blank">
          <i class="mdi mdi-web menu-icon"></i>
          <span class="menu-title">Tienda Online</span>
        </a>
      </li>

    <?php endif; ?>
    <!-- ===================== /VENDEDOR ==================== -->

  </ul>
</nav>
