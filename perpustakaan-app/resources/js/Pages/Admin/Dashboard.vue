<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    // Nanti kita passing data statistik dari Controller
    stats: Object,
});
</script>

<template>
    <Head title="Dashboard Admin" />
    <AuthenticatedLayout>
        <template #header>Dashboard Admin</template>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 mb-6">
            <!-- Card 1 -->
            <div class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm">
                <div class="bg-indigo-500 flex h-12 w-12 items-center justify-center rounded-xl text-2xl text-white">📖</div>
                <div>
                    <p class="text-sm text-slate-500">Judul Buku</p>
                    <p class="text-2xl font-bold">{{ stats?.total_buku || 0 }}</p>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm">
                <div class="bg-emerald-500 flex h-12 w-12 items-center justify-center rounded-xl text-2xl text-white">👥</div>
                <div>
                    <p class="text-sm text-slate-500">Anggota</p>
                    <p class="text-2xl font-bold">{{ stats?.total_anggota || 0 }}</p>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm">
                <div class="bg-amber-500 flex h-12 w-12 items-center justify-center rounded-xl text-2xl text-white">🔄</div>
                <div>
                    <p class="text-sm text-slate-500">Sedang Dipinjam</p>
                    <p class="text-2xl font-bold">{{ stats?.total_pinjam || 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm">
            <h3 class="text-lg font-bold mb-4">Akses Cepat</h3>
            <Link :href="route('admin.books.index')" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg">
                Buka Manajemen Buku
            </Link>
        </div>
    </AuthenticatedLayout>
</template>