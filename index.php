<!DOCTYPE html>

<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>DEV.UI | Portfolio</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&amp;family=Plus+Jakarta+Sans:wght@400;500;600&amp;family=Inter:wght@600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-fixed": "#02006d",
                        "tertiary-container": "#1b1b1b",
                        "surface-container-highest": "#e2e2e2",
                        "surface-dim": "#dadada",
                        "surface-gray": "#F4F4F4",
                        "on-primary-fixed-variant": "#474747",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f3f3f3",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed-dim": "#c6c6c6",
                        "on-primary-container": "#848484",
                        "inverse-surface": "#303030",
                        "outline-variant": "#cfc4c5",
                        "vibrant-green": "#28C76F",
                        "electric-blue": "#2E31FF",
                        "primary": "#000000",
                        "secondary-fixed-dim": "#bfc2ff",
                        "surface-container": "#eeeeee",
                        "on-tertiary-fixed": "#1b1b1b",
                        "on-primary": "#ffffff",
                        "on-secondary-container": "#cccdff",
                        "primary-fixed": "#e2e2e2",
                        "on-surface-variant": "#4c4546",
                        "on-tertiary-fixed-variant": "#474747",
                        "secondary-container": "#2f32ff",
                        "surface-container-high": "#e8e8e8",
                        "outline": "#7e7576",
                        "error": "#ba1a1a",
                        "secondary-fixed": "#e0e0ff",
                        "background": "#f9f9f9",
                        "surface-variant": "#e2e2e2",
                        "surface-tint": "#5e5e5e",
                        "on-error": "#ffffff",
                        "tertiary-fixed": "#e2e2e2",
                        "on-tertiary-container": "#848484",
                        "inverse-primary": "#c6c6c6",
                        "surface-bright": "#f9f9f9",
                        "surface": "#f9f9f9",
                        "on-surface": "#1b1b1b",
                        "on-secondary": "#ffffff",
                        "inverse-on-surface": "#f1f1f1",
                        "tertiary": "#000000",
                        "surface-container-lowest": "#ffffff",
                        "on-background": "#1b1b1b",
                        "on-primary-fixed": "#1b1b1b",
                        "charcoal": "#1A1A1A",
                        "on-secondary-fixed-variant": "#0d00ee",
                        "secondary": "#0c00e0",
                        "primary-container": "#1b1b1b",
                        "primary-fixed-dim": "#c6c6c6",
                        "on-error-container": "#93000a"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "grid-margin": "2rem",
                        "grid-gutter": "1.5rem",
                        "wild-offset-sm": "-20px",
                        "wild-offset-lg": "-60px",
                        "section-padding": "8rem"
                    },
                    "fontFamily": {
                        "label-caps": ["Inter"],
                        "display-lg-mobile": ["Syne"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "headline-md": ["Syne"],
                        "display-lg": ["Syne"],
                        "display-xl": ["Syne"],
                        "body-md": ["Plus Jakarta Sans"],
                        "display-xl-mobile": ["Syne"]
                    },
                    "fontSize": {
                        "label-caps": ["12px", { "lineHeight": "1.0", "letterSpacing": "0.1em", "fontWeight": "600" }],
                        "display-lg-mobile": ["36px", { "lineHeight": "1.1", "fontWeight": "700" }],
                        "body-lg": ["18px", { "lineHeight": "1.6", "fontWeight": "400" }],
                        "headline-md": ["32px", { "lineHeight": "1.2", "fontWeight": "700" }],
                        "display-lg": ["64px", { "lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "display-xl": ["80px", { "lineHeight": "1.0", "letterSpacing": "-0.04em", "fontWeight": "800" }],
                        "body-md": ["16px", { "lineHeight": "1.5", "fontWeight": "400" }],
                        "display-xl-mobile": ["48px", { "lineHeight": "1.0", "fontWeight": "800" }]
                    }
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .wild-element {
            will-change: transform;
        }

        .wild-wrapper {
            will-change: transform;
        }

        .hard-shadow {
            box-shadow: 6px 6px 0px 0px rgba(0,0,0,1);
        }

        .hard-shadow-sm {
            box-shadow: 3px 3px 0px 0px rgba(0,0,0,1);
        }

        .hover-hard-shadow:hover {
            box-shadow: 0px 0px 0px 0px rgba(0,0,0,1);
            transform: translate(4px, 4px);
        }

        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .stamp-rotate {
            animation: spin 12s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ============ VELOCITY SCROLL ============ */
        /* Elemen dengan class ini akan skew/miring proporsional
           sama kecepatan scroll (bukan cuma posisi scroll) */
        .velocity-text {
            display: inline-block;
            will-change: transform;
            transform-origin: center;
        }

        /* ============ OVERLAPPING STACK SECTIONS ============ */
        /* Tiap section jadi "sticky" dan numpuk (overlap) di atas
           section sebelumnya pas discroll, mirip kartu ditumpuk */
        .stack-wrap {
            position: relative;
        }

        .stack-section {
            position: sticky;
            top: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .stack-section.is-card {
            border-radius: 32px 32px 0 0;
            box-shadow: 0 -24px 60px rgba(0,0,0,0.18);
        }
    </style>
</head>
<body class="bg-background text-on-background selection:bg-electric-blue selection:text-white">
<!-- TopNavBar -->
<nav class="sticky top-0 w-full z-[100] bg-surface/80 backdrop-blur-md border-b border-charcoal/10 flex justify-between items-center px-grid-margin py-4 max-w-full mx-auto">
<div class="font-display-lg text-headline-md tracking-tighter text-primary">DEV.UI</div>
<div class="hidden md:flex items-center gap-8">
<a class="font-label-caps text-label-caps text-on-surface-variant hover:text-electric-blue transition-colors" href="#work">Work</a>
<a class="font-label-caps text-label-caps text-on-surface-variant hover:text-electric-blue transition-colors" href="#skills">Skills</a>
<a class="font-label-caps text-label-caps text-on-surface-variant hover:text-electric-blue transition-colors" href="#about">About</a>
<a class="font-label-caps text-label-caps text-on-surface-variant hover:text-electric-blue transition-colors" href="#contact">Contact</a>
</div>
<div class="flex items-center gap-4">
<button class="material-symbols-outlined text-primary scale-95 active:scale-90 transition-transform">terminal</button>
<button class="bg-primary text-on-primary font-label-caps text-label-caps px-6 py-2 hover:bg-electric-blue transition-all duration-300 scale-95 active:scale-90">Hire Me</button>
</div>
</nav>

<main class="relative overflow-x-hidden">

<!-- ============ STACK WRAPPER: overlapping sections ============ -->
<div class="stack-wrap">

<!-- Hero Section (dasar tumpukan, z-index paling rendah) -->
<section class="stack-section bg-background z-10 px-grid-margin pt-20">
<!-- Grid Background Lines -->
<div class="absolute inset-0 grid grid-cols-12 gap-grid-gutter opacity-[0.03] pointer-events-none">
<div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div><div class="border-r border-charcoal h-full"></div>
</div>
<div class="z-10 w-full max-w-7xl mx-auto grid grid-cols-12 gap-grid-gutter relative">
<!-- Main Headline -->
<div class="col-span-12 md:col-span-10">
<h1 class="font-display-xl-mobile md:font-display-xl text-display-xl-mobile md:text-display-xl leading-none velocity-text">
                        JUNIOR <span class="text-electric-blue">DEVELOPER.</span><br/>
                        CODED WITH <span class="text-vibrant-green italic">CHAOS.</span>
</h1>
</div>
<!-- Wild Element: Floating Plus Block -->
<div class="absolute -top-12 -left-12 md:-left-24 wild-wrapper pointer-events-none hidden md:block" data-parallax-speed="0.06">
<img class="w-48 h-48 object-contain animate-float" data-alt="A vivid lime-green 3D abstract plus-shaped block with a textured, slightly grainy surface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDJFivjtW838rWYAZYoyOhgibPmf7YvRYu4efLHzP55pgyWUdyS-ZdOuD1kjgTa5Ykyt_mTwC7hLXAaH5ASronLNpkLCGS7AT7qNvmzD2ZOuz2ERVhSIS4lBDm2O4l1oPEjkjm637IufevzWfyACHM8FoqkVjpVxN82Aj60eXEFSbxtaWWzp9s7Tk1TRv4gJssa8_NZDqdNRLWg56FS849Sv7X9UR6ccc161javBYIGL4lpF9iHCGhTYw"/>
</div>
<!-- Secondary Subtext -->
<div class="col-span-12 md:col-span-6 mt-12">
<p class="font-body-lg text-body-lg text-on-surface-variant border-l-4 border-electric-blue pl-6 py-2 velocity-text">
                        Breaking standard UI patterns to create digital experiences that feel alive. I specialize in React, Tailwind, and breaking containers.
                    </p>
</div>
</div>
<!-- Wild Element: Absolute 3D Shape -->
<div class="absolute right-0 bottom-20 md:right-grid-margin wild-wrapper hidden md:block" data-parallax-speed="0.09" style="animation-delay: -3s;">
<img class="w-64 h-64 object-contain animate-float" data-alt="A bright blue 3D tactile sphere or cube with circular indentations, similar to a toy block or sensory object." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDKMIBDKcawLpkJ5cZI1mg_yxJOw2aPtwLN5qkRTiyDk-Bgl4Jguc3O2XmfqAlkgvRNQdAeMbO_HNWU0jBnztl0_7_aDJdHyixGobUmQdYvXDHu9XxHSPuCEVkdq-VCvGSUMJFfA2Tw4ar58dS2y1QM65LHsbH-cbttxAh4WL4D1TmRam_GBtftPoGHsk99aXUvihZB9nStGWtS5qnKxphNbmgHseGTMWZOgWnnJHsjYioNnWvJ6V1xsA"/>
</div>
</section>

<!-- Work/Projects Section (numpuk di atas Hero) -->
<section class="stack-section is-card bg-background z-20 py-section-padding px-grid-margin" id="work">
<div class="max-w-7xl mx-auto w-full">
<div class="flex justify-between items-end mb-20">
<h2 class="font-display-lg text-headline-md border-b-4 border-primary pb-2 uppercase velocity-text">Selected Chaos</h2>
<span class="font-label-caps text-label-caps text-on-surface-variant">01 / PROJECTS</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-16">
<!-- Project Card Alpha -->
<div class="relative group">
<div class="aspect-video bg-charcoal relative overflow-visible border-2 border-charcoal">
<img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" data-alt="A futuristic web application interface showing dark-mode data visualizations and high-contrast typography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBv_Bjsz3_JrZOJLPUuMEJmosuTfi0rA3GOake7BUJYazOuBTbEMNUBRO0TJsC7iRbNU72Bzs0dP4W6NzSoyXR32X8IabSUJKSMnC5F0_deRqunYcWajYT8bSBYbYUnwtD_9d08XZ25dXgBvgYsXjqE_ZPNuE4hz-eDTeofM3w35PPNoZPvyD8sD2b2LHHkCPUWNLrd-58PK9BVGt2JpksNZDcEc7WJ1JnZz7MChiWnVLlwrAdVqJ_Jsw"/>
<div class="absolute -top-4 -right-4 bg-vibrant-green text-primary font-label-caps text-label-caps px-4 py-2 hard-shadow rotate-3 group-hover:rotate-0 transition-transform">
                                LIVE NOW
                            </div>
</div>
<div class="mt-8 flex justify-between items-start">
<div>
<h3 class="font-headline-md text-headline-md">Project Alpha</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-sm">A high-performance dashboard utilizing real-time WebSockets and chaotic layouts.</p>
</div>
<button class="material-symbols-outlined text-headline-md hover:text-electric-blue transition-colors">arrow_outward</button>
</div>
</div>
<!-- Project Card Beta -->
<div class="relative group md:mt-24">
<div class="aspect-video bg-charcoal relative overflow-visible border-2 border-charcoal">
<img class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" data-alt="A vibrant 3D creative portfolio interface displaying abstract geometric shapes and bold serif typography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC_cw3kpxo6LjeRthD1qETXoKOtgn2rp1kkvmigtilQFjwKJ0IuQVnn6yYenoa_ucVYYBkeobTykS-f4ThGuPyhtvoeO94ljtk3m248xLvUC66ZyebKtH19JVESpvzUP3EM_CZkzr7f5XZQDcqX9Vwt-eN5KlxCuEDxXasiwu5z11pZOhTCydluOAG0DQrTsA5wHqU-0YhxmRKBHWpsZiVH7h_n7ZsgeJELWQKMUsCdJL-yxhU0GooXbA"/>
<div class="absolute -bottom-6 -left-6 bg-electric-blue text-white font-label-caps text-label-caps px-4 py-2 hard-shadow -rotate-2 group-hover:rotate-0 transition-transform">
                                OPEN SOURCE
                            </div>
</div>
<div class="mt-8 flex justify-between items-start">
<div>
<h3 class="font-headline-md text-headline-md">Project Beta</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-sm">Experimental typography engine built for creative-first developers.</p>
</div>
<button class="material-symbols-outlined text-headline-md hover:text-electric-blue transition-colors">arrow_outward</button>
</div>
</div>
</div>
</div>
</section>

<!-- Skills Section (numpuk di atas Work) -->
<section class="stack-section is-card bg-surface-container-low z-30 py-section-padding relative overflow-hidden" id="skills">
<div class="px-grid-margin max-w-7xl mx-auto grid grid-cols-12 gap-grid-gutter relative z-10 w-full">
<div class="col-span-12 md:col-span-4">
<h2 class="font-display-lg text-headline-md leading-none mb-8 velocity-text">TECH STACK <span class="block text-electric-blue">LEVERS.</span></h2>
<p class="font-body-md text-body-md text-on-surface-variant">Manipulating the DOM with precision and a hint of recklessness. Always building, never settling.</p>
</div>
<div class="col-span-12 md:col-span-8 grid grid-cols-2 md:grid-cols-3 gap-4">
<div class="bg-surface border border-charcoal/10 p-6 flex flex-col justify-between hover-hard-shadow transition-all group">
<span class="material-symbols-outlined text-headline-md text-electric-blue">javascript</span>
<span class="font-label-caps text-label-caps mt-8">JAVASCRIPT</span>
</div>
<div class="bg-surface border border-charcoal/10 p-6 flex flex-col justify-between hover-hard-shadow transition-all group">
<span class="material-symbols-outlined text-headline-md text-vibrant-green">terminal</span>
<span class="font-label-caps text-label-caps mt-8">REACT.JS</span>
</div>
<div class="bg-surface border border-charcoal/10 p-6 flex flex-col justify-between hover-hard-shadow transition-all group">
<span class="material-symbols-outlined text-headline-md text-primary">grid_view</span>
<span class="font-label-caps text-label-caps mt-8">TAILWIND CSS</span>
</div>
<div class="bg-surface border border-charcoal/10 p-6 flex flex-col justify-between hover-hard-shadow transition-all group">
<span class="material-symbols-outlined text-headline-md text-electric-blue">database</span>
<span class="font-label-caps text-label-caps mt-8">NODE.JS</span>
</div>
<div class="bg-surface border border-charcoal/10 p-6 flex flex-col justify-between hover-hard-shadow transition-all group">
<span class="material-symbols-outlined text-headline-md text-vibrant-green">cloud</span>
<span class="font-label-caps text-label-caps mt-8">NEXT.JS</span>
</div>
<div class="bg-surface border border-charcoal/10 p-6 flex flex-col justify-between hover-hard-shadow transition-all group">
<span class="material-symbols-outlined text-headline-md text-primary">animation</span>
<span class="font-label-caps text-label-caps mt-8">THREE.JS</span>
</div>
</div>
<!-- Wild Floating Cube -->
<div class="absolute -right-20 -top-20 wild-wrapper opacity-20 pointer-events-none" data-parallax-speed="0.1">
<img class="w-80 h-80 object-contain animate-float" data-alt="A translucent geometric 3D glass cube with sharp edges, reflecting the surrounding light in a minimalist gallery setting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCy7tbTGfm6RqKRRmTd-0IhVjSOH5gtYhpGjO2hcebH59oMyyeWb6-1dgj2DR48f5RJk2SmnHFuRJSBM2749U2AH2wZiBlX1wUx58maO1J1IPCwKiHJZyBspNm79VgqvOhmQyg3lCht6k9VxtfIzzil__bkSlXu1xZQ2xqleJ-GlUAItiS8oEL10TdxZERA5Jn_d0ZN5gSGZB2fanEFBOclSDVfvjI51To5ZuyPmN0FlbR9Et86QHwYRQ"/>
</div>
</div>
</section>

<!-- About Section (numpuk di atas Skills) -->
<section class="stack-section is-card bg-background z-40 py-section-padding px-grid-margin relative" id="about">
<div class="max-w-7xl mx-auto grid grid-cols-12 gap-grid-gutter items-center w-full">
<div class="col-span-12 md:col-span-6 relative">
<div class="relative z-10 border-2 border-charcoal hard-shadow">
<img class="w-full aspect-square object-cover" data-alt="A high-angle photo of a modern developer's minimalist workspace." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCV0JkvupQTFy0JdCdCyhJw1oQTTNuB4jMp3B3BaXDuDm5TAZEXvzfNSPalgkM8QKlgkNVcRUfIAC-E_qerWr8RBJKB3KkggI7HDI8B7s2Bs7UwiNg0GuwiccAWTexje0VYeLPCFnR3pHYjWnRM4T7hDtdOqSTXAlHdC9GA4dZNG7p0Y4DQK3pYZugLq9POtLo-tM4SN2vd11jpoTJ9y_v4CJoRwHfWISaB_vLh-fH2Ym30u1MHIZzaYQ"/>
</div>
<div class="absolute -bottom-10 -right-10 bg-primary text-on-primary p-8 md:p-12 z-20">
<p class="font-display-lg text-headline-md leading-tight">BASED IN<br/><span class="text-vibrant-green">THE CLOUD.</span></p>
</div>
</div>
<div class="col-span-12 md:col-span-5 md:offset-1 mt-20 md:mt-0">
<h2 class="font-headline-md text-display-lg-mobile md:text-headline-md mb-8 velocity-text">BUILDING THE FUTURE, ONE <span class="underline decoration-electric-blue">BUG</span> AT A TIME.</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-6">
                        I am a developer who believes that UI shouldn't be boring. My journey started with a fascination for how code can translate complex ideas into visual poetry.
                    </p>
<p class="font-body-md text-body-md text-on-surface-variant mb-12">
                        When I'm not coding, I'm exploring the intersection of 3D art and web performance, always looking for the next "Wild Element" to add to my arsenal.
                    </p>
<a class="inline-flex items-center gap-4 font-label-caps text-label-caps border-b-2 border-primary pb-2 hover:text-electric-blue hover:border-electric-blue transition-all" href="#">
                        DOWNLOAD MANIFESTO (CV) <span class="material-symbols-outlined">download</span>
</a>
</div>
</div>
</section>

<!-- Contact Section (numpuk paling atas) -->
<section class="stack-section is-card py-section-padding px-grid-margin bg-charcoal text-white z-50" id="contact">
<div class="max-w-7xl mx-auto text-center relative w-full">
<h2 class="font-display-xl text-display-xl-mobile md:text-display-xl mb-12 velocity-text">WANT TO <span class="text-vibrant-green">COLLABORATE?</span></h2>
<div class="flex flex-col md:flex-row justify-center gap-8 items-center mb-12">
<a class="text-display-lg-mobile md:text-headline-md font-display-lg hover:text-electric-blue transition-colors" href="mailto:hello@dev.ui">hello@dev.ui</a>
<div class="h-1 w-20 bg-vibrant-green hidden md:block"></div>
<span class="font-body-lg text-body-lg">+1 (555) 000-0000</span>
</div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-2xl mx-auto">
<a class="border border-white/20 py-4 font-label-caps text-label-caps hover:bg-white hover:text-charcoal transition-all" href="#">GITHUB</a>
<a class="border border-white/20 py-4 font-label-caps text-label-caps hover:bg-white hover:text-charcoal transition-all" href="#">LINKEDIN</a>
<a class="border border-white/20 py-4 font-label-caps text-label-caps hover:bg-white hover:text-charcoal transition-all" href="#">TWITTER</a>
<a class="border border-white/20 py-4 font-label-caps text-label-caps hover:bg-white hover:text-charcoal transition-all" href="#">DRIBBBLE</a>
</div>
</div>
</section>

</div>
<!-- ============ END STACK WRAPPER ============ -->

</main>

<!-- Footer (mengalir normal setelah tumpukan section selesai) -->
<footer class="relative z-[60] bg-surface border-t-2 border-primary w-full py-section-padding">
<div class="grid grid-cols-12 gap-grid-gutter px-grid-margin w-full max-w-7xl mx-auto relative">
<div class="col-span-12 md:col-span-4 flex flex-col gap-4">
<div class="font-display-lg text-headline-md text-primary">DEV.UI</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-xs">© 2024 JUNIOR DEVELOPER. CODED WITH CHAOS. BUILT TO BREAK THE NORM.</p>
</div>
<div class="col-span-6 md:col-span-2 md:col-start-8">
<h4 class="font-label-caps text-label-caps mb-6 text-primary">NAVIGATION</h4>
<ul class="flex flex-col gap-3 font-body-md text-body-md">
<li><a class="text-on-surface-variant hover:text-electric-blue transition-colors" href="#work">Github</a></li>
<li><a class="text-on-surface-variant hover:text-electric-blue transition-colors" href="#skills">LinkedIn</a></li>
<li><a class="text-on-surface-variant hover:text-electric-blue transition-colors" href="#about">Twitter</a></li>
<li><a class="text-on-surface-variant hover:text-electric-blue transition-colors" href="#contact">Email</a></li>
</ul>
</div>
<div class="col-span-6 md:col-span-2">
<h4 class="font-label-caps text-label-caps mb-6 text-primary">LEGAL</h4>
<ul class="flex flex-col gap-3 font-body-md text-body-md">
<li><a class="text-on-surface-variant hover:text-vibrant-green transition-colors" href="#">Privacy</a></li>
<li><a class="text-on-surface-variant hover:text-vibrant-green transition-colors" href="#">Terms</a></li>
</ul>
</div>
<div class="absolute -top-16 right-grid-margin md:-top-24 md:right-12 z-30">
<div class="relative w-32 h-32 md:w-48 md:h-48 flex items-center justify-center">
<svg class="stamp-rotate w-full h-full text-primary" viewbox="0 0 100 100">
<path d="M 50, 50 m -37, 0 a 37,37 0 1,1 74,0 a 37,37 0 1,1 -74,0" fill="transparent" id="circlePath"></path>
<text class="font-label-caps text-[10px] uppercase tracking-[0.2em]" fill="currentColor">
<textpath xlink:href="#circlePath">
                                JUNIOR DEVELOPER • CODED WITH CHAOS • JUNIOR DEVELOPER •
                            </textpath>
</text>
</svg>
<div class="absolute inset-0 flex items-center justify-center">
<span class="material-symbols-outlined text-headline-md text-electric-blue">terminal</span>
</div>
</div>
</div>
</div>
</footer>

<script>
        /* =========================================================
           VELOCITY SCROLL
           Ngitung kecepatan scroll (delta posisi per frame), lalu
           dipakein sebagai skew + translate ke elemen .velocity-text
           dan .wild-wrapper. Makin cepet scroll-nya, makin miring.
           Pas scroll berhenti, otomatis balik rata (lerp ke 0).
           ========================================================= */
        (function velocityScroll() {
            let lastY = window.scrollY;
            let velocity = 0; // smoothed velocity

            const textEls = document.querySelectorAll('.velocity-text');
            const wildEls = document.querySelectorAll('.wild-wrapper');

            function loop() {
                const currentY = window.scrollY;
                const rawDelta = currentY - lastY;
                lastY = currentY;

                // smoothing (lerp) biar gak patah-patah / jitter
                velocity += (rawDelta - velocity) * 0.15;

                // clamp biar efeknya gak terlalu liar
                const clamped = Math.max(-40, Math.min(40, velocity));
                const skewDeg = clamped * 0.4;

                textEls.forEach((el) => {
                    el.style.transform = `skewY(${skewDeg}deg) translateY(${clamped * 0.3}px)`;
                });

                wildEls.forEach((el) => {
                    const speed = parseFloat(el.dataset.parallaxSpeed || '0.05');
                    const parallaxOffset = currentY * speed;
                    const rot = clamped * (speed * 6);
                    el.style.transform = `translateY(${parallaxOffset}px) rotate(${rot}deg)`;
                });

                requestAnimationFrame(loop);
            }

            requestAnimationFrame(loop);
        })();

        // Hover interaction untuk project cards (badge ngikutin cursor)
        document.querySelectorAll('.group').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const badge = card.querySelector('.hard-shadow');
                if (badge) {
                    const rect = card.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;
                    badge.style.transform = `translate(${x * 20}px, ${y * 20}px) rotate(${x * 10}deg)`;
                }
            });
            card.addEventListener('mouseleave', () => {
                const badge = card.querySelector('.hard-shadow');
                if (badge) badge.style.transform = '';
            });
        });
    </script>
</body></html>