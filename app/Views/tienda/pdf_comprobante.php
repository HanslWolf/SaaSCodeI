<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Comprobante</title>
  <style>
    body{ font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
    table{ width:100%; border-collapse: collapse; }
    th, td{ border:1px solid #ddd; padding:8px; }
    th{ background:#f5f5f5; }
  </style>
</head>
<body>
  <h2>Comprobante de Venta Online</h2>
  <p><b>Código:</b> <?= esc($venta['codigo']) ?></p>
  <p><b>Fecha:</b> <?= esc($venta['created_at']) ?></p>
  <p><b>Estado:</b> <?= esc($venta['estado']) ?></p>

  <table>
    <thead>
      <tr>
        <th>Producto</th>
        <th>Cant.</th>
        <th>Precio</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($detalles as $d): ?>
      <tr>
        <td><?= esc($d['producto_nombre'] ?? '-') ?></td>
        <td><?= (int)$d['cantidad'] ?></td>
        <td><?= number_format((float)$d['precio'],2) ?></td>
        <td><?= number_format((float)$d['subtotal'],2) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h3>Total: <?= number_format((float)$venta['total'],2) ?> Bs</h3>
</body>
</html>
