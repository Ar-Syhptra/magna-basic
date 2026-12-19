<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <meta name="description" content="Windofa Apparel melayani sablon kaos, custom apparel, sablon manual, sablon digital, dan jasa cetak.">
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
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
        body { font-family: Arial, Helvetica, sans-serif; }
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
    </style>
</head>
<body class="bg-gray-100 text-ink antialiased">
    @php
        $heroSlides = [
            ['src' => asset('images/halamanutama.png'), 'alt' => 'Slide 1 Magna Basic'],
            ['src' => asset('images/halamanutama2.png'), 'alt' => 'Slide 2 Kaos Polos'],
            ['src' => asset('images/halamanutama.png'), 'alt' => 'Slide 3 Oversize'],
        ];
        $categories = [
            ['Regular T-Shirt','Kaos Polos','https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=700&q=85'],
            ['Boxy T-Shirt','Kaos Polos','https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?auto=format&fit=crop&w=700&q=85'],
            ['Oversize T-Shirt','Kaos Polos','https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=700&q=85'],
            ['Polo Shirt','Kaos Polos','https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=700&q=85'],
        ];
        $products = [
            ['Kaos Polos Premium','Cotton combed 24s','Rp 37.000','https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=700&q=85'],
            ['Kaos Custom Oversize','Cotton combed','Rp 28.000','https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&fit=crop&w=700&q=85'],
            ['Jaket Varsity Custom','Bordir & sablon','Rp 150.000','https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=700&q=85'],
            ['Kaos Premium Basic','Cotton combed 30s','Rp 100.000','https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?auto=format&fit=crop&w=700&q=85'],
            ['Kaos Custom Printing','Full color print','Rp 45.000','https://images.unsplash.com/photo-1562157873-818bc0726f68?auto=format&fit=crop&w=700&q=85'],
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
    @endphp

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
                <a class="nav-link" href="#produk">Classic Regular</a>
                <a class="nav-link" href="#produk">Streetwear</a>
                <a class="nav-link" href="#sablon-manual">Smart Casual</a>
                <a class="nav-link" href="#digital">Populer</a>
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
                <a class="py-2" href="#kategori">Kategori</a>
                <a class="py-2" href="#produk">Produk Populer</a>
                <a class="py-2" href="#sablon-manual">Sablon Manual</a>
                <a class="py-2" href="#digital">Sablon Digital</a>
                <a class="py-2" href="#tentang">Tentang Kami</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="container-site pt-5">
            <div id="heroSlider" class="relative h-[240px] overflow-hidden rounded-xl bg-gray-200 sm:h-[340px] md:h-[440px]">
                <div id="heroTrack" class="flex h-full transition-transform duration-300 ease-out">
                    @foreach ($heroSlides as $slide)
                        <div class="flex h-full w-full shrink-0 items-center justify-center bg-gray-100">
                            <img
                                src="{{ $slide['src'] }}"
                                alt="{{ $slide['alt'] }}"
                                class="h-full w-full object-contain"
                            >
                        </div>
                    @endforeach
                </div>

                <button
                    id="prevSlide"
                    type="button"
                    aria-label="Slide sebelumnya"
                    class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-gray-100/90 px-3 py-2 text-lg font-bold text-gray-900 shadow hover:bg-gray-200"
                >
                    &#8249;
                </button>

                <button
                    id="nextSlide"
                    type="button"
                    aria-label="Slide berikutnya"
                    class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-gray-100/90 px-3 py-2 text-lg font-bold text-gray-900 shadow hover:bg-gray-200"
                >
                    &#8250;
                </button>

                <div id="heroDots" class="absolute bottom-3 left-1/2 flex -translate-x-1/2 gap-2">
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

        <section class="mt-5 bg-cream">
            <div class="container-site grid grid-cols-2 gap-4 py-6 md:grid-cols-4 md:gap-7">
                @foreach ([['◇','Bahan Berkualitas','Material pilihan dan nyaman dipakai'],['✂','Harga Terjangkau','Harga kompetitif untuk semua kebutuhan'],['✓','Garansi Profesional','Dikerjakan dengan standar terbaik'],['▣','Pengerjaan Tepat Waktu','Proses produksi terencana']] as $feature)
                    <div class="flex items-center gap-3 border-r border-gray-200 last:border-0">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full border-2 border-windofa text-xl font-black text-windofa">{{ $feature[0] }}</span>
                        <div>
                            <h3 class="text-[11px] font-black uppercase">{{ $feature[1] }}</h3>
                            <p class="mt-1 text-[10px] leading-4 text-gray-500">{{ $feature[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="container-site py-8">
            <div class="promo-bg relative flex min-h-[210px] items-center justify-between overflow-hidden rounded-lg px-6 py-7 text-white shadow-soft md:px-12">
                <div class="relative z-10 max-w-sm">
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-300">Special offer</p>
                    <h2 class="mt-2 text-3xl font-black uppercase leading-tight md:text-4xl">Beli banyak<br>lebih hemat!</h2>
                    <p class="mt-1 text-sm font-bold uppercase text-gray-300">Diskon hingga <span class="text-4xl text-white">30%</span></p>
                    <a href="#kontak" class="mt-4 inline-block rounded bg-windofa px-5 py-2 text-[10px] font-black uppercase">Klaim penawaran</a>
                </div>
                <div class="hidden items-end gap-2 pr-8 md:flex">
                    @foreach ($swatches as $swatch)
                        <div class="{{ $swatch }} h-32 w-20 rounded-t-[45%] border border-white/10 shadow-xl"></div>
                    @endforeach
                </div>
                <div class="relative z-10 max-w-[170px] text-right">
                    <span class="text-4xl">🚚</span>
                    <h3 class="mt-2 text-lg font-black uppercase leading-tight">Pengiriman<br>seluruh Indonesia</h3>
                </div>
            </div>
        </section>

        <section id="kategori" class="container-site py-8">
            <h2 class="section-title text-center text-xl font-black uppercase">Kategori <span class="text-windofa">Pakaian Polos</span></h2>
            <div class="mt-8 grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-5">
                @foreach ($categories as $category)
                    <a href="#produk" class="group overflow-hidden rounded-xl bg-gray-100 shadow-soft transition hover:-translate-y-1">
                        <img src="{{ $category[2] }}" alt="{{ $category[0] }}" class="category-card w-full bg-gray-200 transition duration-300 group-hover:scale-[1.02]">
                        <div class="px-3 py-3 text-center">
                            <h3 class="text-sm font-black">{{ $category[0] }}</h3>
                            <p class="mt-1 text-[9px] uppercase tracking-widest text-gray-500">{{ $category[1] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <section id="produk" class="container-site py-10">
            <div class="flex items-end justify-between">
                <h2 class="section-title text-xl font-black uppercase">Produk <span class="text-windofa">Populer</span></h2>
                <a href="#kontak" class="text-[10px] font-bold uppercase text-gray-500 hover:text-windofa">Lihat semua →</a>
            </div>
            <div class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5">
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

        <section id="sablon-manual" class="bg-gray-200 py-10">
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
        </section>

        <section class="border-y border-gray-200 bg-gray-100 py-8">
            <div class="container-site">
                <h2 class="section-title text-center text-lg font-black uppercase">Our <span class="text-windofa">Clients</span></h2>
                <div class="mt-7 grid grid-cols-3 items-center gap-4 text-center sm:grid-cols-6">
                    @foreach (['JNE','BCA','MNC','Gojek','BANK','INDUSTRI'] as $client)
                        <div class="rounded bg-gray-200 px-2 py-4 text-sm font-black tracking-tight text-gray-500 shadow-sm">{{ $client }}</div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="container-site py-10">
            <h2 class="section-title text-center text-xl font-black uppercase">Ulasan <span class="text-windofa">Pelanggan</span></h2>
            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ([['Pelayanan cepat dan hasil sablon rapi. Proses pemesanan juga mudah.','Andi Pratama'],['Kualitas bahan bagus, warna sesuai desain. Bakal order lagi untuk kebutuhan komunitas.','Dina Larasati'],['Timnya komunikatif dan pengerjaan sesuai estimasi. Recommended!','Rizky Maulana']] as $review)
                    <blockquote class="rounded-lg border border-gray-200 bg-gray-100 p-5 shadow-soft">
                        <div class="text-sm tracking-widest text-windofa">★★★★★</div>
                        <p class="mt-3 text-sm leading-6 text-gray-600">“{{ $review[0] }}”</p>
                        <footer class="mt-4 text-xs font-black">{{ $review[1] }}</footer>
                    </blockquote>
                @endforeach
            </div>
        </section>

        <section class="bg-cream py-10">
            <div class="container-site">
                <h2 class="section-title text-center text-xl font-black uppercase">Kenapa <span class="text-windofa">Memilih Kami?</span></h2>
                <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ([['♧','Bahan Berkualitas','Material pilihan yang nyaman dan tahan lama.'],['▣','Harga Bersaing','Solusi produksi sesuai kebutuhan dan anggaran.'],['✦','Pengerjaan Rapi','Ditangani oleh tim berpengalaman.'],['✓','Tepat Waktu','Produksi terjadwal dan pengiriman terpantau.']] as $item)
                        <div class="rounded-lg bg-gray-100 p-5 text-center shadow-sm">
                            <span class="text-3xl text-windofa">{{ $item[0] }}</span>
                            <h3 class="mt-3 text-xs font-black uppercase">{{ $item[1] }}</h3>
                            <p class="mt-2 text-[11px] leading-5 text-gray-500">{{ $item[2] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="tentang" class="container-site grid gap-7 py-12 md:grid-cols-2 md:items-center">
            <div>
                <p class="text-xs font-black uppercase tracking-widest text-windofa">Who we are</p>
                <h2 class="mt-2 text-2xl font-black uppercase">Tentang <span class="text-windofa">Kami</span></h2>
                <p class="mt-4 text-sm leading-7 text-gray-600">Windofa Apparel hadir sebagai partner kebutuhan custom apparel dan printing. Kami membantu personal, komunitas, maupun bisnis mewujudkan produk dengan desain sendiri dan kualitas yang dapat diandalkan.</p>
                <ul class="mt-4 space-y-2 text-xs font-semibold text-gray-600">
                    <li>✓ Pilihan bahan dan layanan beragam</li>
                    <li>✓ Bisa konsultasi kebutuhan produksi</li>
                    <li>✓ Mendukung pesanan personal maupun partai</li>
                </ul>
                <a href="#kontak" class="mt-6 inline-block rounded bg-windofa px-5 py-3 text-[10px] font-black uppercase text-white">Hubungi kami</a>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=800&q=85" alt="Produksi apparel" class="h-56 w-full rounded-lg object-cover">
                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=800&q=85" alt="Proses produksi" class="mt-8 h-56 w-full rounded-lg object-cover">
            </div>
        </section>
    </main>

    <footer id="kontak" class="bg-[#101318] py-10 text-white">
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
        const menuButton = document.getElementById('menuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        menuButton?.addEventListener('click', () => mobileMenu.classList.toggle('open'));
        mobileMenu?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => mobileMenu.classList.remove('open')));

        (function () {
            const track = document.getElementById('heroTrack');
            const prevBtn = document.getElementById('prevSlide');
            const nextBtn = document.getElementById('nextSlide');
            const dots = Array.from(document.querySelectorAll('#heroDots .hero-dot'));
            if (!track || !prevBtn || !nextBtn || dots.length === 0) return;

            let currentIndex = 0;
            const totalSlides = dots.length;

            function updateSlider(index) {
                currentIndex = (index + totalSlides) % totalSlides;
                track.style.transform = `translateX(-${currentIndex * 100}%)`;

                dots.forEach((dot, i) => {
                    if (i === currentIndex) {
                        dot.classList.remove('bg-gray-500/70');
                        dot.classList.add('w-6', 'bg-gray-900');
                    } else {
                        dot.classList.remove('w-6', 'bg-gray-900');
                        dot.classList.add('bg-gray-500/70');
                    }
                });
            }

            prevBtn.addEventListener('click', () => updateSlider(currentIndex - 1));
            nextBtn.addEventListener('click', () => updateSlider(currentIndex + 1));

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    const target = Number(dot.dataset.slide);
                    if (!Number.isNaN(target)) {
                        updateSlider(target);
                    }
                });
            });
        })();
    </script>
</body>
</html>
