@php
    $en = app()->getLocale() === 'en';

    $chapters = [
        [
            'kicker' => $en ? 'Engineering & software' : 'Ingénierie & logiciels',
            'title' => $en
                ? 'The technical partner for engineering firms in Niger.'
                : 'Le partenaire technique des bureaux d’études au Niger.',
            'text' => $en
                ? 'Official licenses for construction, civil engineering, surveying, mining, and accounting, plus professional training in Niamey.'
                : 'Licences officielles pour le BTP, le génie civil, la topographie, les mines et la comptabilité, et formations professionnelles à Niamey.',
            'caption' => $en
                ? 'Software that follows the job site, from the model to the field.'
                : 'Des logiciels qui suivent le chantier, du modèle au terrain.',
        ],
        [
            'kicker' => $en ? 'Training center' : 'Centre de formation',
            'title' => $en
                ? 'Hands-on courses in AutoCAD, Revit, Civil 3D, Plaxis, and Sage.'
                : 'Des formations pratiques sur AutoCAD, Revit, Civil 3D, Plaxis et Sage.',
            'text' => $en
                ? 'Upskill your teams in person in Niamey, on-site at your company, or remotely.'
                : 'Montez en compétence en présentiel à Niamey, en intra-entreprise ou à distance.',
            'caption' => $en
                ? 'Practical sessions for the people who deliver the projects.'
                : 'Des sessions pratiques pour celles et ceux qui livrent les projets.',
        ],
        [
            'kicker' => $en ? 'Official distributor' : 'Distributeur officiel',
            'title' => $en
                ? 'Official software licenses, deployed and supported in Niger.'
                : 'Des licences officielles, déployées et suivies au Niger.',
            'text' => $en
                ? 'Installation, rollout, and responsive technical support for companies and engineering offices.'
                : 'Installation, mise en service et assistance technique réactive pour les entreprises et bureaux d’études.',
            'caption' => $en
                ? 'A local team when the license, the install, or the project needs an answer.'
                : 'Une équipe locale quand la licence, l’installation ou le projet demande une réponse.',
        ],
    ];

    $services = [
        [
            'num' => '01',
            'title' => $en ? 'Advice & analysis' : 'Conseil & analyse',
            'text' => $en
                ? 'A clear reading of the software and hardware your engineering and management projects actually need.'
                : 'Une lecture claire des logiciels et des matériels dont vos projets d’ingénierie et de gestion ont vraiment besoin.',
        ],
        [
            'num' => '02',
            'title' => $en ? 'Hardware & software' : 'Matériels & logiciels',
            'text' => $en
                ? 'Official licenses and certified equipment from Autodesk, Trimble, Plaxis, Sage, and Microsoft.'
                : 'Licences officielles et équipements certifiés Autodesk, Trimble, Plaxis, Sage et Microsoft.',
        ],
        [
            'num' => '03',
            'title' => $en ? 'Cybersecurity' : 'Cybersécurité',
            'text' => $en
                ? 'Data protection, backups, and a tighter grip on your IT infrastructure.'
                : 'Protection des données, sauvegardes et mise en ordre de votre infrastructure informatique.',
        ],
        [
            'num' => '04',
            'title' => $en ? 'Training & support' : 'Formation & assistance',
            'text' => $en
                ? 'Teams that get better at the tools, and technical support that answers from Niamey.'
                : 'Des équipes qui progressent sur les outils, et un support technique qui répond depuis Niamey.',
        ],
    ];

    $sectors = $en
        ? ['Construction', 'Civil engineering', 'Surveying', 'Mining', 'Accounting']
        : ['BTP', 'Génie civil', 'Topographie', 'Mines', 'Comptabilité'];

    $fallbackPartners = [
        ['src' => 'images/Partener_brand/autodesk.svg', 'alt' => 'Autodesk'],
        ['src' => 'images/Partener_brand/graphisoft.svg', 'alt' => 'Graphisoft'],
        ['src' => 'images/Partener_brand/trimble.svg', 'alt' => 'Trimble'],
        ['src' => 'images/Partener_brand/bentley.svg', 'alt' => 'Bentley Systems'],
        ['src' => 'images/Partener_brand/microsoft.svg', 'alt' => 'Microsoft'],
        ['src' => 'images/Partener_brand/cypecad.svg', 'alt' => 'Cypecad MEP'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SOFT SOLUTIONS Tech & Ingénierie | Niamey, Niger</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,520;9..144,640&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body
    class="bg-[#F6F3EE] font-['Outfit',sans-serif] text-[#10182B] antialiased selection:bg-[#E86A00] selection:text-white"
    :class="quoteModal ? 'overflow-hidden' : ''"
    x-data="homePage(@js([
        'quoteModal' => $errors->any(),
        'quoteSubject' => old('selected_items', ''),
        'quoteType' => old('quote_type', 'products'),
        'chapters' => $chapters,
    ]))"
    @keydown.escape.window="quoteModal = false; mobileMenu = false"
>
<script>
    function homePage(config) {
        return {
            mobileMenu: false,
            quoteModal: config.quoteModal,
            quoteSubject: config.quoteSubject,
            quoteType: config.quoteType,
            chapter: 0,
            chapters: config.chapters,
            openQuote(subject = '', type = 'products') {
                this.quoteSubject = subject;
                this.quoteType = type;
                this.quoteModal = true;
                this.mobileMenu = false;
            },
        };
    }
</script>

    <div class="border-b border-[#E2DCD2] bg-[#F6F3EE]">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-2 text-[11px] font-medium tracking-[0.14em] uppercase text-[#5C6578] sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <span>Niamey, Niger</span>
                <a href="tel:+22796227914" class="hover:text-[#10182B]">+227 96 22 79 14</a>
                <a href="mailto:kader.hamidou@softsolutions.ne" class="hidden hover:text-[#10182B] md:inline">kader.hamidou@softsolutions.ne</a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('lang.switch', 'fr') }}" class="{{ $en ? 'hover:text-[#10182B]' : 'text-[#E86A00]' }}" @if(! $en) aria-current="true" @endif>FR</a>
                <span class="text-[#C9C1B6]">/</span>
                <a href="{{ route('lang.switch', 'en') }}" class="{{ $en ? 'text-[#E86A00]' : 'hover:text-[#10182B]' }}" @if($en) aria-current="true" @endif>EN</a>
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-40 border-b border-[#E2DCD2] bg-[#F6F3EE]/95 backdrop-blur">
        <div class="mx-auto flex h-[4.5rem] max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}" alt="Soft Solutions" class="h-11 w-auto">
                <span class="leading-none">
                    <span class="block text-sm font-semibold tracking-[0.16em]">SOFT SOLUTIONS</span>
                    <span class="mt-1 block text-[11px] font-medium tracking-wide text-[#E86A00]">Tech & Ingénierie</span>
                </span>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium lg:flex">
                <a href="{{ route('home') }}" class="text-[#E86A00]" aria-current="page">{{ $en ? 'Home' : 'Accueil' }}</a>
                <a href="{{ route('products.index') }}" class="text-[#10182B] hover:text-[#E86A00]">{{ $en ? 'Products' : 'Produits' }}</a>
                <a href="{{ route('formations.index') }}" class="text-[#10182B] hover:text-[#E86A00]">{{ $en ? 'Training' : 'Formations' }}</a>
                <a href="#consulting" class="text-[#10182B] hover:text-[#E86A00]">Consulting</a>
                <a href="#apropos" class="text-[#10182B] hover:text-[#E86A00]">{{ $en ? 'About' : 'À propos' }}</a>
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                @auth
                    <div x-data="{ userDropdown: false }" @mouseenter="userDropdown = true" @mouseleave="userDropdown = false" class="relative">
                        <button type="button" @click="userDropdown = !userDropdown" aria-label="{{ $en ? 'Account menu' : 'Menu du compte' }}" title="{{ auth()->user()->name }}"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-[#10182B] text-[#10182B] hover:bg-[#10182B] hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </button>
                        <div x-show="userDropdown" x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute right-0 z-50 mt-2 w-56 border border-[#E2DCD2] bg-white py-2 shadow-xl">
                            <div class="border-b border-[#E2DCD2] px-4 py-2.5">
                                <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] font-medium uppercase tracking-wider text-[#E86A00]">{{ auth()->user()->role->value }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm hover:bg-[#F6F3EE]">{{ $en ? 'Profile' : 'Profil' }}</a>
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 text-sm hover:bg-[#F6F3EE]">Dashboard</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2.5 text-left text-sm font-medium text-[#9A3412] hover:bg-[#F6F3EE]">{{ $en ? 'Log out' : 'Se déconnecter' }}</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium hover:text-[#E86A00]">{{ $en ? 'Log in' : 'Se connecter' }}</a>
                @endauth
                <button type="button" @click="openQuote()" class="bg-[#E86A00] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#C45500]">
                    {{ $en ? 'Request a quote' : 'Demander un devis' }}
                </button>
            </div>

            <button type="button" @click="mobileMenu = !mobileMenu" class="p-2 lg:hidden" :aria-expanded="mobileMenu.toString()" aria-label="{{ $en ? 'Open menu' : 'Ouvrir le menu' }}">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        <div x-show="mobileMenu" x-cloak class="border-t border-[#E2DCD2] bg-[#F6F3EE] px-4 py-4 text-sm font-medium lg:hidden">
            <div class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="py-2 text-[#E86A00]">{{ $en ? 'Home' : 'Accueil' }}</a>
                <a href="{{ route('products.index') }}" class="py-2">{{ $en ? 'Products' : 'Produits' }}</a>
                <a href="{{ route('formations.index') }}" class="py-2">{{ $en ? 'Training' : 'Formations' }}</a>
                <a href="#consulting" @click="mobileMenu = false" class="py-2">Consulting</a>
                <a href="#apropos" @click="mobileMenu = false" class="py-2">{{ $en ? 'About' : 'À propos' }}</a>
                @auth
                    <a href="{{ route('profile.edit') }}" class="mt-2 border-t border-[#E2DCD2] py-2">{{ $en ? 'Profile' : 'Profil' }}</a>
                    <a href="{{ route('dashboard') }}" class="py-2">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="py-2 text-left text-[#9A3412]">{{ $en ? 'Log out' : 'Se déconnecter' }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mt-2 border-t border-[#E2DCD2] py-2">{{ $en ? 'Log in' : 'Se connecter' }}</a>
                @endauth
                <button type="button" @click="openQuote()" class="mt-3 bg-[#E86A00] px-4 py-3 text-white">{{ $en ? 'Request a quote' : 'Demander un devis' }}</button>
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="bg-[#10182B] px-4 py-3 text-center text-sm text-white">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-[#9A3412] px-4 py-3 text-center text-sm text-white">{{ session('error') }}</div>
    @endif

    <main>
        <section class="mx-auto grid max-w-7xl items-end gap-10 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-16">
            <div class="lg:col-span-7">
                <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#E86A00]" x-text="chapters[chapter].kicker">{{ $chapters[0]['kicker'] }}</p>
                <h1 class="mt-4 max-w-3xl font-['Fraunces',serif] text-4xl font-medium leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl" x-text="chapters[chapter].title">{{ $chapters[0]['title'] }}</h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-[#3E475C] sm:text-lg" x-text="chapters[chapter].text">{{ $chapters[0]['text'] }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('products.index') }}" class="bg-[#10182B] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1C2A4A]">{{ $en ? 'See the products' : 'Voir les produits' }}</a>
                    <a href="{{ route('formations.index') }}" class="border border-[#10182B] px-5 py-3 text-sm font-semibold hover:bg-[#10182B] hover:text-white">{{ $en ? 'See the training' : 'Voir les formations' }}</a>
                </div>
                <div class="mt-10 grid gap-3 sm:grid-cols-3">
                    <template x-for="(item, index) in chapters" :key="index">
                        <button type="button" @click="chapter = index"
                            class="border px-4 py-3 text-left transition"
                            :class="chapter === index ? 'border-[#10182B] bg-[#10182B] text-[#F6F3EE]' : 'border-[#E2DCD2] bg-white/60 hover:border-[#10182B]'">
                            <span class="block text-[11px] tracking-[0.18em]" x-text="'0' + (index + 1)"></span>
                            <span class="mt-1 block text-sm font-medium" x-text="item.kicker"></span>
                        </button>
                    </template>
                </div>
            </div>

            <figure class="relative lg:col-span-5">
                <div class="absolute -left-3 -top-3 hidden h-full w-full border border-[#E86A00] lg:block" aria-hidden="true"></div>
                <div class="relative overflow-hidden bg-[#10182B]">
                    <img src="{{ asset('images/hero/software_sale.jpg') }}" alt="{{ $en ? 'Engineer reviewing a construction model on site' : 'Ingénieur consultant un modèle de chantier' }}" class="aspect-[4/5] w-full object-cover object-[72%_center] sm:aspect-[5/4] lg:aspect-[4/5]">
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#10182B] via-[#10182B]/80 to-transparent p-5 text-white">
                        <p class="font-['Fraunces',serif] text-lg leading-snug" x-text="chapters[chapter].caption">{{ $chapters[0]['caption'] }}</p>
                    </figcaption>
                </div>
            </figure>
        </section>

        <section class="border-y border-[#E2DCD2] bg-white" aria-label="{{ $en ? 'Official partners' : 'Partenaires officiels' }}">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <p class="text-center text-[11px] font-semibold tracking-[0.22em] uppercase text-[#8A8175]">
                    {{ $en ? 'Official partner and distributor' : 'Partenaire et distributeur officiel' }}
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-x-10 gap-y-6">
                    @forelse($partners as $partner)
                        @if($partner->website_url)
                            <a href="{{ $partner->website_url }}" target="_blank" rel="noopener noreferrer" title="{{ $partner->name }}">
                                <img src="{{ asset('storage/'.$partner->logo) }}" alt="{{ $partner->name }}" class="h-8 w-auto object-contain">
                            </a>
                        @else
                            <img src="{{ asset('storage/'.$partner->logo) }}" alt="{{ $partner->name }}" title="{{ $partner->name }}" class="h-8 w-auto object-contain">
                        @endif
                    @empty
                        @foreach($fallbackPartners as $partner)
                            <img src="{{ asset($partner['src']) }}" alt="{{ $partner['alt'] }}" class="h-8 w-auto object-contain">
                        @endforeach
                    @endforelse
                </div>
            </div>
        </section>

        <section id="apropos" class="scroll-mt-24 mx-auto grid max-w-7xl gap-12 px-4 py-20 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#E86A00]">Soft Solutions Niger</p>
                <h2 class="mt-3 font-['Fraunces',serif] text-4xl leading-tight">{{ $en ? 'Who we are' : 'Qui sommes-nous' }}</h2>
                <p class="mt-4 text-lg text-[#3E475C]">{{ $en ? 'A technology house based in Niamey.' : 'Une maison de technologie installée à Niamey.' }}</p>
            </div>
            <div class="lg:col-span-7">
                <p class="text-lg leading-relaxed text-[#10182B]">
                    {{ $en
                        ? 'Soft Solutions is a technology company specialized in training and in the sale of IT and electronic solutions for building, civil engineering, mining, and management.'
                        : 'Soft Solutions est une société de Tech spécialisée dans la formation et la vente de solutions informatiques et électroniques pour les métiers de Bâtiment, Génie Civil, Mines et Gestion.' }}
                </p>
                <p class="mt-4 leading-relaxed text-[#3E475C]">
                    {{ $en
                        ? 'We walk companies and professionals toward technical work they can trust: the right license, a team that knows the tool, and support that stays in the country.'
                        : 'Nous accompagnons les entreprises et les professionnels vers un travail technique fiable : la bonne licence, une équipe qui maîtrise l’outil, et un support qui reste dans le pays.' }}
                </p>
                <p class="mt-8 text-sm text-[#5C6578]">
                    HAMIDOU DOULA Kader
                    <span class="mx-2 text-[#C9C1B6]">·</span>
                    {{ $en ? 'CEO & Founder' : 'CEO & Fondateur' }}
                    <span class="mx-2 text-[#C9C1B6]">·</span>
                    Niamey
                </p>
                <dl class="mt-8 grid grid-cols-2 gap-px border border-[#E2DCD2] bg-[#E2DCD2] sm:grid-cols-5">
                    @foreach($sectors as $sector)
                        <div class="bg-[#F6F3EE] px-3 py-4">
                            <dt class="text-[10px] tracking-[0.16em] uppercase text-[#8A8175]">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</dt>
                            <dd class="mt-1 text-sm font-medium">{{ $sector }}</dd>
                        </div>
                    @endforeach
                </dl>
                <div class="mt-8 flex flex-wrap gap-3">
                    <button type="button" @click="openQuote(@js($en ? 'General information' : 'Demande d’information générale'))" class="bg-[#E86A00] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#C45500]">
                        {{ $en ? 'Talk to the team' : 'Parler à l’équipe' }}
                    </button>
                    <a href="{{ route('products.index') }}" class="border border-[#10182B] px-5 py-2.5 text-sm font-semibold hover:bg-[#10182B] hover:text-white">
                        {{ $en ? 'Official licenses' : 'Licences officielles' }}
                    </a>
                </div>
            </div>
        </section>

        <section id="consulting" class="scroll-mt-24 border-y border-[#E2DCD2] bg-white">
            <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-7">
                        <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#E86A00]">Consulting</p>
                        <h2 class="mt-3 font-['Fraunces',serif] text-4xl leading-tight">{{ $en ? 'Why teams call Soft Solutions' : 'Pourquoi les équipes appellent Soft Solutions' }}</h2>
                    </div>
                    <p class="text-[#3E475C] lg:col-span-5">{{ $en ? 'Four ways we take a technical need from the first question to a working setup.' : 'Quatre façons de faire passer un besoin technique de la première question à une installation qui tourne.' }}</p>
                </div>
                <div class="mt-12 divide-y divide-[#E2DCD2] border-y border-[#E2DCD2]">
                    @foreach($services as $service)
                        <article class="grid gap-3 py-7 md:grid-cols-12 md:items-start md:gap-6">
                            <p class="font-['Fraunces',serif] text-3xl text-[#E86A00] md:col-span-2">{{ $service['num'] }}</p>
                            <h3 class="text-xl font-semibold md:col-span-4">{{ $service['title'] }}</h3>
                            <p class="leading-relaxed text-[#3E475C] md:col-span-6">{{ $service['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="produits" class="scroll-mt-24 mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#E86A00]">{{ $en ? 'Products' : 'Produits' }}</p>
                    <h2 class="mt-3 font-['Fraunces',serif] text-4xl leading-tight">{{ $en ? 'Licenses for the work' : 'Les licences du métier' }}</h2>
                </div>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold underline decoration-[#E86A00] underline-offset-4 hover:text-[#E86A00]">
                    {{ $en ? 'All products' : 'Tous les produits' }}
                </a>
            </div>

            @if($products->isEmpty())
                <div class="mt-10 border border-dashed border-[#C9C1B6] bg-white px-6 py-12 text-center">
                    <p class="text-sm text-[#5C6578]">{{ $en ? 'No products published yet.' : 'Aucun produit enregistré pour le moment.' }}</p>
                    @can('create', App\Models\Product::class)
                        <a href="{{ route('products.create') }}" class="mt-3 inline-block text-sm font-semibold text-[#E86A00]">{{ $en ? 'Add the first product' : 'Ajouter le premier produit' }}</a>
                    @endcan
                </div>
            @else
                <div class="mt-10 grid gap-6 lg:grid-cols-12">
                    @php $featured = $products->first(); @endphp
                    <article class="flex flex-col border border-[#E2DCD2] bg-white {{ $products->count() === 1 ? 'lg:col-span-12 lg:grid lg:grid-cols-2' : 'lg:col-span-7' }}">
                        <div class="flex h-64 items-center justify-center bg-[#F3EFE8] {{ $products->count() === 1 ? 'lg:h-full' : '' }}">
                            @if($featured->image)
                                <img src="{{ asset('storage/'.$featured->image) }}" alt="{{ $featured->name }}" class="h-full w-full object-contain p-8">
                            @else
                                <span class="font-['Fraunces',serif] text-5xl text-[#E86A00]">{{ strtoupper(substr($featured->name, 0, 2)) }}</span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            @if($featured->is_official)
                                <p class="text-[11px] font-semibold tracking-[0.16em] uppercase text-[#E86A00]">{{ $en ? 'Official license' : 'Licence officielle' }}</p>
                            @endif
                            <h3 class="mt-2 font-['Fraunces',serif] text-3xl">{{ $featured->name }}</h3>
                            <p class="mt-3 line-clamp-4 text-sm leading-relaxed text-[#3E475C]">{{ $featured->description }}</p>
                            <button type="button" @click="openQuote(@js($featured->name), 'products')" class="mt-6 self-start text-sm font-semibold underline decoration-[#E86A00] underline-offset-4">
                                {{ $en ? 'Request a quote' : 'Demander un devis' }}
                            </button>
                        </div>
                    </article>

                    @if($products->count() > 1)
                        <div class="grid gap-6 lg:col-span-5">
                            @foreach($products->skip(1) as $product)
                                <article class="grid grid-cols-[6.5rem_1fr] border border-[#E2DCD2] bg-white">
                                    <div class="flex items-center justify-center bg-[#F3EFE8]">
                                        @if($product->image)
                                            <img src="{{ asset('storage/'.$product->image) }}" alt="" class="h-full w-full object-contain p-2">
                                        @else
                                            <span class="font-['Fraunces',serif] text-xl text-[#E86A00]">{{ strtoupper(substr($product->name, 0, 2)) }}</span>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <h3 class="font-semibold">{{ $product->name }}</h3>
                                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#5C6578]">{{ $product->description }}</p>
                                        <button type="button" @click="openQuote(@js($product->name), 'products')" class="mt-3 text-xs font-semibold text-[#E86A00]">
                                            {{ $en ? 'Request a quote' : 'Demander un devis' }}
                                        </button>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </section>

        <section id="formations" class="scroll-mt-24 border-t border-[#E2DCD2] bg-white">
            <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div>
                        <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#E86A00]">{{ $en ? 'Training' : 'Formations' }}</p>
                        <h2 class="mt-3 font-['Fraunces',serif] text-4xl leading-tight">{{ $en ? 'Courses that stay practical' : 'Des formations qui restent pratiques' }}</h2>
                    </div>
                    <a href="{{ route('formations.index') }}" class="text-sm font-semibold underline decoration-[#E86A00] underline-offset-4 hover:text-[#E86A00]">
                        {{ $en ? 'All courses' : 'Toutes les formations' }}
                    </a>
                </div>

                @if($formations->isEmpty())
                    <div class="mt-10 border border-dashed border-[#C9C1B6] px-6 py-12 text-center">
                        <p class="text-sm text-[#5C6578]">{{ $en ? 'No courses published yet.' : 'Aucune formation enregistrée pour le moment.' }}</p>
                        @can('create', App\Models\Formation::class)
                            <a href="{{ route('formations.create') }}" class="mt-3 inline-block text-sm font-semibold text-[#E86A00]">{{ $en ? 'Add the first course' : 'Ajouter la première formation' }}</a>
                        @endcan
                    </div>
                @else
                    <div class="mt-10 divide-y divide-[#E2DCD2] border-y border-[#E2DCD2]">
                        @foreach($formations as $formation)
                            @php
                                $formationTitle = $en && filled($formation->title_en) ? $formation->title_en : $formation->title;
                                $formationDescription = $en && filled($formation->description_en) ? $formation->description_en : $formation->description;
                            @endphp
                            <article class="grid items-center gap-5 py-6 md:grid-cols-12">
                                <div class="flex items-center gap-4 md:col-span-5">
                                    <div class="h-16 w-16 shrink-0 overflow-hidden bg-[#F3EFE8]">
                                        @if($formation->image)
                                            <img src="{{ asset('storage/'.$formation->image) }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center font-['Fraunces',serif] text-lg text-[#E86A00]">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-['Fraunces',serif] text-xl leading-snug">{{ $formationTitle }}</h3>
                                        <div class="mt-1 flex flex-wrap gap-2 text-[11px] font-medium uppercase tracking-wider text-[#5C6578]">
                                            @if(filled($formation->duration))<span>{{ $formation->duration }}</span>@endif
                                            @if(filled($formation->level))<span>{{ $formation->level }}</span>@endif
                                        </div>
                                    </div>
                                </div>
                                <p class="line-clamp-3 text-sm leading-relaxed text-[#3E475C] md:col-span-5">{{ $formationDescription }}</p>
                                <div class="md:col-span-2 md:text-right">
                                    <button type="button" @click="openQuote(@js($formationTitle), 'formations')" class="text-sm font-semibold text-[#E86A00]">
                                        {{ $en ? 'Request a quote' : 'Demander un devis' }}
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section id="contact" class="bg-[#10182B] text-[#F6F3EE]">
            <div class="mx-auto grid max-w-7xl gap-8 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:items-end lg:px-8">
                <div class="lg:col-span-8">
                    <p class="text-xs font-semibold tracking-[0.22em] uppercase text-[#E86A00]">Niamey</p>
                    <h2 class="mt-3 max-w-2xl font-['Fraunces',serif] text-4xl leading-tight">{{ $en ? 'Tell us the license or the course. We answer from Niamey.' : 'Dites-nous la licence ou la formation. Nous répondons depuis Niamey.' }}</h2>
                </div>
                <div class="flex flex-col items-start gap-4 lg:col-span-4 lg:items-end">
                    <button type="button" @click="openQuote()" class="bg-[#E86A00] px-5 py-3 text-sm font-semibold text-white hover:bg-[#C45500]">
                        {{ $en ? 'Request a quote' : 'Demander un devis' }}
                    </button>
                    <a href="tel:+22796227914" class="text-sm text-[#D7D2C8] hover:text-white">+227 96 22 79 14</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-white/10 bg-[#0C1324] text-[#D7D2C8]">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-4 lg:px-8">
            <div>
                <p class="font-semibold tracking-[0.14em] text-white">SOFT SOLUTIONS</p>
                <p class="mt-1 text-xs text-[#E86A00]">Tech & Ingénierie</p>
                <p class="mt-3 text-sm leading-relaxed">{{ $en ? 'Technology and training for engineering work in Niger.' : 'Solutions technologiques et formations de pointe au Niger.' }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-white">{{ $en ? 'Pages' : 'Liens' }}</p>
                <div class="mt-3 flex flex-col gap-2 text-sm">
                    <a href="{{ route('home') }}" class="hover:text-white">{{ $en ? 'Home' : 'Accueil' }}</a>
                    <a href="{{ route('products.index') }}" class="hover:text-white">{{ $en ? 'Products' : 'Produits' }}</a>
                    <a href="{{ route('formations.index') }}" class="hover:text-white">{{ $en ? 'Training' : 'Formations' }}</a>
                    <a href="#apropos" class="hover:text-white">{{ $en ? 'About' : 'À propos' }}</a>
                </div>
            </div>
            <div>
                <p class="text-sm font-semibold text-white">{{ $en ? 'Sectors' : 'Secteurs' }}</p>
                <ul class="mt-3 flex flex-col gap-2 text-sm">
                    <li>{{ $en ? 'Construction & civil engineering' : 'BTP & génie civil' }}</li>
                    <li>{{ $en ? 'Mining & geology' : 'Mines & géologie' }}</li>
                    <li>{{ $en ? 'Surveying' : 'Topographie' }}</li>
                    <li>{{ $en ? 'Accounting & management' : 'Comptabilité & gestion' }}</li>
                </ul>
            </div>
            <div>
                <p class="text-sm font-semibold text-white">{{ $en ? 'Contact' : 'Contact' }}</p>
                <p class="mt-3 text-sm">HAMIDOU DOULA Kader</p>
                <p class="text-sm">{{ $en ? 'CEO & Founder' : 'CEO & Fondateur' }}</p>
                <a href="tel:+22796227914" class="mt-2 block text-sm hover:text-white">+227 96 22 79 14</a>
                <a href="mailto:kader.hamidou@softsolutions.ne" class="block text-sm hover:text-white">kader.hamidou@softsolutions.ne</a>
                <p class="mt-2 text-sm">Niamey, Niger</p>
            </div>
        </div>
        <p class="border-t border-white/10 py-5 text-center text-xs text-[#8A8175]">© {{ date('Y') }} Soft Solutions Niger.</p>
    </footer>

    <div x-show="quoteModal" x-cloak class="fixed inset-0 z-50 flex items-end justify-center p-0 sm:items-center sm:p-4">
        <div class="absolute inset-0 bg-[#10182B]/70" @click="quoteModal = false"></div>
        <div class="relative max-h-[92vh] w-full overflow-y-auto bg-[#F6F3EE] p-6 shadow-2xl sm:max-w-lg" role="dialog" aria-modal="true" aria-labelledby="quote-title">
            <div class="flex items-start justify-between gap-4 border-b border-[#E2DCD2] pb-4">
                <div>
                    <p class="text-[11px] font-semibold tracking-[0.18em] uppercase text-[#E86A00]">{{ $en ? 'Quote' : 'Devis' }}</p>
                    <h3 id="quote-title" class="mt-1 font-['Fraunces',serif] text-2xl">{{ $en ? 'Request a quote' : 'Demander un devis' }}</h3>
                </div>
                <button type="button" @click="quoteModal = false" class="text-2xl leading-none text-[#5C6578] hover:text-[#10182B]" aria-label="{{ $en ? 'Close' : 'Fermer' }}">&times;</button>
            </div>

            @if($errors->any())
                <ul class="mt-4 space-y-1 text-sm text-[#9A3412]">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form action="{{ route('quotes.store') }}" method="POST" class="mt-5 flex flex-col gap-3">
                @csrf
                <input type="hidden" name="quote_type" :value="quoteType">
                <div>
                    <label for="selected_items" class="mb-1 block text-xs font-semibold">{{ $en ? 'Product or training' : 'Produit ou formation' }}</label>
                    <input id="selected_items" type="text" name="selected_items" x-model="quoteSubject" required
                        placeholder="{{ $en ? 'AutoCAD, Revit, Civil 3D…' : 'AutoCAD, Revit, Civil 3D…' }}"
                        class="w-full border border-[#E2DCD2] bg-white px-3 py-2 text-sm focus:border-[#E86A00] focus:ring-[#E86A00]">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="full_name" class="mb-1 block text-xs font-semibold">{{ $en ? 'Full name' : 'Nom complet' }}</label>
                        <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" required class="w-full border border-[#E2DCD2] bg-white px-3 py-2 text-sm focus:border-[#E86A00] focus:ring-[#E86A00]">
                    </div>
                    <div>
                        <label for="company" class="mb-1 block text-xs font-semibold">{{ $en ? 'Company' : 'Entreprise' }}</label>
                        <input id="company" type="text" name="company" value="{{ old('company') }}" class="w-full border border-[#E2DCD2] bg-white px-3 py-2 text-sm focus:border-[#E86A00] focus:ring-[#E86A00]">
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="email" class="mb-1 block text-xs font-semibold">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full border border-[#E2DCD2] bg-white px-3 py-2 text-sm focus:border-[#E86A00] focus:ring-[#E86A00]">
                    </div>
                    <div>
                        <label for="phone" class="mb-1 block text-xs font-semibold">{{ $en ? 'Phone / WhatsApp' : 'Téléphone' }}</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="+227" class="w-full border border-[#E2DCD2] bg-white px-3 py-2 text-sm focus:border-[#E86A00] focus:ring-[#E86A00]">
                    </div>
                </div>
                <div>
                    <label for="message" class="mb-1 block text-xs font-semibold">{{ $en ? 'Notes' : 'Précisions' }}</label>
                    <textarea id="message" name="message" rows="3" class="w-full border border-[#E2DCD2] bg-white px-3 py-2 text-sm focus:border-[#E86A00] focus:ring-[#E86A00]">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="bg-[#10182B] py-3 text-sm font-semibold text-white hover:bg-[#1C2A4A]">
                    {{ $en ? 'Send the request' : 'Envoyer la demande' }}
                </button>
            </form>
        </div>
    </div>
</body>
</html>
