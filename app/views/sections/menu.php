<?php
// Helper: ruta actual (solo el path, sin query)
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

// Helper: devolver "active" si la ruta actual empieza con alguno de los paths
function is_active($paths) {
  global $uri;
  foreach ((array)$paths as $p) {
    if ($uri === $p || strpos($uri, rtrim($p,'/').'/') === 0) {
      return 'active';
    }
  }
  return '';
}
?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?php echo URL; ?>public_html/css/submenu.css">

<aside id="sidebar" class="sidebar p-3">
  <nav class="nav flex-column gap-1">

    <!-- Botón toggle (puedes duplicarlo también en la navbar) -->
    <button id="toggleSidebar" class="btn btn-outline-light btn-toggle-sidebar mb-2" type="button" title="Mostrar / Ocultar menú">
      <i class="bi bi-list"></i>
    </button>

    <!-- Inicio -->
    <a class="nav-link <?= is_active('/Artesania/dashboard') ?>"
       href="<?php echo URL; ?>dashboard">
      <i class="bi bi-house-door me-2"></i>Inicio
    </a>

    <!-- Inventario -->
    <a class="nav-link <?= is_active('/Artesania/tipolinproductos') ?>"
       href="<?php echo URL; ?>tipolinproductos">
      <i class="bi bi-box-seam me-2"></i>Inventario
    </a>

    <!-- Clientes -->
    <a class="nav-link <?= is_active('/Artesania/cliente') ?>"
       href="<?php echo URL; ?>cliente">
      <i class="bi bi-people me-2"></i>Clientes
    </a>

    <!-- Proveedores -->
    <a class="nav-link <?= is_active('/Artesania/proveedores') ?>"
       href="<?php echo URL; ?>proveedores">
      <i class="bi bi-truck me-2"></i>Proveedores
    </a>

    <!-- Compras -->
    <a class="nav-link <?= is_active('/Artesania/compras') ?>"
       href="<?php echo URL; ?>compras">
      <i class="bi bi-bag me-2"></i>Compras
    </a>

    <!-- Ventas -->
    <a class="nav-link <?= is_active('/Artesania/venta') ?>"
       href="<?php echo URL; ?>venta">
      <i class="bi bi-cart-check me-2"></i>Ventas
    </a>

    <!-- Reportes (dropdown) -->
    <div class="dropdown">
      <button class="nav-link d-flex align-items-center justify-content-between dropdown-toggle-btn"
              type="button" data-target="#reportesDropdown" aria-expanded="false">
        <span><i class="bi bi-graph-up me-2"></i>Reportes</span>
        <i class="bi bi-chevron-down small"></i>
      </button>
      <div class="dropdown-content" id="reportesDropdown">
        <a href="<?php echo URL; ?>compras/reporte"><i class="bi bi-bag me-2"></i>Compras</a>
        <a href="<?php echo URL; ?>venta/reporte"><i class="bi bi-cart-check me-2"></i>Ventas</a>
        <a href="<?php echo URL; ?>detalleventa/reporte"><i class="bi bi-list-ul me-2"></i>Detalle ventas</a>
        <a href="<?php echo URL; ?>detallecompras/reporte"><i class="bi bi-list-ul me-2"></i>Detalle compras</a>
        <a href="<?php echo URL; ?>kardex/reporte"><i class="bi bi-list-columns-reverse me-2"></i>Movimientos</a>
      </div>
    </div>

    <hr class="text-secondary">

    <!-- Gestión (dropdown) -->
    <div class="dropdown">
      <button class="nav-link d-flex align-items-center justify-content-between dropdown-toggle-btn"
              type="button" data-target="#gestionDropdown" aria-expanded="false">
        <span><i class="bi bi-grid me-2"></i>Gestión</span>
        <i class="bi bi-chevron-down small"></i>
      </button>
      <div class="dropdown-content" id="gestionDropdown">
        <a href="<?php echo URL; ?>usuarios"><i class="bi bi-person-circle me-2"></i>Usuarios</a>
        <a href="<?php echo URL; ?>empleados/mostrarEmpleados"><i class="bi bi-people me-2"></i>Empleados</a>
        <a href="<?php echo URL; ?>cargoempleado/mostrarCargos"><i class="bi bi-person-badge me-2"></i>Cargos</a>

        <?php if (!empty($_SESSION['user_tipo']) && $_SESSION['user_tipo'] === 'Administrador') : ?>
          <a href="<?php echo URL; ?>permisos"><i class="bi bi-shield-lock me-2"></i>Permisos Temporales</a>
          <a href="<?php echo URL; ?>logoperaciones"><i class="bi bi-clipboard-data me-2"></i>Operaciones del Sistema</a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Cerrar sesión -->
    <a class="nav-link mt-2" href="<?php echo URL; ?>cerrar">
      <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
    </a>

    <!-- Usuario -->
    <div class="mt-2 small text-light opacity-75">
      <i class="bi bi-person"></i>
      <span class="username"><?php echo htmlspecialchars($_SESSION["user"] ?? ""); ?></span>
    </div>

  </nav>
</aside>


<script>
// Toggle del sidebar (añade/remueve clase "collapsed")
document.getElementById('toggleSidebar')?.addEventListener('click', () => {
  document.getElementById('sidebar')?.classList.toggle('collapsed');
});

// Toggle de dropdowns por data-target (sin interferir con otros clics globales)
document.querySelectorAll('.dropdown-toggle-btn').forEach(btn => {
  btn.addEventListener('click', (e) => {
    const target = btn.getAttribute('data-target');
    const panel = document.querySelector(target);
    if (!panel) return;

    const isOpen = panel.style.display === 'block';
    // Cerrar todos los dropdowns primero
    document.querySelectorAll('.dropdown-content').forEach(dc => dc.style.display = 'none');
    // Abrir/cerrar este
    panel.style.display = isOpen ? 'none' : 'block';
    btn.setAttribute('aria-expanded', (!isOpen).toString());
  });
});

// Cerrar dropdowns si se hace clic fuera
document.addEventListener('click', (e) => {
  const clickedInDropdown = e.target.closest('.dropdown');
  if (!clickedInDropdown) {
    document.querySelectorAll('.dropdown-content').forEach(dc => dc.style.display = 'none');
    document.querySelectorAll('.dropdown-toggle-btn').forEach(b => b.setAttribute('aria-expanded','false'));
  }
});
</script>
