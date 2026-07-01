<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Samuel Švach - Landing Page</title>
    <link href="/dist/output.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=DM+Sans:wght@300;400;500;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --font-display: "Playfair Display", serif;
            --font-serif:   "Cormorant Garamond", serif;
            --font-sans:    "DM Sans", system-ui, sans-serif;
            --on-img:       #e8e8e8;
            --on-img-sub: #cecece;
            --on-img-muted: #8a8a8a;

            /* Dark Theme */
            --bg:            #0a0a0a;
            --surface:       #111111;
            --surface-2:     #1c1c1c;
            --text:          #e8e8e8;
            --text-sub:      #cecece;
            --text-muted:    #8a8a8a;
            --text-faint:    #5a5a5a;
            --accent:        #c9a96e;
            --accent-strong: #e2c98a;
            --border:        rgba(255,255,255,.10);
            --logo-1:        #b0b0b0;
            --logo-2:        #5a5a5a;
        }

        /* Light Theme */
        :root[data-theme="light"] {
            --bg:            #f7f6f3;
            --surface:       #eeebe6;
            --surface-2:     #eeebe6;
            --text:          #1a1a1a;
            --text-sub:      #2e2e2e;
            --text-muted:    #6b6b6b;
            --text-faint:    #9a9a9a;
            --accent:        #a8863f;
            --accent-strong: #c9a96e;
            --border:        #ddd9d0;
            --logo-1:        #909090;
            --logo-2:        #2e2e2e;
        }

        #icon-sun  { display: none; }
        #icon-moon { display: block; }
        :root[data-theme="light"] #icon-sun  { display: block; }
        :root[data-theme="light"] #icon-moon { display: none; }

        :root[data-theme="light"] nav {
            background: rgba(247,246,243,.88);
            border-bottom-color: rgba(0,0,0,.08);
        }
        :root[data-theme="light"] {
            background-color: var(--bg);
        }

        .img-overlay {
            background: linear-gradient(to top, var(--bg), transparent);
        }
        :root[data-theme="light"] .img-overlay {
            background: radial-gradient(ellipse 95% 75% at 50% 42%, rgba(0,0,0,.45), rgba(0,0,0,.15) 55%, transparent 80%);
        }

        .hero-title-1,
        .hero-title-2 { text-shadow: 0 2px 22px rgba(0,0,0,.45), 0 1px 4px rgba(0,0,0,.40); }
        .hero-desc    { text-shadow: 0 1px 12px rgba(0,0,0,.50); }

        html {
            scroll-behavior: smooth;
        }

        section[id] {
            scroll-margin-top: 80px;
        }
    </style>
</head>
<body class="antialiased bg-[var(--bg)]">
<?php
$navLinks = [
    ['label' => 'Home',     'href' => '#Home'],
    ['label' => 'Destinations', 'href' => '#Destinations'],
    ['label' => 'About',    'href' => '#About'],
];

include 'nav.php';
?>

<section id="Home" class="relative min-h-screen flex items-center justify-center overflow-hidden bg-[var(--surface)]">
    <div class="absolute inset-0 z-0">
        <img src="img/hero_image_landing_page.jfif" alt="heroImg" class="w-full h-full object-cover blur-sm">
    </div>

    <div class="img-overlay absolute inset-0 z-10"></div>

    <!-- HERO CONTENT -->
    <div class="relative z-20 text-center max-w-3xl mx-auto px-8">
        <h1 class="font-['Playfair_Display']">
            <span class="hero-title-1 block text-4xl sm:text-5xl md:text-7xl font-semibold leading-tight text-[var(--on-img)]">Built with code.</span>
            <span class="hero-title-2 block text-4xl sm:text-5xl md:text-7xl font-['Cormorant_Garamond'] italic font-normal leading-tight text-[var(--on-img-sub)]">Captured with light.</span>
        </h1>

        <p class="hero-desc mt-6 text-sm font-semibold leading-relaxed text-[var(--on-img-sub)] max-w-md mx-auto">
            Web development, electronics, and DIY hardware on one side.<br>
            Photography on the other. Pick a direction.
        </p>

        <div class="hero-btn mt-10 flex items-center justify-center gap-4">
            <a href="#Destinations" class="rounded-full border border-[var(--on-img)] text-[var(--on-img)] px-6 py-3 hover:border-[var(--on-img-muted)] hover:text-[var(--on-img-muted)] transition duration-500">Which way?</a>
        </div>
    </div>
</section>

<section id="Destinations" class="section-bg py-16 bg-[var(--bg)]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-5xl text-[var(--text)] font-['Playfair_Display'] mb-4">Select a Destination</h2>
            <p class="text-[var(--text-muted)]">Choose a path to explore my specific works.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 lg:gap-12">

            <a href="#" class="group relative block h-[500px] overflow-hidden transition-transform duration-500 hover:-translate-y-2">
                <img src="img/portfolio_card_image.jfif" alt="Tech Portfolio" class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:opacity-70 group-hover:scale-105 transition-all duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-10 flex flex-col items-start">
                    <h3 class="font-['Playfair_Display'] text-4xl text-white mb-2">Tech Portfolio</h3>
                    <p class="text-white/60 mb-6 max-w-sm">Web development, embedded electronics, and DIY hardware.</p>
                    <span class="text-white text-xs uppercase border-b border-white/40 pb-0.5 group-hover:border-white transition-colors duration-500">Enter Portfolio</span>
                </div>
            </a>

            <a href="#" class="group relative block h-[500px] overflow-hidden transition-transform duration-500 hover:-translate-y-2">
                <img src="img/gallery_card_image.jpg" alt="Tech Portfolio" class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:opacity-70 group-hover:scale-105 transition-all duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-10 flex flex-col items-start">
                    <h3 class="font-['Playfair_Display'] text-4xl text-white mb-2">Photography</h3>
                    <p class="text-white/60 mb-6 max-w-sm">Stars above, architecture below.</p>
                    <span class="text-white text-xs uppercase border-b border-white/40 pb-0.5 group-hover:border-white transition-colors duration-500">Enter Gallery</span>
                </div>
            </a>
        </div>
    </div>
</section>


</body>
</html>