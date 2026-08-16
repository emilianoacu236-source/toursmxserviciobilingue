document.addEventListener('DOMContentLoaded', () => {

    const header = document.querySelector('.header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 30) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    
    const langBtns = document.querySelectorAll('.lang-btn');
    langBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const selectedLang = e.target.getAttribute('data-lang');
            const url = new URL(window.location.href);
            url.searchParams.set('lang', selectedLang);
            window.location.href = url.toString();
        });
    });

let currentImages = [];
let currentIndex = 0;


const lightbox = document.createElement('div');
lightbox.className = 'lightbox-overlay';
lightbox.innerHTML = `
    <span class="lightbox-close">&times;</span>
    <button class="lightbox-prev">&#10094;</button>
    <img src="" alt="Foto Tour" class="lightbox-img">
    <button class="lightbox-next">&#10095;</button>
`;
document.body.appendChild(lightbox);

const lightboxImg = lightbox.querySelector('.lightbox-img');
const lightboxClose = lightbox.querySelector('.lightbox-close');
const btnPrev = lightbox.querySelector('.lightbox-prev');
const btnNext = lightbox.querySelector('.lightbox-next');

// Abrir la galería al hacer clic en "Ver Tour"
document.querySelectorAll('.open-gallery').forEach(button => {
    button.addEventListener('click', () => {
        currentImages = JSON.parse(button.getAttribute('data-images'));
        currentIndex = 0;
        showImage(currentIndex);
        lightbox.classList.add('active');
    });
});

function showImage(index) {
    if (currentImages.length > 0) {
        lightboxImg.src = currentImages[index];
    }
}

// Navegación entre fotos
btnNext.addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % currentImages.length;
    showImage(currentIndex);
});

btnPrev.addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
    showImage(currentIndex);
});

// Cerrar visor
lightboxClose.addEventListener('click', () => lightbox.classList.remove('active'));
lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) lightbox.classList.remove('active');
});
   
    const counters = document.querySelectorAll('.stat-number');
    let animated = false;

    const startCounters = () => {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            let current = 0;
            const increment = target / 50;

            const updateCount = () => {
                current += increment;
                if (current < target) {
                    counter.innerText = Math.ceil(current) + '+';
                    setTimeout(updateCount, 30);
                } else {
                    counter.innerText = target + '+';
                }
            };
            updateCount();
        });
    };

    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        window.addEventListener('scroll', () => {
            const rect = statsSection.getBoundingClientRect();
            if (rect.top <= window.innerHeight * 0.8 && !animated) {
                startCounters();
                animated = true;
            }
        });
    }

   
    const galleryAnchors = document.querySelectorAll('.gallery-grid a');
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox-overlay';
    lightbox.innerHTML = `
        <span class="lightbox-close">&times;</span>
        <img src="" alt="Ampliada" class="lightbox-img">
    `;
    document.body.appendChild(lightbox);

    const lightboxImg = lightbox.querySelector('.lightbox-img');
    const lightboxClose = lightbox.querySelector('.lightbox-close');

    galleryAnchors.forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            e.preventDefault();
            lightboxImg.src = anchor.getAttribute('href');
            lightbox.classList.add('active');
        });
    });

    lightboxClose.addEventListener('click', () => lightbox.classList.remove('active'));
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) lightbox.classList.remove('active');
    });


    const contactForm = document.querySelector('#contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(contactForm);
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            try {
                const response = await fetch('send-contact.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.status === 'success') {
                    alert(result.message);
                    contactForm.reset();
                } else {
                    alert(result.message);
                }
            } catch (error) {
                alert('Ocurrió un error al enviar el mensaje.');
            } finally {
                submitBtn.disabled = false;
            }
        });
    }
});
// --- GALERÍA POPUP / LIGHTBOX ---
document.addEventListener('DOMContentLoaded', () => {
    // 1. Crear el contenedor modal si no existe
    let lightbox = document.querySelector('.lightbox-overlay');
    if (!lightbox) {
        lightbox = document.createElement('div');
        lightbox.className = 'lightbox-overlay';
        lightbox.innerHTML = `
            <span class="lightbox-close">&times;</span>
            <button class="lightbox-prev">&#10094;</button>
            <img src="" alt="Foto Tour" class="lightbox-img">
            <button class="lightbox-next">&#10095;</button>
        `;
        document.body.appendChild(lightbox);
    }

    const lightboxImg = lightbox.querySelector('.lightbox-img');
    const lightboxClose = lightbox.querySelector('.lightbox-close');
    const btnPrev = lightbox.querySelector('.lightbox-prev');
    const btnNext = lightbox.querySelector('.lightbox-next');

    let currentImages = [];
    let currentIndex = 0;

    function showImage(index) {
        if (currentImages.length > 0) {
            lightboxImg.src = currentImages[index];
        }
    }

    // --- MANEJADOR DE GALERÍA DIRECTO ---
document.addEventListener('click', function (e) {
    // Si el elemento cliqueado es el botón o está dentro de él
    const btn = e.target.closest('.open-gallery');
    if (!btn) return;

    e.preventDefault();
    
    // Obtener la lista de imágenes desde el atributo
    const imagesAttr = btn.getAttribute('data-images');
    if (!imagesAttr) return;

    const images = JSON.parse(imagesAttr);
    if (!images || images.length === 0) return;

    // Crear o reutilizar la ventana modal
    let modal = document.getElementById('tour-lightbox-modal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'tour-lightbox-modal';
        modal.style.cssText = 'position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.92);z-index:999999;display:flex;align-items:center;justify-content:center;';
        modal.innerHTML = `
            <span id="lb-close" style="position:absolute;top:20px;right:35px;color:#fff;font-size:40px;cursor:pointer;font-weight:bold;">&times;</span>
            <button id="lb-prev" style="position:absolute;left:20px;color:#fff;background:rgba(255,255,255,0.2);border:none;font-size:35px;padding:10px 20px;border-radius:5px;cursor:pointer;">&#10094;</button>
            <img id="lb-img" src="" style="max-width:85%;max-height:85vh;border-radius:8px;box-shadow:0 0 20px rgba(0,0,0,0.8);">
            <button id="lb-next" style="position:absolute;right:20px;color:#fff;background:rgba(255,255,255,0.2);border:none;font-size:35px;padding:10px 20px;border-radius:5px;cursor:pointer;">&#10095;</button>
        `;
        document.body.appendChild(modal);
    }

    let currentIdx = 0;
    const imgElem = modal.querySelector('#lb-img');
    const updateImage = () => { imgElem.src = images[currentIdx]; };

    updateImage();
    modal.style.display = 'flex';

    // Controles de navegación
    modal.querySelector('#lb-next').onclick = (evt) => {
        evt.stopPropagation();
        currentIdx = (currentIdx + 1) % images.length;
        updateImage();
    };

    modal.querySelector('#lb-prev').onclick = (evt) => {
        evt.stopPropagation();
        currentIdx = (currentIdx - 1 + images.length) % images.length;
        updateImage();
    };

    modal.querySelector('#lb-close').onclick = () => { modal.style.display = 'none'; };
    modal.onclick = (evt) => { if (evt.target === modal) modal.style.display = 'none'; };
});

    // 3. Flechas Siguiente y Anterior
    btnNext.addEventListener('click', (e) => {
        e.stopPropagation();
        currentIndex = (currentIndex + 1) % currentImages.length;
        showImage(currentIndex);
    });

    btnPrev.addEventListener('click', (e) => {
        e.stopPropagation();
        currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
        showImage(currentIndex);
    });

    // 4. Cerrar
    lightboxClose.addEventListener('click', () => lightbox.classList.remove('active'));
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) lightbox.classList.remove('active');
    });
});
function enviarWhatsApp(event) {
    event.preventDefault(); // Evita que la página se recargue

    // Tu número receptor (521 + tus 10 dígitos)
    const numeroTelefono = "5566281629"; 

    // Capturamos el texto escrito por el cliente
    const nombre = document.getElementById('nombre').value;
    const correo = document.getElementById('correo').value;
    const telefono = document.getElementById('telefono').value;
    const mensaje = document.getElementById('mensaje').value;

    // Armamos el texto del mensaje
    let texto = `*Nuevo mensaje desde la web Tours MX*\n\n`;
    texto += `*Nombre:* ${nombre}\n`;
    texto += `*Correo:* ${correo}\n`;
    if (telefono) texto += `*Teléfono:* ${telefono}\n`;
    texto += `*Mensaje:* ${mensaje}`;

    // Creamos el enlace seguro y lo abrimos
    const url = `https://wa.me/${numeroTelefono}?text=${encodeURIComponent(texto)}`;
    window.open(url, '_blank');
}
document.querySelectorAll('.lang-btn').forEach(button => {
    button.addEventListener('click', () => {
        const selectedLang = button.getAttribute('data-lang');
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('lang', selectedLang);
        window.location.href = currentUrl.toString();
    });
});
// Detecta el clic en los botones de idioma
document.querySelectorAll('.lang-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Lee el idioma asignado en data-lang="es" o data-lang="en"
        const selectedLang = this.getAttribute('data-lang');
        
        // Obtiene la URL actual y le cambia/agrega el parámetro ?lang=
        const url = new URL(window.location.href);
        url.searchParams.set('lang', selectedLang);
        
        // Redirige la página con el nuevo idioma
        window.location.href = url.toString();
    });
});