<?php
// header.php — Site Público Nipro (UI + SEO/OG + Dark Mode + Interações)

// ======= CONFIG RÁPIDA (ajuste se quiser) =======
$contact_email = $contact_email ?? 'infra@nipro.com.br';
$contact_phone = $contact_phone ?? ''; // ex: '+55 11 1234-5678'
$contact_city  = $contact_city  ?? ''; // ex: 'Sorocaba • SP'
$whatsapp_url  = $whatsapp_url  ?? 'https://wa.me/55XXXXXXXXXXX'; // coloque o número com DDI/DD
// ================================================

// Defaults SEO
$__default_title = 'Nipro Medical Ltda. — Produtos e Soluções Hospitalares';
$__default_desc  = 'Conheça os produtos hospitalares da Nipro: cateteres, AVF, oxigenadores e mais. Qualidade, segurança e suporte.';
$__default_image = '/img/intro_bg.jpg';
$__robots        = 'index,follow';

// SEO por arquivo (meta.php opcional)
$__page = basename($_SERVER['SCRIPT_NAME'] ?? '');
$__req  = ($_SERVER['REQUEST_URI'] ?? '/');
if (file_exists(__DIR__ . '/meta.php')) {
  include __DIR__ . '/meta.php';
  if (isset($META[$__page])) {
    $page_title       = $page_title       ?? ($META[$__page]['title'] ?? null);
    $page_description = $page_description ?? ($META[$__page]['description'] ?? null);
    $page_image       = $page_image       ?? ($META[$__page]['image'] ?? null);
    $page_robots      = $page_robots      ?? ($META[$__page]['robots'] ?? null);
  }
}

// Canonical
if (empty($page_canonical)) {
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host   = $_SERVER['HTTP_HOST'] ?? 'nipro.com.br';
  $page_canonical = $scheme . '://' . $host . $__req;
}

// Finais
$page_title       = $page_title       ?? $__default_title;
$page_description = $page_description ?? $__default_desc;
$page_image       = $page_image       ?? $__default_image;
$page_robots      = $page_robots      ?? $__robots;

// Map para breadcrumb simples
$BC_MAP = [
  'index.php' => 'Início',
  'sobre.php' => 'Sobre',
  'oxig.php'  => 'Oxigenadores',
  'ace.php'   => 'Acessórios',
  'avf.php'   => 'AVF e Cateter',
  'contato.php' => 'Contato',
  'privacidade.php' => 'Privacidade',
];
function bc_label($script, $map) {
  return $map[$script] ?? ucfirst(str_replace(['.php','-','_'],' ', $script));
}
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
  <meta name="robots" content="<?= htmlspecialchars($page_robots) ?>">
  <link rel="canonical" href="<?= htmlspecialchars($page_canonical) ?>">

  <!-- Open Graph / Twitter -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
  <meta property="og:image" content="<?= htmlspecialchars($page_image) ?>">
  <meta property="og:url" content="<?= htmlspecialchars($page_canonical) ?>">
  <meta property="og:site_name" content="Nipro Medical Ltda.">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($page_title) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($page_description) ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars($page_image) ?>">

  <!-- CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="/css/nipro-modern.css" rel="stylesheet">
</head>
<body>
<a class="visually-hidden-focusable position-absolute top-0 start-0 p-2 m-2 bg-body border rounded" href="#conteudo">Pular para o conteúdo</a>

<!-- Topbar de contato -->
<div class="bg-body-tertiary border-bottom py-1 small">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex align-items-center flex-wrap gap-3">
      <?php if ($contact_city): ?><span class="text-secondary"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($contact_city) ?></span><?php endif; ?>
      <?php if ($contact_phone): ?><a class="link-secondary text-decoration-none" href="tel:<?= preg_replace('/\D+/','',$contact_phone) ?>"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($contact_phone) ?></a><?php endif; ?>
      <a class="link-secondary text-decoration-none" href="mailto:<?= htmlspecialchars($contact_email) ?>"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($contact_email) ?></a>
    </div>
    <div class="d-flex align-items-center gap-3">
      <a class="link-secondary" href="https://www.linkedin.com/company/nipro-corporation-global" title="LinkedIn" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
      <a class="link-secondary" href="https://www.youtube.com/@NiproGroup" title="YouTube" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
    </div>
  </div>
</div>

<!-- Navbar -->
<header class="site-nav bg-body border-bottom position-sticky top-0" style="z-index:1020">
  <div class="container d-flex align-items-center justify-content-between py-3">
    <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="/">
      <img src="/img/logo.png" alt="Nipro" height="28">
    </a>

    <nav class="d-none d-lg-flex align-items-center gap-3">
      <a class="nav-link px-2" href="/sobre.php"><i class="bi bi-info-circle me-1"></i> Sobre</a>
      <div class="dropdown">
        <a class="nav-link dropdown-toggle px-2" href="#" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-boxes me-1"></i> Produtos</a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="/oxig.php"><i class="bi bi-heart-pulse me-1"></i> Oxigenadores</a></li>
          <li><a class="dropdown-item" href="/ace.php"><i class="bi bi-droplet-half me-1"></i> Acessórios</a></li>
          <li><a class="dropdown-item" href="/avf.php"><i class="bi bi-diagram-3 me-1"></i> AVF e Cateteres</a></li>
        </ul>
      </div>
      <a class="nav-link px-2" href="/contato.php"><i class="bi bi-chat-dots me-1"></i> Contato</a>
      <a class="nav-link px-2" href="/privacidade.php"><i class="bi bi-shield"></i> Privacidade</a>
    </nav>

    <div class="d-flex align-items-center gap-2">
      <a class="btn btn-sm btn-primary d-none d-md-inline-flex" href="/contato.php"><i class="bi bi-send me-1"></i> Fale Conosco</a>
      <button id="themeToggle" class="btn btn-sm btn-outline-primary" title="Alternar tema">
        <i class="bi bi-moon-stars-fill" id="iconDark"></i>
        <i class="bi bi-sun-fill d-none" id="iconLight"></i>
      </button>
      <button class="navbar-toggler d-lg-none btn btn-outline-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNav" aria-label="Abrir menu">
        <i class="bi bi-list"></i>
      </button>
    </div>
  </div>
</header>

<!-- Offcanvas mobile -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNav">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="list-unstyled fs-6">
      <li><a class="d-block py-2 text-decoration-none" href="/sobre.php"><i class="bi bi-info-circle me-1"></i> Sobre</a></li>
      <li class="mt-2 fw-semibold text-secondary"><i class="bi bi-boxes me-1"></i> Produtos</li>
      <li><a class="d-block py-2 text-decoration-none" href="/oxig.php">• Oxigenadores</a></li>
      <li><a class="d-block py-2 text-decoration-none" href="/ace.php">• Cateteres</a></li>
      <li><a class="d-block py-2 text-decoration-none" href="/avf.php">• AVF</a></li>
      <li class="mt-3"><a class="d-block py-2 text-decoration-none" href="/contato.php"><i class="bi bi-chat-dots me-1"></i> Contato</a></li>
      <li class="mt-3"><a class="d-block py-2 text-decoration-none" href="/privacidade.php"><i class="bi bi-shield-lock me-1"></i> Privacidade</a></li>
    </ul>
  </div>
</div>

<!-- Modal de Busca -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="siteSearchForm" action="https://www.google.com/search" method="get" target="_blank" rel="noopener">
      <div class="modal-header">
        <h5 class="modal-title" id="searchLabel"><i class="bi bi-search me-2"></i>Buscar no site</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <input type="text" class="form-control form-control-lg" name="q" placeholder="Digite sua busca..." required>
        <!-- O domínio é prefixado via JS: site:seu-dominio termo -->
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary"><i class="bi bi-arrow-right-circle me-1"></i> Pesquisar</button>
      </div>
    </form>
  </div>
</div>

<!-- Breadcrumb (auto) -->
<?php
$parts = array_values(array_filter(explode('/', parse_url($__req, PHP_URL_PATH))));
$crumbs = [];
$accum = '';
foreach ($parts as $p) {
  $accum .= '/'.$p;
  $crumbs[] = ['href'=>$accum, 'label'=>bc_label($p, $BC_MAP)];
}
?>
<nav class="container" aria-label="breadcrumb">
  <ol class="breadcrumb small my-2">
    <li class="breadcrumb-item"><a href="/"><i class="bi bi-house-door"></i> Início</a></li>
    <?php foreach ($crumbs as $i => $c): ?>
      <?php if ($i < count($crumbs)-1): ?>
        <li class="breadcrumb-item"><a href="<?= htmlspecialchars($c['href']) ?>"><?= htmlspecialchars($c['label']) ?></a></li>
      <?php else: ?>
        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($c['label']) ?></li>
      <?php endif; ?>
    <?php endforeach; ?>
  </ol>
</nav>

<main id="conteudo" class="py-4">
  <div class="container">