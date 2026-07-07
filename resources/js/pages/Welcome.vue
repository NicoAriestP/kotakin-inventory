<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login } from '@/routes';

const productCategories = [
    'Rumah Tangga',
    'Rak & Penyimpanan',
    'Dapur',
    'Kamar Mandi & Laundry',
    'Peralatan Kebersihan',
    'Outdoor Living',
];

const featuredProducts = [
    {
        title: 'Dongkrak 5 in 1',
        description: 'Praktis, anti slip, dan berguna untuk kebutuhan harian di rumah.',
    },
    {
        title: 'Rak Dapur Susun',
        description: 'Membantu meja dapur tetap rapi dengan tampilan yang bersih.',
    },
    {
        title: 'Rak Baju Susun',
        description: 'Solusi penyimpanan yang ringkas untuk kamar tidur atau laundry.',
    },
    {
        title: 'Trolley Barang',
        description: 'Mudah dipindahkan, cocok untuk penyimpanan serbaguna di rumah.',
    },
];

const highlights = [
    'Produk rumah tangga yang fungsional',
    'Kategori yang mudah dijelajahi',
    'Nuansa desain sederhana dan hangat',
];
</script>

<template>
    <Head title="Kotakin | Simplify Your Life">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div class="relative min-h-screen overflow-hidden bg-[#fbf7f1] text-[#1f1a17]">
        <div class="absolute inset-x-0 top-0 h-[28rem] bg-[radial-gradient(circle_at_top_left,_rgba(245,104,50,0.18),_transparent_44%),radial-gradient(circle_at_top_right,_rgba(255,193,120,0.16),_transparent_36%)]"></div>
        <div class="absolute left-[-6rem] top-24 h-56 w-56 rounded-full bg-[#f7c6ab]/40 blur-3xl"></div>
        <div class="absolute right-[-4rem] top-40 h-72 w-72 rounded-full bg-[#f7a36f]/20 blur-3xl"></div>

        <div class="relative mx-auto flex min-h-screen w-full max-w-7xl flex-col px-6 py-6 lg:px-8">
            <header class="flex items-center justify-between gap-4 pb-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#f45a25] text-white shadow-lg shadow-[#f45a25]/20">
                        <span class="text-sm font-bold tracking-[0.22em]">K</span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.28em] text-[#f45a25]">Kotakin</p>
                        <p class="text-sm text-[#6f625c]">Perabot rumah tangga yang praktis dan rapi</p>
                    </div>
                </div>

                <nav class="flex items-center gap-3 text-sm font-medium">
                    <a
                        href="https://www.kotakin.co.id/products"
                        target="_blank"
                        class="hidden rounded-full border border-[#e7d7cc] bg-white px-4 py-2 text-[#4e433e] transition hover:border-[#f45a25] hover:text-[#f45a25] md:inline-flex"
                    >
                        Produk
                    </a>
                    <a
                        href="https://www.kotakin.co.id/contact"
                        target="_blank"
                        class="hidden rounded-full border border-[#e7d7cc] bg-white px-4 py-2 text-[#4e433e] transition hover:border-[#f45a25] hover:text-[#f45a25] md:inline-flex"
                    >
                        Kontak
                    </a>
                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                        class="rounded-full bg-[#1f1a17] px-5 py-2.5 text-white transition hover:bg-[#f45a25]"
                    >
                        Dashboard
                    </Link>
                    <Link
                        v-else
                        :href="login()"
                        class="rounded-full bg-[#1f1a17] px-5 py-2.5 text-white transition hover:bg-[#f45a25]"
                    >
                        Masuk
                    </Link>
                </nav>
            </header>

            <main class="grid flex-1 items-center gap-10 pb-10 lg:grid-cols-[1.1fr_0.9fr] lg:gap-14">
                <section class="max-w-2xl">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#ebd7ca] bg-white px-4 py-2 text-sm text-[#6f625c] shadow-sm">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#f45a25]"></span>
                        Simplify Your Life.
                    </div>

                    <h1 class="text-4xl font-semibold tracking-tight text-[#211713] sm:text-5xl lg:text-6xl">
                        KOTAKIN: Solusi Perabot Rumah Tangga yang Praktis dan Rapi.
                    </h1>

                    <p class="mt-5 max-w-xl text-base leading-7 text-[#6e615a] sm:text-lg">
                        Koleksi perabot rumah tangga yang membantu ruang terasa lebih rapi,
                        lebih nyaman, dan tetap enak dilihat tanpa kesan berlebihan.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a
                            href="https://www.kotakin.co.id/products"
                            target="_blank"
                            class="inline-flex items-center justify-center rounded-full bg-[#f45a25] px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-[#f45a25]/20 transition hover:bg-[#dc4e1e]"
                        >
                            Lihat Produk
                        </a>
                        <a
                            href="https://www.kotakin.co.id/contact"
                            target="_blank"
                            class="inline-flex items-center justify-center rounded-full border border-[#e6d6cb] bg-white px-6 py-3 text-sm font-semibold text-[#2b211d] transition hover:border-[#f45a25] hover:text-[#f45a25]"
                        >
                            Hubungi Kami
                        </a>
                    </div>

                    <div class="mt-8 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl border border-[#ead8cc] bg-white/90 p-4 shadow-sm backdrop-blur">
                            <p class="text-2xl font-semibold text-[#1f1a17]">+20</p>
                            <p class="mt-1 text-sm text-[#6f625c]">kategori produk untuk rumah</p>
                        </div>
                        <div class="rounded-2xl border border-[#ead8cc] bg-white/90 p-4 shadow-sm backdrop-blur">
                            <p class="text-2xl font-semibold text-[#1f1a17]">Rapi</p>
                            <p class="mt-1 text-sm text-[#6f625c]">fokus pada fungsi dan penyimpanan</p>
                        </div>
                        <div class="rounded-2xl border border-[#ead8cc] bg-white/90 p-4 shadow-sm backdrop-blur">
                            <p class="text-2xl font-semibold text-[#1f1a17]">Simple</p>
                            <p class="mt-1 text-sm text-[#6f625c]">tampilan hangat dan mudah dipahami</p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-2">
                        <span
                            v-for="highlight in highlights"
                            :key="highlight"
                            class="rounded-full border border-[#ead8cc] bg-white px-4 py-2 text-sm text-[#594b45]"
                        >
                            {{ highlight }}
                        </span>
                    </div>
                </section>

                <section class="relative">
                    <div class="absolute -inset-4 rounded-[2rem] bg-[#f45a25]/8 blur-2xl"></div>
                    <div class="relative overflow-hidden rounded-[2rem] border border-[#ead8cc] bg-[#fffaf5] shadow-[0_24px_80px_rgba(85,48,28,0.12)]">
                        <div class="grid gap-4 border-b border-[#efdfd3] p-6 sm:grid-cols-2">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-[#f45a25]">Kategori Produk</p>
                                <h2 class="mt-2 text-2xl font-semibold text-[#221813]">Pilihan yang mudah dijelajahi</h2>
                                <p class="mt-3 text-sm leading-6 text-[#6e615a]">
                                    Kotakin menampilkan kategori yang familiar sehingga pelanggan cepat menemukan kebutuhan rumah tangga.
                                </p>
                            </div>
                            <div class="rounded-2xl bg-[#1f1a17] p-5 text-white">
                                <p class="text-sm text-white/70">Fokus utama</p>
                                <p class="mt-2 text-lg font-semibold">Perabot rumah yang praktis, ringkas, dan terasa bersih secara visual.</p>
                                <div class="mt-4 h-2 rounded-full bg-white/10">
                                    <div class="h-2 w-3/4 rounded-full bg-[#f45a25]"></div>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div
                                    v-for="category in productCategories"
                                    :key="category"
                                    class="rounded-2xl border border-[#edded2] bg-white px-4 py-4 text-sm font-medium text-[#3d302a] shadow-sm"
                                >
                                    {{ category }}
                                </div>
                            </div>

                            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                                <article
                                    v-for="product in featuredProducts"
                                    :key="product.title"
                                    class="rounded-2xl bg-[#f7efe8] p-4"
                                >
                                    <p class="text-sm font-semibold text-[#f45a25]">Produk unggulan</p>
                                    <h3 class="mt-2 text-lg font-semibold text-[#221813]">{{ product.title }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-[#6e615a]">{{ product.description }}</p>
                                </article>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <footer class="border-t border-[#ead8cc] py-6 text-sm text-[#6f625c]">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <p>© Kotakin. Simplify Your Life.</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="https://www.kotakin.co.id/" target="_blank" class="transition hover:text-[#f45a25]">Website</a>
                        <a href="https://www.kotakin.co.id/posts" target="_blank" class="transition hover:text-[#f45a25]">Artikel</a>
                        <a href="https://www.kotakin.co.id/contact" target="_blank" class="transition hover:text-[#f45a25]">Kontak</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</template>
