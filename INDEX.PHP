<?php
/*
  index.php - Single-file portfolio (HTML + CSS + JS + PHP)
  Instructions:
  - Save this file as index.php on a PHP-capable server (shared hosting, XAMPP, MAMP, etc.).
  - Replace placeholder images (in /assets/) with your own images and update portfolio items below.
  - Edit $to_email in the contact form section to your email address.
*/

// --- Contact form handling ---
$contact_success = false;
$contact_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $contact_error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contact_error = 'Please enter a valid email address.';
    } else {
        $to_email = 'you@example.com'; // <-- REPLACE with your email
        $subject = "Portfolio contact from $name";
        $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $name <$email>";

        // Try PHP mail(); if not available, fall back to saving to messages.txt
        if (@mail($to_email, $subject, $body, $headers)) {
            $contact_success = true;
        } else {
            // fallback: append to a messages.txt file (ensure web server can write)
            $entry = date('Y-m-d H:i:s') . "\n" . $subject . "\n" . $body . "\n----\n";
            if (@file_put_contents(__DIR__ . '/messages.txt', $entry, FILE_APPEND)) {
                $contact_success = true;
            } else {
                $contact_error = 'Failed to send message. Please try again later.';
            }
        }
    }
}

?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
  <title>Muhammad Ayan — Portfolio</title>
  <meta name="description" content="Web Developer · Graphic Designer · Video Editor · WordPress Expert">
  <style>
    /* Simple, modern CSS — edit to match your brand colors */
    :root{--bg:#0f1724;--card:#0b1220;--muted:#9aa4b2;--accent:#06b6d4;--glass:rgba(255,255,255,0.03)}
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter, ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;background:linear-gradient(180deg,var(--bg),#071026);color:#e6eef6;line-height:1.5}
    header{padding:28px 20px;display:flex;align-items:center;justify-content:space-between;gap:16px}
    .brand{display:flex;align-items:center;gap:12px}
    .logo{width:56px;height:56px;border-radius:12px;background:linear-gradient(135deg,var(--accent),#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:700}
    nav a{color:var(--muted);text-decoration:none;margin-left:14px}
    main{max-width:1100px;margin:28px auto;padding:20px}
    .hero{display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:center}
    .card{background:var(--card);padding:20px;border-radius:14px;box-shadow:0 6px 16px rgba(2,6,23,0.6)}
    h1{margin:0 0 8px;font-size:28px}
    .roles{color:var(--accent);font-weight:600}
    .skills{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
    .chip{background:var(--glass);padding:6px 10px;border-radius:999px;color:var(--muted);font-size:13px}
    .meta{color:var(--muted);margin-top:12px}

    /* Portfolio grid - Adjusted for better responsiveness */
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;margin-top:20px}
    .item{position:relative;border-radius:10px;overflow:hidden;min-height:150px;background:#071226;transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer;}
    .item:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4); } /* Added hover effect */
    .item img{width:100%;height:220px;object-fit:cover;display:block} /* Set fixed height for uniformity */
    .item .overlay{position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0),rgba(0,0,0,0.8));display:flex;align-items:end;padding:12px;color:#fff}

    /* Contact */
    form{display:grid;gap:10px}
    input,textarea{background:#051122;border:1px solid rgba(255,255,255,0.04);padding:12px;border-radius:8px;color:#eaf3ff}
    button{background:var(--accent);border:none;padding:12px 14px;border-radius:10px;color:#012427;font-weight:700;cursor:pointer}

    footer{max-width:1100px;margin:36px auto;padding:20px;color:var(--muted);font-size:14px}

    /* SLIDER/MODAL STYLES (NEW) */
    #slider-modal {
        position: fixed;
        inset: 0;
        z-index: 1000; /* Ensure it's on top */
        background-color: rgba(0, 0, 0, 0.95);
        display: none; /* Controlled by JS */
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    #slider-modal.active {
        display: flex;
        opacity: 1;
    }
    .slider-container {
        width: 100%;
        max-width: 1200px;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .slider-image-wrapper {
        position: relative;
        width: 100%;
        max-width: 90vw; /* Responsive width */
        aspect-ratio: 4/3; /* Common aspect ratio for projects */
        background-color: #000;
        border-radius: 10px;
        box-shadow: 0 0 40px rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 10px;
    }
    #slider-image {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
        transition: opacity 0.1s ease-out;
    }
    .slider-control {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.1);
        border: none;
        padding: 12px;
        color: white;
        font-size: 24px;
        cursor: pointer;
        border-radius: 50%;
        transition: background 0.2s;
        z-index: 10;
    }
    .slider-control:hover {
        background: rgba(255, 255, 255, 0.3);
    }
    #prev-btn { left: 15px; }
    #next-btn { right: 15px; }
    #close-modal-btn {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 30px;
        color: white;
        background: none;
        border: none;
        cursor: pointer;
        z-index: 11;
        opacity: 0.8;
        transition: opacity 0.2s;
    }
    #close-modal-btn:hover {
        opacity: 1;
        color: var(--accent);
    }
    #image-counter {
        position: absolute;
        bottom: 10px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 4px 10px;
        border-radius: 10px;
        font-size: 14px;
    }

    /* Responsive */
    @media (max-width:880px){.hero{grid-template-columns:1fr}header{flex-direction:column;align-items:flex-start}.logo{width:48px;height:48px}}
    @media (max-width: 600px) {
        .slider-control { padding: 8px; font-size: 20px; }
        #prev-btn { left: 5px; }
        #next-btn { right: 5px; }
    }
  </style>
</head>
<body>
  <header>
    <div class="brand">
      <div class="logo">MA</div>
      <div>
        <div style="font-weight:700">Muhammad Ayan</div>
        <div style="font-size:13px;color:var(--muted)">Web Developer · Graphic Designer · Video Editor · WordPress</div>
      </div>
    </div>
    <nav>
      <a href="#portfolio">Portfolio</a>
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  
  <main>
    <section class="hero">
      <div class="card">
        <h1>Hello — I'm <span style="color:var(--accent)">Muhammad</span></h1>
        <div class="roles">Full‑stack Web Developer & Creative Specialist</div>
        <p class="meta">I build modern, responsive websites and digital content. My skillset spans front-end and back-end web development, WordPress, graphic design and video editing. Below are selected works — click any item to view details.</p>

        <div class="skills">
          <div class="chip">HTML</div>
          <div class="chip">CSS</div>
          <div class="chip">JavaScript</div>
          <div class="chip">PHP</div>
          <div class="chip">WordPress</div>
          <div class="chip">Adobe Photoshop</div>
          <div class="chip">Illustrator</div>
          <div class="chip">Premiere Pro</div>
        </div>

        <div style="margin-top:18px">
          <a href="#contact" style="text-decoration:none"><button>Hire me / Contact</button></a>
        </div>
      </div>

      <aside class="card">
        <h3>Quick stats</h3>
        <ul style="color:var(--muted);padding-left:18px">
          <li>5+ Years experience in web & design</li>
          <li>WordPress sites built: 25+</li>
          <li>Video projects edited: 50+</li>
        </ul>
        <div style="margin-top:12px;color:var(--muted)">
          <strong>Available for:</strong>
          <div>Freelance, Remote work, Short-term contracts</div>
        </div>
      </aside>
    </section>

    <section id="portfolio" style="margin-top:28px">
      <h2 style="margin:0 0 8px">Portfolio</h2>
      <p style="color:var(--muted);margin-top:0">Selected projects across web, branding and video. Replace these with your screenshots and project links.</p>

      <div class="grid">
        <!-- Portfolio item 1: External Link (Stays as is) -->
        <a href="https://octawolf.com/" target = _blank>
        <div class="item card" tabindex="0" data-title="E-Commerce Site" data-desc="Full WooCommerce build with custom theme">
          <img src="assets/Capture.PNG" alt="E-Commerce Site Sample">
          <div class="overlay"><div><strong>E-Commerce Site</strong><div style="font-size:13px;color:#d6eaf0">WordPress · WooCommerce</div></div></div>
        </div></a>

        <!-- Portfolio item 2: SLIDER CARD (NEW FUNCTIONALITY) -->
        <div class="item card" tabindex="0" 
             data-title="Branding & Logo" 
            
             data-images='["http://localhost/portfolio/assets/2_imresizer.jpg", "http://localhost/portfolio/assets/3_imresizer.jpg", "http://localhost/portfolio/assets/4_imresizer.jpg", "http://localhost/portfolio/assets/5_imresizer.jpg","http://localhost/portfolio/assets/6_imresizer.jpg","http://localhost/portfolio/assets/8_imresizer.jpg"]'>
          <img src="assets/2.PNG" alt="Branding sample5">
          <div class="overlay"><div><strong>Branding & Logo</strong><div style="font-size:13px;color:#d6eaf0">Graphic Design</div></div></div>
        </div>

       <!-- Portfolio item 3: Promo Video (Playable Video Card) -->
<div class="item card video-item" tabindex="0">
  
  <div class="video-container">
    <video class="portfolio-video" loop muted playsinline preload="metadata">
      <source src="http://localhost/portfolio/assets/11.mp4" type="video/mp4">
    </video>
    
    <div class="video-play-button">
      <svg width="50" height="50" viewBox="0 0 50 50" fill="none">
        <circle cx="25" cy="25" r="24" fill="rgba(0,0,0,0.7)" stroke="white" stroke-width="2"/>
        <polygon points="18,15 18,35 35,25" fill="white"/>
      </svg>
    </div>
    
    <div class="video-indicator">
      <span>▶</span> Video Editing
    </div>
  </div>

  <div class="overlay">
    <div>
      <strong>Video Editing</strong>
      <div style="font-size:13px;color:#d6eaf0">30s social video edit</div>
    </div>
  </div>
</div>
<style>
  /* Video Card Specific Styles */
.video-item {
  position: relative;
}

.video-container {
  position: relative;
  width: 100%;
  height: 220px;
  overflow: hidden;
}

.portfolio-video {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 10px 10px 0 0;
  transition: transform 0.3s ease;
}

.video-item:hover .portfolio-video {
  transform: scale(1.05);
}

.video-play-button {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  cursor: pointer;
  opacity: 0.9;
  transition: opacity 0.3s ease, transform 0.3s ease;
  z-index: 2;
}

.video-play-button:hover {
  opacity: 1;
  transform: translate(-50%, -50%) scale(1.1);
}

.video-indicator {
  position: absolute;
  top: 10px;
  right: 10px;
  background: rgba(0, 0, 0, 0.7);
  color: white;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 12px;
  z-index: 2;
}

/* Video controls in slider */
#slider-video {
  width: 100%;
  height: 100%;
  max-width: 90vw;
  max-height: 80vh;
  border-radius: 10px;
}

.video-controls {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 10px;
  background: rgba(0, 0, 0, 0.7);
  padding: 10px;
  border-radius: 20px;
  z-index: 10;
}

.video-control-btn {
  background: none;
  border: none;
  color: white;
  cursor: pointer;
  padding: 5px 10px;
  border-radius: 5px;
  transition: background 0.3s ease;
}

.video-control-btn:hover {
  background: rgba(255, 255, 255, 0.2);
}
</style>
<script>
  // Update the openModal function to handle videos
function openModal(cardElement) {
    // Check if the card is wrapped in an external link (<a> tag)
    if (cardElement.closest('a') !== null) {
        // If it's a link, let the browser handle the navigation
        return; 
    }

    const imagesJson = cardElement.getAttribute('data-images');
    const title = cardElement.getAttribute('data-title');
    const desc = cardElement.getAttribute('data-desc');
    
    if (!imagesJson) {
        console.error("No 'data-images' found. This card is not set up for the slider.");
        return;
    }

    try {
        currentImages = JSON.parse(imagesJson);
    } catch (e) {
        console.error("Could not parse data-images JSON:", e);
        currentImages = [];
        return;
    }

    modalTitle.textContent = title || 'Project Showcase';
    modalDesc.textContent = desc || 'A detailed look at the project.';
    currentIndex = 0; 
    
    updateSlider();
    
    sliderModal.style.display = 'flex';
    setTimeout(() => {
        sliderModal.classList.add('active');
    }, 10);
    document.body.style.overflow = 'hidden'; 
}

// Update the updateSlider function to handle videos
function updateSlider() {
    if (currentImages.length === 0) return;
    
    const currentMedia = currentImages[currentIndex];
    const isVideo = currentMedia.toLowerCase().endsWith('.mp4') || 
                   currentMedia.toLowerCase().endsWith('.webm') || 
                   currentMedia.toLowerCase().endsWith('.ogg');
    
    // Clear previous content
    sliderImageWrapper.innerHTML = '';
    
    if (isVideo) {
        // Create video element
        const videoElement = document.createElement('video');
        videoElement.id = 'slider-video';
        videoElement.src = currentMedia;
        videoElement.controls = true;
        videoElement.autoplay = true;
        videoElement.style.width = '100%';
        videoElement.style.height = '100%';
        videoElement.style.objectFit = 'contain';
        
        sliderImageWrapper.appendChild(videoElement);
        
        // Add custom video controls
        const videoControls = document.createElement('div');
        videoControls.className = 'video-controls';
        videoControls.innerHTML = `
            <button class="video-control-btn" onclick="togglePlayPause(this)">⏯</button>
            <button class="video-control-btn" onclick="restartVideo()">↺</button>
            <button class="video-control-btn" onclick="toggleMute(this)">🔊</button>
        `;
        sliderImageWrapper.appendChild(videoControls);
        
    } else {
        // Handle images as before
        const imgElement = document.createElement('img');
        imgElement.id = 'slider-image';
        imgElement.src = currentMedia;
        imgElement.alt = `${modalTitle.textContent} Image ${currentIndex + 1}`;
        imgElement.style.opacity = '1';
        
        sliderImageWrapper.appendChild(imgElement);
    }
    
    imageCounter.textContent = `${currentIndex + 1} / ${currentImages.length}`;
}

// Video control functions
function togglePlayPause(button) {
    const video = document.getElementById('slider-video');
    if (video.paused) {
        video.play();
        button.textContent = '⏸';
    } else {
        video.pause();
        button.textContent = '⏯';
    }
}

function restartVideo() {
    const video = document.getElementById('slider-video');
    video.currentTime = 0;
    video.play();
}

function toggleMute(button) {
    const video = document.getElementById('slider-video');
    video.muted = !video.muted;
    button.textContent = video.muted ? '🔇' : '🔊';
}

// Add click to play functionality for video cards
document.addEventListener('DOMContentLoaded', function() {
    const videoCards = document.querySelectorAll('.video-item');
    
    videoCards.forEach(card => {
        const video = card.querySelector('.portfolio-video');
        const playButton = card.querySelector('.video-play-button');
        
        if (video && playButton) {
            // Click play button to play video
            playButton.addEventListener('click', function(e) {
                e.stopPropagation();
                video.play();
                playButton.style.opacity = '0';
            });
            
            // Click video to toggle play/pause
            video.addEventListener('click', function(e) {
                e.stopPropagation();
                if (video.paused) {
                    video.play();
                    playButton.style.opacity = '0';
                } else {
                    video.pause();
                    playButton.style.opacity = '0.9';
                }
            });
            
            // Show play button when video ends
            video.addEventListener('ended', function() {
                playButton.style.opacity = '0.9';
            });
            
            // Show play button when video is paused
            video.addEventListener('pause', function() {
                playButton.style.opacity = '0.9';
            });
        }
    });
});
</script>


        <!-- Portfolio item 4: External Link (Stays as is) -->
        <a href="https://arstudio.kesug.com/?i=1" target = _blank><div class="item card" tabindex="0" data-title="Portfolio Site" data-desc="Personal Website built with PHP + JS">
          <img src="assets/Capture1.PNG" alt="">
          <div class="overlay"><div><strong>Portfolio Site</strong><div style="font-size:13px;color:#d6eaf0">HTML · CSS · PHP</div></div></div>
        </div></a>
      </div>

      <!-- OLD lightbox / details modal REMOVED from here. The new one is at the bottom of the body. -->

    </section>

    <section id="about" style="margin-top:28px">
      <div class="card">
        <h2>About</h2>
        <p style="color:var(--muted)">I'm a web developer and creative specialist who focuses on building fast, accessible websites and compelling visuals. I work across the stack — from HTML/CSS/JS front‑end to PHP back‑end and WordPress. I also create brand assets and edit promotional video content for clients.</p>

        <h3 style="margin-top:12px">Tools & workflows</h3>
        <div style="color:var(--muted)">
          VS Code · Git · Node.js (build tooling) · PHP 7/8 · MySQL · WordPress · Figma · Adobe Suite · Premiere Pro
        </div>
      </div>
    </section>

    <section id="contact" style="margin-top:28px">
      <div class="card">
        <h2>Contact</h2>

        <?php if ($contact_success): ?>
          <div style="background:rgba(6,182,212,0.12);padding:12px;border-radius:8px;color:var(--accent)">Thanks — your message was sent successfully.</div>
        <?php else: ?>
          <?php if ($contact_error): ?>
            <div style="background:rgba(255,80,80,0.08);padding:10px;border-radius:8px;color:#ff9b9b;margin-bottom:10px"><?=htmlspecialchars($contact_error)?></div>
          <?php endif; ?>

          <form method="post" novalidate>
            <input name="name" placeholder="Your name" value="<?=htmlspecialchars($_POST['name'] ?? '')?>">
            <input name="email" placeholder="Your email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>">
            <textarea name="message" rows="5" placeholder="Tell me about your project"><?=htmlspecialchars($_POST['message'] ?? '')?></textarea>
            <button name="contact_submit" type="submit">Send message</button>
          </form>
        <?php endif; ?>

      </div>
    </section>

  </main>

  <footer>
    <div style="max-width:1100px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;gap:12px">
      <div>© <?=date('Y')?> Muhammad Ayan</div>
      <div style="color:var(--muted)">Follow: <a href="#" style="color:var(--muted);text-decoration:none;margin-left:8px">LinkedIn</a> • <a href="#" style="color:var(--muted);text-decoration:none;margin-left:8px">Dribbble</a> • <a href="#" style="color:var(--muted);text-decoration:none;margin-left:8px">YouTube</a></div>
    </div>
  </footer>


  <!-- Full-Screen Modal for Slider (NEW) -->
  <div id="slider-modal">
    
    <button id="close-modal-btn" aria-label="Close slider">
        &times;
    </button>

    <div class="slider-container">

        <!-- Title and Description -->
        <div style="text-align:center; margin-bottom:15px; padding:10px;">
            <h2 id="modal-title" style="font-size:32px; font-weight:700; color:white; margin:0;"></h2>
            <p id="modal-desc" style="font-size:18px; color:var(--muted); margin-top:5px;"></p>
        </div>

        <!-- Image Area and Controls -->
        <div class="slider-image-wrapper">
            
            <!-- Previous Button -->
            <button id="prev-btn" class="slider-control" aria-label="Previous image">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>

            <!-- Next Button -->
            <button id="next-btn" class="slider-control" aria-label="Next image">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
            
            <!-- Main Slider Image -->
            <img id="slider-image" src="" alt="Project Image" style="opacity: 0;">
            
            <!-- Image Counter -->
            <div id="image-counter"></div>
        </div>

    </div>
  </div>


  <script>
    // --- SLIDER LOGIC (Replaces old simple modal logic) ---
    const sliderModal = document.getElementById('slider-modal');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const sliderImage = document.getElementById('slider-image');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const modalTitle = document.getElementById('modal-title');
    const modalDesc = document.getElementById('modal-desc');
    const imageCounter = document.getElementById('image-counter');
    const items = document.querySelectorAll('.item.card');

    let currentImages = [];
    let currentIndex = 0;

    function updateSlider() {
        if (currentImages.length === 0) return;
        sliderImage.src = currentImages[currentIndex];
        sliderImage.alt = `${modalTitle.textContent} Image ${currentIndex + 1}`;
        imageCounter.textContent = `${currentIndex + 1} / ${currentImages.length}`;
        sliderImage.style.opacity = '1';
    }

    function changeSlide(direction) {
        sliderImage.style.opacity = '0'; // Start fade out
        setTimeout(() => {
            currentIndex = (currentIndex + direction + currentImages.length) % currentImages.length;
            updateSlider();
        }, 100); // Small delay for fade effect
    }

    function openModal(cardElement) {
        // Check if the card is wrapped in an external link (<a> tag)
        if (cardElement.closest('a') !== null) {
            // If it's a link, let the browser handle the navigation
            return; 
        }

        const imagesJson = cardElement.getAttribute('data-images');
        const title = cardElement.getAttribute('data-title');
        const desc = cardElement.getAttribute('data-desc');
        
        if (!imagesJson) {
            console.error("No 'data-images' found. This card is not set up for the slider.");
            return; // Don't open slider if no images are specified
        }

        try {
            currentImages = JSON.parse(imagesJson);
        } catch (e) {
            console.error("Could not parse data-images JSON:", e);
            currentImages = [];
            return;
        }

        modalTitle.textContent = title || 'Project Showcase';
        modalDesc.textContent = desc || 'A detailed look at the project.';
        currentIndex = 0; 
        
        updateSlider();
        
        sliderModal.style.display = 'flex';
        setTimeout(() => {
            sliderModal.classList.add('active'); // CSS opacity transition
        }, 10);
        document.body.style.overflow = 'hidden'; 
    }

    function closeModal() {
        sliderModal.classList.remove('active');
        setTimeout(() => {
            sliderModal.style.display = 'none';
        }, 300);
        document.body.style.overflow = '';
    }

    // --- Event Listeners ---

    // 1. Card Click Listener (Open Modal)
    items.forEach(cardElement => {
        // Only attach the click handler if the card has images AND is not an external link
        if (cardElement.hasAttribute('data-images') && cardElement.closest('a') === null) {
            cardElement.addEventListener('click', (e) => {
                e.preventDefault(); 
                openModal(cardElement);
            });
            cardElement.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openModal(cardElement);
                }
            });
        }
    });
    
    // 2. Modal Controls
    closeModalBtn.addEventListener('click', closeModal);
    prevBtn.addEventListener('click', () => changeSlide(-1));
    nextBtn.addEventListener('click', () => changeSlide(1));

    // 3. Keyboard Navigation for Slider
    window.addEventListener('keydown', (e) => {
        if (sliderModal.classList.contains('active')) {
            if (e.key === 'Escape') {
                closeModal();
            } else if (e.key === 'ArrowLeft') {
                changeSlide(-1);
            } else if (e.key === 'ArrowRight') {
                changeSlide(1);
            }
        }
    });
  </script>
</body>
</html>