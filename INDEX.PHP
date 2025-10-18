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

    /* Portfolio grid */
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-top:20px}
    .item{position:relative;border-radius:10px;overflow:hidden;min-height:150px;background:#071226}
    .item img{width:100%;height:100%;object-fit:cover;display:block}
    .item .overlay{position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0),rgba(0,0,0,0.6));display:flex;align-items:end;padding:12px;color:#fff}

    /* Contact */
    form{display:grid;gap:10px}
    input,textarea{background:#051122;border:1px solid rgba(255,255,255,0.04);padding:12px;border-radius:8px;color:#eaf3ff}
    button{background:var(--accent);border:none;padding:12px 14px;border-radius:10px;color:#012427;font-weight:700;cursor:pointer}

    footer{max-width:1100px;margin:36px auto;padding:20px;color:var(--muted);font-size:14px}

    /* Responsive */
    @media (max-width:880px){.hero{grid-template-columns:1fr}header{flex-direction:column;align-items:flex-start}.logo{width:48px;height:48px}}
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
        <a href="https://octawolf.com/">
          <!-- Portfolio item structure: replace href and img src with your project link and image -->
        <div class="item card" tabindex="0" data-title="E-Commerce Site" data-desc="Full WooCommerce build with custom theme">
          <img src="e-commerce.PNG" alt="E-Commerce sample">
          <div class="overlay"><div><strong>E-Commerce Site</strong><div style="font-size:13px;color:#d6eaf0">WordPress · WooCommerce</div></div></div>
        </div></a>

        <div class="item card" tabindex="0" data-title="Branding & Logo" data-desc="Unleash your inner power — HYBIX stands ready for battle.">
          <img src="1.jpeg" alt="Branding sample5">
          <div class="overlay"><div><strong>Branding & Logo</strong><div style="font-size:13px;color:#d6eaf0">Graphic Design</div></div></div>
        </div>

        <!-- <div class="item card" tabindex="0" data-title="Promo Video" data-desc="30s social video edit">
          <img src="assets/video.jpg" alt="Video sample">
          <div class="overlay"><div><strong>Promo Video</strong><div style="font-size:13px;color:#d6eaf0">Video Editing</div></div></div>
        </div> -->

        <a href="https://clear-reflection.netlify.app/"><div class="item card" tabindex="0" data-title="Portfolio Site" data-desc="Personal Website built with PHP + JS">
          <img src="clear.PNG" alt="E-Commerce sample">
          <div class="overlay"><div><strong>Portfolio Site</strong><div style="font-size:13px;color:#d6eaf0">HTML · CSS · PHP</div></div></div>
        </div>
      </div></a>

      <!-- lightbox / details modal -->
      <div id="modal" style="display:none;position:fixed;inset:0;background:rgba(2,6,23,0.7);align-items:center;justify-content:center;padding:20px">
        <div style="max-width:900px;width:100%" class="card">
          <button id="modalClose" style="float:right;background:none;border:none;color:var(--muted);font-size:18px;cursor:pointer">✕</button>
          <h3 id="modalTitle"></h3>
          <p id="modalDesc" style="color:var(--muted)"></p>
          <div id="modalImgWrap" style="margin-top:12px"></div>
        </div>
      </div>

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

  <script>
    // Simple JS for modal and keyboard accessibility
    const items = document.querySelectorAll('.item');
    const modal = document.getElementById('modal');
    const modalTitle = document.getElementById('modalTitle');
    const modalDesc = document.getElementById('modalDesc');
    const modalImgWrap = document.getElementById('modalImgWrap');
    const modalClose = document.getElementById('modalClose');

    items.forEach(it => {
      it.addEventListener('click', () => openItem(it));
      it.addEventListener('keydown', e => { if (e.key === 'Enter') openItem(it); });
    });

    function openItem(el){
      modalTitle.textContent = el.dataset.title || 'Project';
      modalDesc.textContent = el.dataset.desc || '';
      const src = el.querySelector('img')?.src || '';
      modalImgWrap.innerHTML = src ? `<img src="${src}" style="width:100%;border-radius:8px;margin-top:8px">` : '';
      modal.style.display = 'flex';
    }
    modalClose.addEventListener('click', () => modal.style.display = 'none');
    window.addEventListener('keydown', e => { if (e.key === 'Escape') modal.style.display = 'none'; });
  </script>
</body>
</html>
