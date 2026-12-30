<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth.user);
const isAdmin = computed(() => ['admin', 'pustakawan'].includes(user.value?.role));
</script>

<template>
    <div class="flex min-h-screen bg-slate-100 text-slate-800 antialiased">
        <!-- SIDEBAR -->
        <aside class="w-64 shrink-0 bg-indigo-900 text-indigo-100 hidden md:flex flex-col">
            <div class="border-b border-indigo-800 px-6 py-5">
                <Link href="/" class="flex items-center gap-2 text-lg font-bold text-white">
                    📚 Perpustakaan
                </Link>
                <p class="text-xs text-indigo-300">Sistem Informasi</p>
            </div>

            <nav class="flex-1 space-y-1 p-3">
                <!-- Menu Admin & Pustakawan -->
                <template v-if="isAdmin">
                    <Link
                        :href="route('admin.dashboard')"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="route().current('admin.dashboard') ? 'bg-indigo-700 text-white' : 'text-indigo-100 hover:bg-indigo-800'"
                    >
                        <span class="text-lg">🏠</span> Dashboard
                    </Link>
                    <Link
                        :href="route('admin.books.index')"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="route().current('admin.books.*') ? 'bg-indigo-700 text-white' : 'text-indigo-100 hover:bg-indigo-800'"
                    >
                        <span class="text-lg">📖</span> Data Buku
                    </Link>
                    <Link
                        :href="route('admin.categories.index')"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="route().current('admin.categories.*') ? 'bg-indigo-700 text-white' : 'text-indigo-100 hover:bg-indigo-800'"
                    >
                        <span class="text-lg">🏷️</span> Kategori Buku
                    </Link>
                    <Link
                        :href="route('admin.loans.index')"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="route().current('admin.loans.*') ? 'bg-indigo-700 text-white' : 'text-indigo-100 hover:bg-indigo-800'"
                    >
                        <span class="text-lg">🔄</span> Peminjaman
                    </Link>
                </template>

                <!-- Menu Anggota -->
                <template v-else>
                    <Link
                        :href="route('anggota.dashboard')"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="route().current('anggota.dashboard') ? 'bg-indigo-700 text-white' : 'text-indigo-100 hover:bg-indigo-800'"
                    >
                        <span class="text-lg">🏠</span> Dashboard
                    </Link>
                    <Link
                        :href="route('anggota.books.index')"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="route().current('anggota.books.*') ? 'bg-indigo-700 text-white' : 'text-indigo-100 hover:bg-indigo-800'"
                    >
                        <span class="text-lg">📚</span> Katalog Buku
                    </Link>
                    <Link
                        :href="route('anggota.loans.index')"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition"
                        :class="route().current('anggota.loans.*') ? 'bg-indigo-700 text-white' : 'text-indigo-100 hover:bg-indigo-800'"
                    >
                        <span class="text-lg">🔄</span> Riwayat Pinjam
                    </Link>
                </template>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex flex-1 flex-col">
            <!-- TOPBAR -->
            <header class="flex items-center justify-between bg-white px-6 py-4 shadow-sm">
                <h1 class="text-xl font-semibold">
                    <slot name="header" />
                </h1>
                <div class="flex items-center gap-4 text-sm">
                    <span class="text-slate-600">👤 {{ user.name }} ({{ user.role }})</span>
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="rounded-lg bg-rose-500 px-3 py-1.5 font-medium text-white hover:bg-rose-600"
                    >
                        Keluar
                    </Link>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <main class="flex-1 p-6">
                <slot />
            </main>
        </div>
    </div>
</template>