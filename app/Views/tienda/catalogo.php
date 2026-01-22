<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<style>
  .shop-shell { max-width: 1200px; margin: 0 auto; }
  .shop-card { border: 1px solid rgba(0,0,0,.08); border-radius: 16px; overflow: hidden; transition: transform .15s ease, box-shadow .15s ease; background: #fff; }
  .shop-card:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(0,0,0,.08); }
  .shop-img { width: 100%; height: 230px; object-fit: cover; background: #f6f7f9; display:block; }
  .shop-title { font-size: .98rem; font-weight: 650; margin: 0; line-height: 1.25; min-height: 2.5em; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
  .shop-price { font-size: 1.1rem; font-weight: 800; }
  .chip { display:inline-flex; align-items:center; gap:.35rem; padding:.25rem .6rem; border-radius: 999px; font-size:.78rem; background:#f2f4f7; }
  .sidebar-box { border: 1px solid rgba(0,0,0,.08); border-radius: 16px; background: #fff; position: sticky; top: 1rem; }
  .sidebar-box a { display:block; padding:.55rem .85rem; color: inherit; text-decoration:none; border-radius: 12px; }
  .sidebar-box a:hover { background:#f6f7f9; }
  .sidebar-box a.active { background:#eef2ff; }
  .toolbar { border: 1px solid rgba(0,0,0,.08); border-radius: 16px; background:#fff; }
  .btn-soft { background:#111827; color:#fff; border:0; border-radius: 12px; }
  .btn-soft:hover { opacity: .92; }
  .qty { max-width: 86px; }
</style>

<div class="shop-shell">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h3 class="mb-0">Tienda</h3>
      <div class="text-muted">Encuentra productos disponibles</div>
    </div>
    <a href="<?= base_url("tienda/$microId/carrito") ?>" class="btn btn-outline-primary">
      <i class="mdi mdi-cart"></i> Carrito
    </a>
  </div>

  <?php if (session()->getFlashdata('msg')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <div class="row">
    <!-- SIDEBAR -->
    <div class="col-lg-3 mb-3">
      <div class="sidebar-box p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong>Categorías</strong>
          <span class="chip">Filtro</span>
        </div>

        <?php
          $base = base_url("tienda/$microId/catalogo");
          $allUrl = $base . '?' . http_build_query(['q'=>$q ?? '', 'sort'=>$sort ?? '']);
        ?>
        <a class="<?= empty($cat) ? 'active' : '' ?>" href="<?= $allUrl ?>">Todas</a>

        <?php foreach (($categorias ?? []) as $c): ?>
          <?php
            $url = $base . '?' . http_build_query([
              'cat'  => (int)$c['id'],
              'q'    => $q ?? '',
              'sort' => $sort ?? ''
            ]);
          ?>
          <a class="<?= ((int)($cat ?? 0) === (int)$c['id']) ? 'active' : '' ?>" href="<?= $url ?>">
            <?= esc($c['nombre']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- CONTENT -->
    <div class="col-lg-9">
      <!-- TOOLBAR -->
      <form method="get" class="toolbar mb-3">
        <div class="p-3">
          <div class="row align-items-end">
            <div class="col-md-6 mb-2 mb-md-0">
              <label class="mb-1">Buscar</label>
              <input type="text" name="q" value="<?= esc($q ?? '') ?>" class="form-control" placeholder="Nombre o SKU...">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
              <label class="mb-1">Ordenar</label>
              <select name="sort" class="form-control">
                <option value="" <?= empty($sort) ? 'selected' : '' ?>>Más nuevos</option>
                <option value="price_asc"  <?= ($sort ?? '')==='price_asc' ? 'selected' : '' ?>>Precio: menor</option>
                <option value="price_desc" <?= ($sort ?? '')==='price_desc' ? 'selected' : '' ?>>Precio: mayor</option>
                <option value="name_asc"   <?= ($sort ?? '')==='name_asc' ? 'selected' : '' ?>>Nombre A-Z</option>
              </select>
            </div>
            <div class="col-md-3 d-flex">
              <input type="hidden" name="cat" value="<?= (int)($cat ?? 0) ?>">
              <button class="btn btn-soft w-100">Aplicar</button>
            </div>
          </div>
        </div>
      </form>

      <!-- GRID -->
      <div class="row">
        <?php if (empty($productos)): ?>
          <div class="col-12">
            <div class="alert alert-warning mb-0">Sin resultados.</div>
          </div>
        <?php endif; ?>

        <?php foreach ($productos as $p): ?>
          <?php
            // ✅ Si ya implementaste imágenes: usa $p['imagen'].
            // Si aún no, muestra placeholder.
            $img = !empty($p['imagen'])
              ? base_url($p['imagen'])
              : base_url('assets/img/product-placeholder.png');
          ?>

          <div class="col-sm-6 col-lg-4 mb-3">
            <div class="shop-card h-100">
              <img src="<?= esc($img) ?>" class="shop-img" alt="<?= esc($p['nombre']) ?>">

              <div class="p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <span class="chip"><?= esc($p['categoria_nombre'] ?? 'Sin categoría') ?></span>
                  <span class="chip">Stock: <?= (int)$p['stock'] ?></span>
                </div>

                <p class="shop-title"><?= esc($p['nombre']) ?></p>
                <div class="shop-price mb-2"><?= number_format((float)$p['precio'], 2) ?> Bs</div>

                <form method="post" action="<?= base_url("tienda/$microId/carrito/add") ?>" class="d-flex align-items-center">
                  <?= csrf_field() ?>
                  <input type="hidden" name="producto_id" value="<?= (int)$p['id'] ?>">
                  <input type="number" name="cantidad" min="1" value="1" class="form-control mr-2 qty">
                  <button class="btn btn-primary flex-grow-1">Agregar</button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($pager)): ?>
        <div class="d-flex justify-content-center mt-3">
          <?= $pager->links() ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
