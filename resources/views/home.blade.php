<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
<meta name="description" content="MAGNA BASIC supplier kaos polos No Label (Cotton Combed 20s, 24s, 30s & Lacoste CVC). Model regular, boxy, oversize, hingga polo. Melayani pembelian satuan hingga partai besar.">    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        windofa: '#222222',
                        ink: '#111318',
                        cream: '#f3f4f6'
                    },
                    boxShadow: {
                        soft: '0 8px 24px rgba(17,19,24,.09)'
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        .container-site { width: min(1180px, calc(100% - 32px)); margin-inline: auto; }
        .section-title::after { content:""; display:block; width:34px; height:3px; margin:9px auto 0; background:#222222; border-radius:99px; }
        .hero-bg {
            background:
                linear-gradient(90deg, rgba(0, 0, 0, .9) 0%, rgba(0, 0, 0, .65) 48%, rgba(0, 0, 0, .05) 100%),
                url("{{ asset('images/halamanutama.png') }}") center / cover no-repeat;
        }
        .promo-bg { background: linear-gradient(105deg,#111 0%,#17191d 58%,#272b32 100%); }
        .swatch-1 { background: linear-gradient(110deg, #d9d9d9, #333 85%); }
        .swatch-2 { background: linear-gradient(110deg, #efefef, #333 85%); }
        .swatch-3 { background: linear-gradient(110deg, #a9a9a9, #333 85%); }
        .swatch-4 { background: linear-gradient(110deg, #222222, #333 85%); }
        .manual-card img { aspect-ratio: 4/5; object-fit: cover; }
        .product-card img { aspect-ratio: 4/5; object-fit: cover; }
        .category-card img { aspect-ratio: 1/1; object-fit: cover; }
        .nav-link { transition: color .2s ease; }
        .nav-link:hover { color:#222222; }
        .mobile-menu { display:none; }
        .mobile-menu.open { display:block; }
        /* Transisi halus saat elemen muncul ketika di-scroll */
.reveal {
    opacity: 0;
    transform: translateY(22px);
    transition: opacity .65s cubic-bezier(.22, 1, .36, 1), transform .65s cubic-bezier(.22, 1, .36, 1);
    will-change: opacity, transform;
}
.reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
}

/* Hover kartu produk & kategori terasa lebih hidup */
.product-card,
.category-card-wrap {
    transition: transform .3s cubic-bezier(.22, 1, .36, 1), box-shadow .3s ease;
}
.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 30px rgba(17, 19, 24, .12);
}
.product-card img {
    transition: transform .45s cubic-bezier(.22, 1, .36, 1);
}
.product-card:hover img {
    transform: scale(1.04);
}

/* Animasi garis bawah menu navbar */
.nav-link {
    position: relative;
    transition: color .25s ease;
}
.nav-link::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -4px;
    width: 0;
    height: 2px;
    background: #222222;
    border-radius: 99px;
    transition: width .25s ease;
}
.nav-link:hover::after {
    width: 100%;
}

/* Animasi buka-tutup menu mobile agar tidak muncul tiba-tiba */
.mobile-menu {
    display: grid;
    grid-template-rows: 0fr;
    opacity: 0;
    transition: grid-template-rows .3s ease, opacity .25s ease;
}
.mobile-menu > nav {
    overflow: hidden;
}
.mobile-menu.open {
    grid-template-rows: 1fr;
    opacity: 1;
}

/* Transisi hero slider yang lebih halus */
#heroTrack {
    transition: transform .6s cubic-bezier(.22, 1, .36, 1);
}

/* Efek klik membal lembut pada tombol */
button,
a[class*="rounded-full"],
a[class*="rounded"] {
    transition: transform .2s ease, background-color .2s ease, opacity .2s ease;
}
button:active,
a[class*="rounded-full"]:active {
    transform: scale(.96);
}

    </style>
</head>
<body class="bg-gray-100 text-ink antialiased">
    @php
$heroSlides = [
    [
        'desktop_src' => asset('images/halamanutama.png'),
        'mobile_src'  => asset('images/halamanutama-mobile.png'),
        'alt'         => 'Slide 1 Magna Basic',
    ],
    [
        'desktop_src' => asset('images/halamanutama2.png'),
        'mobile_src'  => asset('images/halamanutama2-mobile.png'),
        'alt'         => 'Slide 2 Kaos Polos',
    ],
    [
        'desktop_src' => asset('images/halamanutama3.png'),
        'mobile_src'  => asset('images/halamanutama3-mobile.png'),
        'alt'         => 'Slide 3 Oversize',
    ],
    [
        'desktop_src' => asset('images/halamanutama4.png'),
        'mobile_src'  => asset('images/halamanutama4-mobile.png'),
        'alt'         => 'Slide 4 Koleksi',
    ],
];
   $categories = [
        ['Classic Regular', 'Kaos Polos', asset('images/ClassicRegular.png')],
        ['Streetwear', 'Kaos Polos', asset('images/Streetwear.png')],
        ['Smart Casual', 'Kaos Polos', asset('images/SmartCasual.png')],
    ];
        $products = [
            ['Kaos Polos Boxy Fit','Cotton Combed 24s','Rp 37.000',asset('images/Kaos Polos Boxy Fit Cotton Combed 24s.png')],
            ['Kaos Polos Lengan Pendek','Cotton Combed 30s','Rp 28.000',asset('images/Kaos Polos Lengan Pendek Cotton Combed 30s.png')],
            ['Kaos Polos Lengan Pendek','Cotton Combed 24s','Rp 150.000',asset('images/Kaos Polos Lengan Pendek Cotton Combed 24s.png')],
            ['Kaos Polo Polos Lengan Pendek','Lacoste CVC','Rp 100.000',asset('images/Kaos Polo Polos Lengan Pendek Lacoste CVC.png')],
        ];
        $manual = [
            ['DISCHARGE','Jasa Sablon Kaos Discharge','Rp 14.000','https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=700&q=85','from-gray-900'],
            ['FOAMING','Jasa Sablon Kaos Foaming','Rp 14.000','https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=700&q=85','from-gray-800'],
            ['GLOW IN THE DARK','Jasa Sablon Kaos Glow in the Dark','Rp 14.000','https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&fit=crop&w=700&q=85','from-gray-900'],
            ['HIGH DENSITY','Jasa Sablon Kaos HD (High Density)','Rp 14.000','https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?auto=format&fit=crop&w=700&q=85','from-slate-900'],
            ['PLASTISOL','Jasa Sablon Plastisol','Rp 10.000','https://images.unsplash.com/photo-1562157873-818bc0726f68?auto=format&fit=crop&w=700&q=85','from-gray-900'],
            ['RUBBER','Jasa Sablon Rubber','Rp 10.000','https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=700&q=85','from-gray-800'],
            ['PLASCHARGE','Jasa Sablon Plascharge','Rp 12.000','https://images.unsplash.com/photo-1529375395562-6c6bb6e2b3b5?auto=format&fit=crop&w=700&q=85','from-gray-900'],
            ['FLOCK','Jasa Sablon Flock','Rp 14.000','https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=700&q=85','from-neutral-950'],
        ];
        $digital = [
            ['Cetak DTF Express','Rp 27.000','https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=700&q=85'],
            ['Sablon DTF','Rp 4.000','https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&fit=crop&w=700&q=85'],
            ['Sablon Polyflex','Rp 10.000','https://images.unsplash.com/photo-1562157873-818bc0726f68?auto=format&fit=crop&w=700&q=85'],
            ['Sablon DTG','Rp 35.000','https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?auto=format&fit=crop&w=700&q=85'],
        ];
        $swatches = ['swatch-1', 'swatch-2', 'swatch-3', 'swatch-4'];
        $features = [
    [
        'icon_type' => 'svg',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-11 w-11 fill-current"><path d="M12,22q-1.82-0.23-3.63-0.99q-1.8-0.76-3.21-2.19t-2.29-3.6T2,10V9H3Q4.28,9 5.63,9.32T8.15,10.3q0.3-2.15 1.36-4.41T12,2q1.43,1.63 2.49,3.89t1.36,4.41q1.18-0.65 2.52-0.97Q19.73,9 21,9h1v1q0,3.05-0.88,5.23t-2.29,3.6t-3.2,2.19T12,22Zm-0.05-2.05q-0.28-4.15-2.46-6.28T4.05,11.05q0.28,4.28 2.54,6.38q2.26,2.1 5.36,2.52ZM12,13.6q0.38-0.55 0.91-1.14q0.54-0.59 1.04-1.01q-0.05-1.43-0.56-2.97T12,5.45q-0.88,1.48-1.39,3.03t-0.56,2.97q0.5,0.43 1.05,1.01T12,13.6Zm1.95,5.9q0.92-0.3 1.92-0.88t1.86-1.56t1.48-2.46t0.74-3.55q-2.35,0.35-4.13,1.56T13.1,15.7q0.3,0.8 0.51,1.75t0.34,2.05ZM12,13.6Zm1.95,5.9Zm-2,0.45ZM13.1,15.7ZM12,22Z"/></svg>',
        'title' => 'Kualitas Bahan Unggulan',
        'desc' => 'Material finishing premium dengan gramasi akurat yang nyaman dipakai seharian.',
    ],
    [
         'icon_type' => 'svg',
    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-11 w-11 fill-current"><path d="M6,10.95L5,11.5q-0.35,0.2-0.75,0.1t-0.6-0.45l-2-3.5Q1.45,7.3 1.55,6.9T2,6.3L7.75,3H9.5Q9.73,3 9.86,3.14T10,3.5V4q0,0.82 0.59,1.41T12,6t1.41-0.59T14,4V3.5q0-0.23 0.14-0.36T14.5,3h1.75L22,6.3q0.35,0.2 0.45,0.6t-0.1,0.75l-2,3.5q-0.2,0.35-0.59,0.44Q19.38,11.68 19,11.48l-1-0.5V20q0,0.43-0.29,0.71T17,21H7q-0.42,0-0.71-0.29Q6,20.43 6,20V10.95ZM8,7.6V19h8V7.6l3.1,1.7l1.05-1.75l-4.3-2.5q-0.38,1.27-1.41,2.11T12,8T9.56,7.16Q8.53,6.32 8.15,5.05l-4.3,2.5L4.9,9.3L8,7.6Zm4,4.43Z"/></svg>',
    'title' => 'Potongan Presisi',
    'desc' => 'Jahitan rapi dengan ragam siluet modern yang menunjang penampilan harian.',
    ],
    [
        'icon_type' => 'svg',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-11 w-11 fill-current"><path d="M11,19.43V12.58L5,9.1v6.85l6,3.48Zm2,0l6-3.48V9.1l-6,3.47v6.85Zm-2,2.3L4,17.7q-0.47-0.27-0.74-0.72Q3,16.52 3,15.98V8.02q0-0.55 0.26-1T4,6.3l7-4.03Q11.48,2 12,2q0.53,0 1,0.27L20,6.3q0.48,0.27 0.74,0.72t0.26,1v7.95q0,0.55-0.26,1T20,17.7l-7,4.03Q12.53,22 12,22t-1-0.27Zm5-13.2l1.93-1.1L12,4L10.05,5.13L16,8.52Zm-4,2.33l1.95-1.13L8.03,6.3L6.08,7.43L12,10.85Z"/></svg>',
        'title' => 'Satuan & Grosir',
        'desc' => 'Melayani pembelian satuan tanpa minimal order maupun partai besar.',
    ],
    [
        'icon_type' => 'svg',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-11 w-11 fill-current"><path d="M4.88,19.13Q4,18.25 4,17H1.5l0.45-2H4.78q0.42-0.47 1-0.74T7,14t1.22,0.26q0.58,0.26 1,0.74H13.4l2.1-9H4.55l0.1-0.43Q4.8,4.88 5.34,4.44T6.6,4H18L17.08,8H20l3,4l-1,5H20q0,1.25-0.88,2.13T17,20t-2.13-0.88T14,17H10q0,1.25-0.88,2.13T7,20T4.88,19.13ZM15.93,13h4.82l0.1-0.53L19,10H16.63l-0.7,3ZM15.45,6.18L15.5,6l-2.1,9l0.05-0.18l0.85-3.65l1.15-5ZM0.5,13.33l0.5-2H6.5l-0.5,2H0.5Zm2-3.65l0.5-2H9.5L9,9.67H2.5ZM7,18q0.43,0 0.71-0.29Q8,17.43 8,17T7.71,16.29T7,16q-0.42,0-0.71,0.29T6,17t0.29,0.71T7,18Zm10,0q0.43,0 0.71-0.29Q18,17.43 18,17t-0.29-0.71T17,16t-0.71,0.29T16,17t0.29,0.71T17,18Z"/></svg>',
        'title' => 'Pengiriman Cepat',
        'desc' => 'Proses pengemasan sigap dan siap dikirim segera ke seluruh wilayah Indonesia.',
    ],
    ];
    $whyChooseUs = [
        [
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-8 w-8 fill-current"><path d="M9.68,13.7l0.88-2.85L8.25,9H11.1L12,6.2L12.9,9h2.85l-2.32,1.85L14.3,13.7L12,11.93L9.68,13.7ZM6,23V15.28q-0.95-1.05-1.47-2.4Q4,11.52 4,10Q4,6.65 6.33,4.32T12,2t5.68,2.32T20,10q0,1.52-0.52,2.88T18,15.28V23l-6-2L6,23Zm10.25-8.75Q18,12.5 18,10T16.25,5.75T12,4T7.75,5.75T6,10t1.75,4.25T12,16t4.25-1.75ZM8,20.02L12,19l4,1.02v-3.1q-0.88,0.5-1.89,0.79T12,18T9.89,17.71Q8.88,17.43 8,16.93v3.1Zm4-1.55Z"/></svg>',
            'Kualitas Produk Unggulan',
            'Standar kualitas tinggi untuk setiap produk.',
        ],
        [
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-8 w-8 fill-current"><path d="M18.93,16.08L17.5,14.65l2-2.65L15,6H8.85l-2-2H15q0.48,0 0.9,0.21T16.6,4.8L22,12l-3.07,4.07ZM4,18H15.2L4,6.8V18Zm16.5,5.3l-3.97-3.98q-0.25,0.32-0.6,0.5T15.15,20H4q-0.82,0-1.41-0.59T2,18V6Q2,5.72 2.06,5.49T2.25,5.05L0.7,3.5L2.1,2.1L21.9,21.9l-1.4,1.4ZM14.18,10.33ZM9.6,12.4Z"/></svg>',
            'Tanpa Label Merek',
            'Fleksibel untuk segala kebutuhan.',
        ],
        [
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-8 w-8 fill-current"><path d="M7,20L2,15l5-5l1.4,1.42L5.83,14H13v2H5.83L8.4,18.58L7,20Zm10-6l-1.4-1.43L18.18,10H11V8h7.18L15.6,5.43L17,4l5,5l-5,5Z"/></svg>',
            'Tanpa Minimum Order',
            'Pembelian satuan hingga partai besar.',
        ],
        [
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-8 w-8 fill-current"><path d="M11,21.95q-1.9-0.2-3.54-1.04T4.61,18.74T2.7,15.68T2,12Q2,9.73 2.91,7.8T5.4,4.5H3v-2H9v6H7V5.77Q5.63,6.88 4.81,8.49T4,12q0,3.07 2.01,5.31T11,19.93v2.02ZM10.58,16.6L6.35,12.35l1.4-1.4l2.83,2.82L16.25,8.1l1.4,1.42L10.58,16.6ZM15,21.5v-6h2v2.73q1.38-1.13 2.19-2.73T20,12q0-3.08-2.01-5.31T13,4.07V2.05q3.8,0.38 6.4,3.2Q22,8.07 22,12q0,2.27-0.91,4.2T18.6,19.5H21v2H15Z"/></svg>',
            'Garansi Penukaran Produk',
            'Jaminan penukaran produk jika tidak sesuai.',
        ],
    ];
    @endphp

    <!-- navbar -->
    <header class="sticky top-0 z-50 border-b border-gray-200 bg-gray-100/95 backdrop-blur">
        <div class="container-site flex h-[68px] items-center justify-between gap-5">
            <a href="#" class="flex w-28 shrink-0 items-center overflow-visible">
                <img
                    src="{{ asset('images/MAGNA_BASIC_Logo_Transparan_1500.png') }}"
                    alt="MAGNA BASIC"
                    class="h-12 w-auto origin-left contrast-200 invert object-contain"
                />
            </a>
            <nav class="hidden lg:flex items-center gap-5 text-[12px] font-bold">
                <a class="nav-link" href="#kategori">Classic Regular</a>
                <a class="nav-link" href="#kategori">Streetwear</a>
                <a class="nav-link" href="#kategori">Smart Casual</a>
                <a class="nav-link" href="#produk">Populer</a>
                <a class="nav-link" href="#tentang">Tentang Kami</a>
            </nav>
            <div class="hidden md:flex items-center gap-3 text-xs">
                <a href="#kontak" class="text-[#25D366] hover:opacity-80 transition-opacity" aria-label="WhatsApp">
                    <svg class="h-8 w-8 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 1.856.001 3.598.723 4.907 2.034 1.31 1.311 2.031 3.054 2.03 4.908-.001 3.825-3.113 6.938-6.937 6.938z"/>
                    </svg>
                </a>
            </div>
            <button id="menuButton" type="button" class="lg:hidden rounded-lg border border-gray-300 px-3 py-2 text-sm font-bold" aria-label="Buka menu">☰</button>
        </div>
        <div id="mobileMenu" class="mobile-menu border-t border-gray-200 bg-gray-100 lg:hidden">
            <nav class="container-site grid gap-1 py-3 text-sm font-semibold">
                <a class="py-2" href="#kategori">Classic Regular</a>
                <a class="py-2" href="#produk">Streetwear</a>
                <a class="py-2" href="#sablon-manual">Smart Casual</a>
                <a class="py-2" href="#digital">Populer</a>
                <a class="py-2" href="#tentang">Tentang Kami</a>
            </nav>
        </div>
    </header>

    <main>

<!-- hero image -->
<section class="container-site pt-5 reveal">
    <div id="heroSlider" class="relative h-[520px] overflow-hidden rounded-xl bg-gray-200 sm:h-[380px] md:h-[440px]">
        <div id="heroTrack" class="flex h-full transition-transform duration-300 ease-out">
            @foreach ($heroSlides as $slide)
                <div class="relative flex h-full w-full shrink-0 items-center justify-center overflow-hidden bg-gray-100">
                    {{-- Gambar portrait khusus mobile (< md) --}}
                    <img
                        src="{{ $slide['mobile_src'] }}"
                        alt="{{ $slide['alt'] }}"
                        class="block h-full w-full object-contain md:hidden"
                    >

                    {{-- Gambar landscape khusus tablet/desktop (>= md) --}}
                    <img
                        src="{{ $slide['desktop_src'] }}"
                        alt="{{ $slide['alt'] }}"
                        class="hidden h-full w-full object-contain md:block"
                    >
                </div>
            @endforeach
        </div>

        <button
            id="prevSlide"
            type="button"
            aria-label="Slide sebelumnya"
            class="absolute left-3 top-1/2 z-10 -translate-y-1/2 rounded-full bg-gray-100/90 px-3 py-2 text-lg font-bold text-gray-900 shadow hover:bg-gray-200"
        >
            &#8249;
        </button>

        <button
            id="nextSlide"
            type="button"
            aria-label="Slide berikutnya"
            class="absolute right-3 top-1/2 z-10 -translate-y-1/2 rounded-full bg-gray-100/90 px-3 py-2 text-lg font-bold text-gray-900 shadow hover:bg-gray-200"
        >
            &#8250;
        </button>

        <div id="heroDots" class="absolute bottom-3 left-1/2 z-10 flex -translate-x-1/2 gap-2">
            @foreach ($heroSlides as $index => $slide)
                <button
                    type="button"
                    data-slide="{{ $index }}"
                    aria-label="Ke slide {{ $index + 1 }}"
                    class="hero-dot h-2.5 w-2.5 rounded-full transition-all {{ $index === 0 ? 'w-6 bg-gray-900' : 'bg-gray-500/70' }}"
                ></button>
            @endforeach
        </div>
    </div>
</section>

<!-- features -->
<section class="mt-12 bg-[#121212] reveal">
    <div class="container-site grid grid-cols-1 gap-6 py-8 sm:grid-cols-2 md:grid-cols-4 md:gap-0">
        @foreach ($features as $feature)
            <div class="flex items-start gap-4 md:border-r md:border-white/20 md:px-6 md:first:pl-0 md:last:border-0 md:last:pr-0">
                <span class="mt-0.5 flex h-12 w-12 shrink-0 items-center justify-center text-white">
                    @if ($feature['icon_type'] === 'svg')
                        {!! $feature['icon'] !!}
                    @else
                        <span class="text-3xl leading-none">{{ $feature['icon'] }}</span>
                    @endif
                </span>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-white">{{ $feature['title'] }}</h3>
                    <p class="mt-1.5 text-justify text-xs leading-relaxed text-gray-300">{{ $feature['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>


<section id="kategori" class="container-site py-12 reveal">
    <h2 class="section-title text-center text-xl font-black uppercase">
        KOLEKSI <span class="text-windofa">KAMI</span>
    </h2>
    <div class="mt-8 grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-5">
        @foreach ($categories as $category)
            <a href="#produk" class="group overflow-hidden rounded-xl bg-gray-100 shadow-soft transition hover:-translate-y-1">
                <img
                    src="{{ $category[2] }}"
                    alt="{{ $category[0] }}"
                    class="category-card aspect-square w-full bg-gray-200 object-cover transition duration-300 group-hover:scale-[1.02]"
                >
                <div class="px-3 py-3 text-center">
                    <h3 class="text-sm font-black">{{ $category[0] }}</h3>
                    <p class="mt-1 text-[9px] uppercase tracking-widest text-gray-500">{{ $category[1] }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

    <!-- produk populer -->
<section id="produk" class="container-site py-10 reveal">
    <div class="flex items-end justify-between">
        <h2 class="section-title text-xl font-black uppercase">Produk <span class="text-windofa">Populer</span></h2>
        <a href="#kontak" class="text-[10px] font-bold uppercase text-gray-500 hover:text-windofa">Lihat semua →</a>
    </div>
    <div class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
        @foreach ($products as $product)
            <article class="product-card overflow-hidden rounded-lg bg-gray-100 shadow-soft">
                <div class="relative">
                    <img src="{{ $product[3] }}" alt="{{ $product[0] }}" class="w-full bg-gray-200">
                    <span class="absolute left-2 top-2 rounded bg-windofa px-2 py-1 text-[8px] font-black uppercase text-white">Best seller</span>
                </div>
                <div class="p-3">
                    <h3 class="line-clamp-2 min-h-9 text-xs font-bold">{{ $product[0] }}</h3>
                    <p class="mt-1 text-[10px] text-gray-500">{{ $product[1] }}</p>
                    <div class="mt-3 flex items-center justify-between">
                        <strong class="text-xs">{{ $product[2] }}</strong>
                        <a href="#kontak" class="grid h-7 w-7 place-items-center rounded-full bg-windofa text-white">+</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

        <!-- <section id="sablon-manual" class="bg-gray-200 py-10">
            <div class="container-site">
                <h2 class="section-title text-center text-xl font-black uppercase">Sablon <span class="text-windofa">Manual</span></h2>
                <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($manual as $item)
                        <article class="manual-card overflow-hidden rounded-lg bg-gray-100 shadow-soft">
                            <div class="relative overflow-hidden bg-gradient-to-br {{ $item[4] }} to-black p-3 text-white">
                                <img src="{{ $item[3] }}" alt="{{ $item[0] }}" class="w-full rounded object-cover opacity-80 mix-blend-luminosity">
                                <div class="absolute inset-x-3 top-4 text-center drop-shadow-lg">
                                    <p class="text-[9px] font-black uppercase tracking-[.2em]">Sablon manual</p>
                                    <h3 class="mt-2 text-xl font-black uppercase leading-none">{{ $item[0] }}</h3>
                                </div>
                            </div>
                            <div class="p-3">
                                <p class="min-h-9 text-[11px] font-bold leading-4">{{ $item[1] }}</p>
                                <div class="mt-3 flex items-center justify-between">
                                    <strong class="text-xs">{{ $item[2] }}</strong>
                                    <a href="#kontak" class="rounded bg-ink px-2 py-1 text-[9px] font-bold text-white">Detail</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-7 text-center">
                    <a href="#kontak" class="rounded-full bg-windofa px-6 py-3 text-[10px] font-black uppercase text-white shadow">Lihat lebih banyak sablon manual →</a>
                </div>
            </div>
        </section>

        <section id="digital" class="relative overflow-hidden bg-ink py-10 text-white">
            <div class="absolute -right-24 -top-20 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
            <div class="container-site relative">
                <h2 class="section-title text-center text-xl font-black uppercase">Sablon <span class="text-white">Digital</span></h2>
                <div class="mt-8 grid grid-cols-2 gap-3 md:grid-cols-4">
                    @foreach ($digital as $item)
                        <article class="overflow-hidden rounded-lg bg-gray-100 text-ink shadow-soft">
                            <img src="{{ $item[2] }}" alt="{{ $item[0] }}" class="aspect-[4/5] w-full object-cover">
                            <div class="p-3">
                                <h3 class="text-xs font-bold">{{ $item[0] }}</h3>
                                <div class="mt-3 flex items-center justify-between">
                                    <strong class="text-sm">{{ $item[1] }}</strong>
                                    <a href="#kontak" class="rounded bg-windofa px-2 py-1 text-[9px] font-bold text-white">Pesan</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-7 text-center">
                    <a href="#kontak" class="rounded-full bg-windofa px-6 py-3 text-[10px] font-black uppercase text-white">Lihat layanan digital →</a>
                </div>
            </div>
        </section>

        <section class="container-site py-10">
            <h2 class="section-title text-center text-xl font-black uppercase">Jasa <span class="text-windofa">Cetak</span></h2>
            <div class="mx-auto mt-8 grid max-w-4xl grid-cols-1 gap-4 sm:grid-cols-3">
                <article class="overflow-hidden rounded-lg bg-gray-100 shadow-soft">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=800&q=85" class="aspect-[5/4] w-full object-cover" alt="Jasa cetak DTF">
                    <div class="p-4">
                        <h3 class="text-sm font-black">Jasa Print Cetak DTF Meteran</h3>
                        <p class="mt-2 text-xs text-windofa">Mulai Rp 25.000</p>
                    </div>
                </article>
                <article class="overflow-hidden rounded-lg bg-gray-100 shadow-soft">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=85" class="aspect-[5/4] w-full object-cover" alt="Jasa cetak sticker">
                    <div class="p-4">
                        <h3 class="text-sm font-black">Jasa Print Cetak Sticker DTF</h3>
                        <p class="mt-2 text-xs text-windofa">Mulai Rp 160.000</p>
                    </div>
                </article>
                <article class="overflow-hidden rounded-lg bg-gray-100 shadow-soft">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=800&q=85" class="aspect-[5/4] w-full object-cover" alt="Jasa bordir">
                    <div class="p-4">
                        <h3 class="text-sm font-black">Jasa Bordir</h3>
                        <p class="mt-2 text-xs text-windofa">Mulai Rp 10.000</p>
                    </div>
                </article>
            </div>
        </section> -->

        <!-- seo web -->
<section class="border-y border-gray-200 bg-gray-100 py-10 reveal">
    <div class="container-site">
        <div class="space-y-6 text-gray-700">
            <h2 class="text-center text-xl font-black uppercase tracking-tight text-gray-900">
                Pilihan Tepat Supplier Kaos Polos untuk <span class="text-windofa">Bisnis Anda</span>
            </h2>
            <p class="text-justify text-sm leading-relaxed">
                Memilih supplier pakaian yang tepat merupakan langkah penting dalam mengembangkan bisnis. MAGNA BASIC menyediakan berbagai pilihan pakaian polos berkualitas dengan harga kompetitif untuk membantu kebutuhan reseller, pemilik brand clothing, distro, maupun pelaku usaha yang ingin memulai atau mengembangkan bisnis pakaian.
            </p>

            <div class="space-y-2">
                <h3 class="text-base font-bold text-gray-900">
                    Kaos Polos Tanpa Label Merek untuk Brand Anda
                </h3>
                <p class="text-justify text-sm leading-relaxed">
                    Ingin membangun brand pakaian sendiri? MAGNA BASIC menyediakan produk tanpa label merek (No Label) yang memberikan keleluasaan bagi Anda untuk mengembangkan identitas brand sendiri. Tersedia berbagai pilihan bahan, warna, ukuran, dan model yang dapat disesuaikan dengan kebutuhan bisnis Anda.
                </p>
            </div>

            <div class="space-y-2">
                <h3 class="text-base font-bold text-gray-900">
                    Pembelian Satuan, Grosir, hingga Partai Besar
                </h3>
                <p class="text-justify text-sm leading-relaxed">
                    Kualitas pakaian terbaik kini dapat Anda miliki tanpa harus membeli dalam jumlah besar. Kami melayani pembelian satuan tanpa minimal order, grosir, hingga partai besar. Anda dapat menentukan jumlah pembelian sesuai kebutuhan dan anggaran, baik untuk penggunaan pribadi maupun kebutuhan usaha.
                </p>
            </div>

            <div class="space-y-2">
                <h3 class="text-base font-bold text-gray-900">
                    Pilihan Bahan Berkualitas Sesuai Kebutuhan Anda
                </h3>
                <p class="text-justify text-sm leading-relaxed">
                    Setiap orang memiliki preferensi bahan pakaian yang berbeda. MAGNA BASIC menghadirkan pilihan Cotton Combed 30s, 24s, dan 20s dengan karakteristik ketebalan yang beragam, serta Lacoste CVC untuk koleksi polo shirt. Temukan bahan yang sesuai dengan kenyamanan, gaya, dan kebutuhan Anda.
                </p>
            </div>

            <div class="space-y-2">
                <h3 class="text-base font-bold text-gray-900">
                    Pilihan Model Kaos Polos untuk Berbagai Gaya
                </h3>
                <p class="text-justify text-sm leading-relaxed">
                    Tampil sederhana bukan berarti membosankan. Temukan beragam koleksi pakaian polos mulai dari regular fit, boxy, oversize, kaos lengan panjang, polo shirt, hingga kaos anak. Setiap model menawarkan karakter potongan yang berbeda untuk menunjang penampilan sesuai gaya Anda.
                </p>
            </div>

            <div class="space-y-2">
                <h3 class="text-base font-bold text-gray-900">
                    Pakaian Polos Nyaman untuk Aktivitas Sehari-hari
                </h3>
                <p class="text-justify text-sm leading-relaxed">
                    Pakaian polos merupakan pilihan praktis yang mudah dipadukan untuk berbagai kesempatan. Koleksi MAGNA BASIC hadir untuk memenuhi kebutuhan pakaian pria, wanita, dan anak dengan desain minimalis yang cocok digunakan saat bekerja, kuliah, bersantai, maupun beraktivitas sehari-hari.
                </p>
            </div>

            <div class="space-y-2">
                <h3 class="text-base font-bold text-gray-900">
                    Solusi Pakaian untuk Komunitas, Perusahaan, dan Berbagai Acara
                </h3>
                <p class="text-justify text-sm leading-relaxed">
                    Membutuhkan pakaian dalam jumlah banyak untuk seragam kerja, komunitas, kegiatan organisasi, atau acara tertentu? MAGNA BASIC siap membantu Anda menentukan pilihan model, bahan, warna, dan ukuran sesuai kebutuhan serta anggaran. Konsultasikan kebutuhan pemesanan Anda bersama kami sebelum melakukan pembelian.
                </p>
            </div>
        </div>
    </div>
</section>


        <section class="container-site py-10 reveal">
            <h2 class="section-title text-center text-xl font-black uppercase">Penilaian <span class="text-windofa">Pelanggan</span></h2>
            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ([
                ['Kaosnya enak dipake, adem. Buat harian nyaman banget.','Raka Pratama'],
                ['Boxynya pas di badan, nggak terlalu pendek juga. Suka cuttingannya.','Fajar'],
                ['Adminnya ramah, nanya ukuran juga dibantu. Makasih ya!','Dimas Saputra'],
                ['Yang 20s bahannya tebel, jahitannya rapi. Sesuai sama yang aku cari.','Dewi'],
                 ['Suka karena nggak ada label merek. Pas buat kebutuhan usaha aku.','Maya'],
                  ['Lengan panjangnya pas, nggak bikin gerah. Bahannya oke.','Reza Mahendra'],
                   ['Harganya masuk akal buat kualitas segini. Bisa beli satuan juga.','Intan Permata'],
                    ['Packing rapi, admin cepat balas chat. Puas sih sama pelayanannya.','Yusuf'],
                     ['Polonya bagus, kerahnya rapi. Enak buat ngantor.','Arif Hidayat'], ['Oversizenya nyaman banget. Jatuhnya bagus pas dipake.','Bagas'], ['Ordernya nggak ribet, pilihan warna juga banyak. Mantap!','Rizky Aditya'], ['Kaos anaknya lembut, anakku nyaman pakainya. Warnanya juga bagus.','Nadia Putri']
                ] as $review)
                    <blockquote class="rounded-lg border border-gray-200 bg-gray-100 p-5 shadow-soft">
                        <div class="text-sm tracking-widest text-windofa">★★★★★</div>
                        <p class="mt-3 text-sm leading-6 text-gray-600">“{{ $review[0] }}”</p>
                        <footer class="mt-4 text-xs font-black">{{ $review[1] }}</footer>
                    </blockquote>
                @endforeach
            </div>
        </section>

        <!-- kenapa memilih kami -->
 <section class="bg-cream py-10 reveal">
    <div class="container-site">
        <h2 class="section-title text-center text-xl font-black uppercase">
            Kenapa <span class="text-windofa">Memilih Kami?</span>
        </h2>
        <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach ($whyChooseUs as $item)
                <div class="rounded-lg bg-gray-100 p-5 text-center shadow-sm">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center text-windofa">
                        {!! $item[0] !!}
                    </div>
                    <h3 class="mt-3 text-xs font-black uppercase">{{ $item[1] }}</h3>
                    <p class="mt-2 text-[11px] leading-5 text-gray-500">{{ $item[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

        <!-- identitas kami -->
<section id="tentang" class="container-site py-10 reveal">
    <div>
        <h2 class="text-center text-2xl font-black uppercase tracking-tight text-gray-900">
            IDENTITAS KAMI
        </h2>

        <div class="mt-8">
            <img
                src="{{ asset('images/identitasicon.png') }}"
                alt="Identitas dan layanan MAGNA BASIC"
                class="w-full object-contain"
            >
        </div>

        <div class="mt-6 space-y-5 text-md leading-relaxed text-gray-700">
            <p class="text-justify">
                MAGNA BASIC merupakan penyedia pakaian polos yang menjadikan kaos polos sebagai produk utama. Kami mengutamakan kualitas bahan, kenyamanan, ketepatan potongan, dan harga terbaik untuk setiap pelanggan. Kami hadir untuk memenuhi kebutuhan pakaian sehari-hari sekaligus menjadi mitra bagi reseller, pemilik brand clothing, distro, toko pakaian, komunitas, perusahaan, serta berbagai pelaku usaha di Indonesia.
            </p>
            <p class="text-justify">
                Seluruh produk kami tersedia tanpa label merek (No Label) untuk memberikan keleluasaan kepada pelanggan dalam memenuhi kebutuhan pribadi maupun mengembangkan bisnis. Kami melayani pembelian satuan tanpa minimal order, grosir, hingga partai besar dengan jangkauan pengiriman ke seluruh Indonesia. Sebagai bentuk tanggung jawab dan komitmen terhadap kepuasan pelanggan, kami menyediakan garansi penukaran produk apabila produk yang dikirim tidak sesuai.
            </p>
        </div>
    </div>
</section>


    </main>

    <footer id="kontak" class="bg-[#101318] py-10 text-white reveal">
        <div class="container-site grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <a href="#" class="flex items-center gap-2">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-windofa text-2xl font-black">M</span>
                    <span><strong class="block text-xl">WINDOFA</strong><small class="text-[9px] tracking-[.3em] text-gray-400">APPAREL</small></span>
                </a>
                <p class="mt-4 max-w-xs text-xs leading-6 text-gray-400">Partner custom apparel, sablon, dan printing untuk kebutuhan personal, komunitas, dan bisnis.</p>
                <div class="mt-4 flex gap-2">
                    <a href="#" class="grid h-8 w-8 place-items-center rounded-full bg-white/10 text-xs">ig</a>
                    <a href="#" class="grid h-8 w-8 place-items-center rounded-full bg-white/10 text-xs">fb</a>
                    <a href="#" class="grid h-8 w-8 place-items-center rounded-full bg-white/10 text-xs">tk</a>
                </div>
            </div>
            <div>
                <h3 class="text-xs font-black uppercase text-white">Menu</h3>
                <ul class="mt-4 space-y-3 text-xs text-gray-400">
                    <li><a href="#kategori" class="hover:text-white">Kategori Produk</a></li>
                    <li><a href="#produk" class="hover:text-white">Produk Populer</a></li>
                    <li><a href="#sablon-manual" class="hover:text-white">Sablon Manual</a></li>
                    <li><a href="#digital" class="hover:text-white">Sablon Digital</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-xs font-black uppercase text-white">Informasi</h3>
                <ul class="mt-4 space-y-3 text-xs text-gray-400">
                    <li><a href="#tentang" class="hover:text-white">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-white">Cara Pemesanan</a></li>
                    <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-white">Syarat & Ketentuan</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-xs font-black uppercase text-white">Hubungi Kami</h3>
                <ul class="mt-4 space-y-3 text-xs leading-5 text-gray-400">
                    <li>☎ +62 812-0000-0000</li>
                    <li>✉ hello@windofaapparel.com</li>
                    <li>⌖ Indonesia</li>
                    <li>Senin – Sabtu, 09.00 – 17.00</li>
                </ul>
                <a href="https://wa.me/6281200000000" class="mt-5 inline-block rounded bg-windofa px-4 py-2.5 text-[10px] font-black uppercase">Chat WhatsApp</a>
            </div>
        </div>
        <div class="container-site mt-9 border-t border-white/10 pt-5 text-center text-[10px] text-gray-500">© {{ date('Y') }} Windofa Apparel. All rights reserved.</div>
    </footer>

    <a href="https://wa.me/6281200000000" aria-label="Chat WhatsApp" class="fixed bottom-5 right-5 z-40 grid h-12 w-12 place-items-center rounded-full bg-green-500 text-2xl text-white shadow-xl">
        <svg class="h-8 w-8 fill-current" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 1.856.001 3.598.723 4.907 2.034 1.31 1.311 2.031 3.054 2.03 4.908-.001 3.825-3.113 6.938-6.937 6.938z"/>
        </svg>
    </a>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Mobile Menu Toggle
        const menuButton = document.getElementById('menuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        if (menuButton && mobileMenu) {
            menuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('open');
                menuButton.textContent = mobileMenu.classList.contains('open') ? '✕' : '☰';
            });
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.remove('open');
                    menuButton.textContent = '☰';
                });
            });
        }

        // 2. Hero Slider (Auto-play + Hover Pause + Mobile Swipe)
        const track = document.getElementById('heroTrack');
        const slider = document.getElementById('heroSlider');
        const prevBtn = document.getElementById('prevSlide');
        const nextBtn = document.getElementById('nextSlide');
        const dots = document.querySelectorAll('.hero-dot');

        if (track && dots.length > 0) {
            let currentSlide = 0;
            const totalSlides = dots.length;
            let autoSlideTimer;
            let touchStartX = 0;

            const updateSlider = (index) => {
                currentSlide = (index + totalSlides) % totalSlides;
                track.style.transform = `translateX(-${currentSlide * 100}%)`;
                dots.forEach((dot, i) => {
                    if (i === currentSlide) {
                        dot.classList.add('w-6', 'bg-gray-900');
                        dot.classList.remove('bg-gray-500/70');
                    } else {
                        dot.classList.remove('w-6', 'bg-gray-900');
                        dot.classList.add('bg-gray-500/70');
                    }
                });
            };

            const startAutoSlide = () => {
                stopAutoSlide();
                autoSlideTimer = setInterval(() => updateSlider(currentSlide + 1), 4500);
            };

            const stopAutoSlide = () => {
                if (autoSlideTimer) clearInterval(autoSlideTimer);
            };

            prevBtn?.addEventListener('click', () => {
                updateSlider(currentSlide - 1);
                startAutoSlide();
            });

            nextBtn?.addEventListener('click', () => {
                updateSlider(currentSlide + 1);
                startAutoSlide();
            });

            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    updateSlider(Number(dot.dataset.slide));
                    startAutoSlide();
                });
            });

            slider?.addEventListener('mouseenter', stopAutoSlide);
            slider?.addEventListener('mouseleave', startAutoSlide);

            slider?.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
                stopAutoSlide();
            }, { passive: true });

            slider?.addEventListener('touchend', (e) => {
                const diff = touchStartX - e.changedTouches[0].screenX;
                if (Math.abs(diff) > 45) {
                    updateSlider(diff > 0 ? currentSlide + 1 : currentSlide - 1);
                }
                startAutoSlide();
            }, { passive: true });

            startAutoSlide();
        }

        // 3. Scroll Reveal Animation
        const revealElements = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window && revealElements.length > 0) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            revealElements.forEach(el => observer.observe(el));
        } else {
            revealElements.forEach(el => el.classList.add('is-visible'));
        }
    });
</script>

</body>
</html>
