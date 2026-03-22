<?php
if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}
if (isset($_SESSION['rol']) && (int)$_SESSION['rol'] === 1) {
    header('Location: /optometria-inventario/public/index.php?view=inventario');
    exit;
}
$p    = $_SESSION['permisos'] ?? [];
$nom  = $_SESSION['nombre_completo'] ?? 'Usuario';
// Herencia
if ((in_array('Agregar armazones',$p)||in_array('Editar armazones',$p)||in_array('Generar reporte armazones',$p))&&!in_array('Ver armazones',$p)) $p[]='Ver armazones';
if ((in_array('Agregar equipos',$p)||in_array('Editar equipos',$p)||in_array('Generar reporte equipos',$p))&&!in_array('Ver equipos',$p)) $p[]='Ver equipos';
if ((in_array('Agregar garantias',$p)||in_array('Editar garantias',$p))&&!in_array('Ver garantias',$p)) $p[]='Ver garantias';

// Cada módulo del dashboard con su permiso de acceso
$mods = [
    ['req'=>'Ver armazones',           'titulo'=>'Ver Armazones',         'sub'=>'Buscar y filtrar'.( in_array('Editar armazones',$p)?' · Editar':( in_array('Agregar armazones',$p)?' · Agregar':' · Solo lectura')), 'ico'=>'bi-box-seam',              'col'=>'#198754','url'=>'index.php?view=inventario'],
    ['req'=>'Agregar armazones',        'titulo'=>'Agregar Armazón',       'sub'=>'Registrar un nuevo armazón',                          'ico'=>'bi-plus-circle',          'col'=>'#0d6efd','url'=>'index.php?view=agregar_armazon'],
    ['req'=>'Generar reporte armazones','titulo'=>'Reporte Armazones',     'sub'=>'Exportar inventario de armazones a PDF',               'ico'=>'bi-file-earmark-pdf',      'col'=>'#dc3545','url'=>'index.php?view=inventario&ver_todos=1'],
    ['req'=>'Ver equipos',             'titulo'=>'Ver Equipos',            'sub'=>'Buscar y filtrar'.( in_array('Editar equipos',$p)?' · Editar':( in_array('Agregar equipos',$p)?' · Agregar':' · Solo lectura')), 'ico'=>'bi-tools',                 'col'=>'#6f42c1','url'=>'index.php?view=Inventario_materiales'],
    ['req'=>'Agregar equipos',          'titulo'=>'Agregar Equipo',        'sub'=>'Registrar equipo o inmobiliario',                     'ico'=>'bi-plus-square',          'col'=>'#0d6efd','url'=>'index.php?view=Inventario_materiales'],
    ['req'=>'Generar reporte equipos',  'titulo'=>'Reporte Equipos',       'sub'=>'Exportar inventario de equipos a PDF',                 'ico'=>'bi-file-earmark-bar-graph','col'=>'#0dcaf0','url'=>'index.php?view=Inventario_materiales&ver_todos=1'],
    ['req'=>'Ver garantias',           'titulo'=>'Ver Garantías',          'sub'=>'Buscar y filtrar'.( in_array('Editar garantias',$p)?' · Editar':( in_array('Agregar garantias',$p)?' · Agregar':' · Solo lectura')), 'ico'=>'bi-shield-check',          'col'=>'#fd7e14','url'=>'index.php?view=garantias'],
    ['req'=>'Agregar garantias',        'titulo'=>'Nuevo Folio Garantía',  'sub'=>'Crear un nuevo folio de garantía',                    'ico'=>'bi-shield-plus',          'col'=>'#fd7e14','url'=>'index.php?view=garantias'],
];

// Deduplicar por URL — si un permiso "mayor" ya puso esa URL, no repetir
$vistas = [];
$disp = array_filter($mods, function($m) use ($p, &$vistas) {
    if (!in_array($m['req'], $p)) return false;
    if (isset($vistas[$m['url']])) return false;
    $vistas[$m['url']] = true;
    return true;
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Inicio — OptiStock</title>
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/bootstrap.min.css">
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/bootstrap-icons.css">
<style>
body{background:#f0f4f8;font-family:'Segoe UI',sans-serif;}
.wrap{max-width:900px;margin:0 auto;padding:2.5rem 1rem;}
.banner{background:linear-gradient(135deg,#198754,#0d503a);color:#fff;border-radius:14px;padding:1.8rem 2rem;margin-bottom:2rem;}
.banner h2{font-weight:700;margin-bottom:.2rem;}
.banner p{opacity:.85;margin:0;}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:1.1rem;}
.card-m{background:#fff;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.07);padding:1.5rem 1rem;text-align:center;text-decoration:none;color:inherit;border-top:4px solid var(--c);transition:transform .15s,box-shadow .15s;}
.card-m:hover{transform:translateY(-3px);box-shadow:0 6px 20px rgba(0,0,0,.12);color:inherit;text-decoration:none;}
.ico{width:52px;height:52px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto .8rem;font-size:1.5rem;}
.card-m h6{font-weight:700;margin-bottom:.25rem;font-size:.95rem;}
.card-m small{color:#6c757d;font-size:.75rem;display:block;line-height:1.4;}
.noperms{text-align:center;padding:3rem 1rem;color:#6c757d;}
</style>
</head>
<body>
<div class="wrap">
<div style="text-align:right;margin-bottom:1.2rem;">
    <a href="/optometria-inventario/public/index.php?view=logout" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-box-arrow-right me-1"></i>Cerrar sesión
    </a>
</div>
<div class="banner">
    <h2><i class="bi bi-grid-3x3-gap-fill me-2"></i>Bienvenido, <?= htmlspecialchars(explode(' ',$nom)[0]) ?></h2>
    <p>Selecciona una sección para comenzar.</p>
</div>
<?php if(empty($disp)): ?>
<div class="noperms"><i class="bi bi-lock fs-1 d-block mb-3"></i><h5>Sin permisos asignados</h5><p>Contacta al administrador.</p></div>
<?php else: ?>
<div class="grid">
<?php foreach($disp as $m): ?>
<a href="/optometria-inventario/public/<?= htmlspecialchars($m['url']) ?>" class="card-m" style="--c:<?= $m['col'] ?>">
    <div class="ico" style="background:<?= $m['col'] ?>20;color:<?= $m['col'] ?>"><i class="bi <?= $m['ico'] ?>"></i></div>
    <h6><?= htmlspecialchars($m['titulo']) ?></h6>
    <small><?= htmlspecialchars($m['sub']) ?></small>
</a>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
</body>
</html>