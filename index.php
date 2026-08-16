<?php 

require_once 'includes/languages.php';
require_once 'includes/data.php';

$phone_whatsapp = "5215566281629";
$ws_url = "https://wa.me/" . $phone_whatsapp . "?text=" . urlencode("Hola, me interesa solicitar informes sobre un tour.");
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <link rel="icon" type="image/jpeg" href="img/logo.jpeg">
    <link rel="shortcut icon" type="image/jpeg" href="img/logo.jpeg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Tours MX — Tu Puerta Bilingüe a los Pueblos Mágicos</title>
    
    
    
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

  
  </div>
    <header class="header">
        <a href="index.php?lang=<?= $lang ?>" class="logo">
          
            <img src="img/logo.jpeg" alt="Tours MX">
        </a>
        <nav class="nav-menu">
            <a href="index.php?lang=<?= $lang ?>" class="nav-link"><?= __('nav_home') ?></a>
            <a href="#tours" class="nav-link"><?= __('nav_tours') ?></a>
            <a href="#services" class="nav-link"><?= __('nav_services') ?></a>
            <a href="#about" class="nav-link"><?= __('nav_about') ?></a>
            <a href="#contact" class="nav-link"><?= __('nav_contact') ?></a>
        </nav>
        <div class="header-actions">
            <div class="lang-selector">
                <a href="?lang=es" class="lang-btn <?= $lang === 'es' ? 'active' : '' ?>">ES</a>
<a href="?lang=en" class="lang-btn <?= $lang === 'en' ? 'active' : '' ?>">EN</a>
            </div>
            <a href="<?= $ws_url ?>" target="_blank" class="btn btn-whatsapp">WhatsApp</a>
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <span class="badge-tag"><?= __('hero_badge') ?></span>
            <h1 class="hero-title"><?= __('hero_title') ?></h1>
            <p class="hero-description"><?= __('hero_desc') ?></p>
            <div class="hero-buttons">
                <a href="#tours" class="btn btn-primary"><?= __('btn_explore') ?></a>
                <a href="#contact" class="btn btn-outline"><?= __('btn_contact') ?></a>
            </div>
        </div>
    </section>
<section class="section" id="tours">
    <div class="grid-cards">
        <?php foreach ($toursData as $tour): ?>
            <?php 
                $rawImages = $tour['images'] ?? $tour['image'] ?? 'img/placeholder.webp';
                $imagesList = is_array($rawImages) ? $rawImages : [$rawImages];
                $jsonImages = htmlspecialchars(json_encode($imagesList), ENT_QUOTES, 'UTF-8');
            ?>
            <div class="tour-card" 
                 onclick="openTourModal(this)" 
                 data-images="<?= $jsonImages ?>" 
                 style="cursor: pointer;">
                 
                <div class="tour-image-wrap">
                    <img src="<?= $imagesList[0] ?>" alt="<?= htmlspecialchars($tour['title']) ?>">
                    <span class="photo-count-badge"><?= count($imagesList) ?> fotos</span>
                </div>

                <div class="tour-info">
                    <h3 class="tour-title"><?= htmlspecialchars($tour['title']) ?></h3>
                    <div class="tour-meta">
                        <span><?= $tour['category'] ?></span>
                        </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
</section>

    <section class="section stats-section" id="about">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number" data-target="7">10</div>
                <div class="stat-label">Destinos</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-target="500">500</div>
                <div class="stat-label">Clientes Felices</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-target="2">2</div>
                <div class="stat-label">Idiomas</div>
            </div>
        </div>
    </section>

    <section class="section contact-section" id="contact">
        <h2 style="text-align: center;"><?= __('form_title') ?></h2>
       <br> <p style="text-align: center; color: var(--text-muted); margin-top: 0.5rem;"><?= __('form_desc') ?></p>
<a href="https://instagram.com/mexico.tours.bilingue" target="_blank" class="btn btn-instagram">Instagram</a><br>
    <a href="https://tiktok.com/@mexico.tours.bilingue" target="_blank" class="btn btn-tiktok">TikTok</a><br>
    <a href="<?= $ws_url ?>" target="_blank" class="btn btn-whatsapp">WhatsApp</a>
        
    </section>
<section class="section" id="services">
    <div style="text-align: center; margin-bottom: 3rem;">
        <span class="section-subtitle"><?= __('services_subtitle') ?></span>
        <h2 class="section-title"><?= __('services_title') ?></h2>
    </div>

    <div class="grid-cards">
        <div class="stat-item">
            <h3><?= __('service_1_title') ?></h3>
            <p><?= __('service_1_desc') ?></p>
        </div>

        <div class="stat-item">
            <h3><?= __('service_2_title') ?></h3>
            <p><?= __('service_2_desc') ?></p>
        </div>

        <div class="stat-item">
            <h3><?= __('service_3_title') ?></h3>
            <p><?= __('service_3_desc') ?></p>
        </div>

        <div class="stat-item">
            <h3><?= __('service_4_title') ?></h3>
            <p><?= __('service_4_desc') ?></p>
        </div>
    </div>
</section>
    </div>
    <div class="header-actions">
    <div class="lang-selector">
        <button class="lang-btn <?= $lang === 'es' ? 'active' : '' ?>" data-lang="es">ES</button>
        <button class="lang-btn <?= $lang === 'en' ? 'active' : '' ?>" data-lang="en">EN</button>
    </div>

    
</div>
</section>
    <script src="js/main.js"></script>
    <div id="custom-lightbox" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.92); z-index:999999; align-items:center; justify-content:center;">
    <span onclick="closeTourModal()" style="position:absolute; top:20px; right:30px; color:#fff; font-size:40px; cursor:pointer; font-weight:bold; z-index:1000000;">&times;</span>
    <button onclick="prevTourImg(event)" style="position:absolute; left:20px; color:#fff; background:rgba(255,255,255,0.2); border:none; font-size:30px; padding:10px 20px; border-radius:50%; cursor:pointer; z-index:1000000;">&#10094;</button>
    <img id="custom-lightbox-img" src="" style="max-width:85%; max-height:85vh; border-radius:8px; box-shadow:0 0 20px rgba(0,0,0,0.8); object-fit:contain;">
    <button onclick="nextTourImg(event)" style="position:absolute; right:20px; color:#fff; background:rgba(255,255,255,0.2); border:none; font-size:30px; padding:10px 20px; border-radius:50%; cursor:pointer; z-index:1000000;">&#10095;</button>
</div>

<script>
let modalImages = [];
let modalIndex = 0;

function openTourModal(btn) {
    try {
        const rawData = btn.getAttribute('data-images');
        modalImages = JSON.parse(rawData);
        if (modalImages && modalImages.length > 0) {
            modalIndex = 0;
            updateModalImg();
            document.getElementById('custom-lightbox').style.display = 'flex';
        }
    } catch (e) {
        console.error("Error al cargar imágenes:", e);
    }
}

function updateModalImg() {
    document.getElementById('custom-lightbox-img').src = modalImages[modalIndex];
}

function nextTourImg(e) {
    e.stopPropagation();
    modalIndex = (modalIndex + 1) % modalImages.length;
    updateModalImg();
}

function prevTourImg(e) {
    e.stopPropagation();
    modalIndex = (modalIndex - 1 + modalImages.length) % modalImages.length;
    updateModalImg();
}

function closeTourModal() {
    document.getElementById('custom-lightbox').style.display = 'none';
}
</script>
</body>
</html>