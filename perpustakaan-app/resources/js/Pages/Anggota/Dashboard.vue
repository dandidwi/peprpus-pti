<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    stats: {
        type: Object,
        default: () => ({}),
    },
    activeLoans: {
        type: Array,
        default: () => [],
    },
});

const user = computed(() => usePage().props.auth.user);

// Parse tanggal dari Laravel (YYYY-MM-DD...) jadi Date lokal biar gak geser timezone
const parseDate = (dateStr) => {
    if (!dateStr) return null;
    const [y, m, d] = String(dateStr).substring(0, 10).split('-').map(Number);
    return new Date(y, m - 1, d);
};

const daysUntil = (dateStr) => {
    const due = parseDate(dateStr);
    if (!due) return null;
    const now = new Date();
    now.setHours(0, 0, 0, 0);
    due.setHours(0, 0, 0, 0);
    return Math.round((due - now) / (1000 * 60 * 60 * 24));
};

const formatDate = (dateStr) => {
    const d = parseDate(dateStr);
    if (!d) return '-';
    return d.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};
</script>

<template>
    <Head title="Dashboard Anggota" />
    <AuthenticatedLayout>
        <template #header>Dashboard Anggota</template>

        <!-- Sapaan -->
        <div class="mb-6 rounded-2xl bg-gradient-to-r from-indigo-600 to-indigo-800 p-6 text-white shadow-sm">
            <p class="text-sm text-indigo-200">Selamat datang kembali,</p>
            <h2 class="text-2xl font-bold">{{ user.name }}</h2>
            <p class="mt-1 text-sm text-indigo-200">
                Kode Anggota: {{ user.member_code || '-' }}
            </p>
        </div>

        <!-- Statistik -->
        <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-500 text-2xl text-white">
                    📚
                </div>
                <div>
                    <p class="text-sm text-slate-500">Sedang Dipinjam</p>
                    <p class="text-2xl font-bold">{{ stats.sedang_dipinjam ?? 0 }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-500 text-2xl text-white">
                    ⚠️
                </div>
                <div>
                    <p class="text-sm text-slate-500">Terlambat</p>
                    <p class="text-2xl font-bold">{{ stats.terlambat ?? 0 }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500 text-2xl text-white">
                    ✅
                </div>
                <div>
                    <p class="text-sm text-slate-500">Total Riwayat</p>
                    <p class="text-2xl font-bold">{{ stats.total_riwayat ?? 0 }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500 text-2xl text-white">
                    💰
                </div>
                <div>
                    <p class="text-sm text-slate-500">Total Denda</p>
                    <p class="text-2xl font-bold">
                        Rp {{ (stats.total_denda ?? 0).toLocaleString('id-ID') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Peminjaman Aktif -->
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-bold">Peminjaman Aktif</h3>
                <Link
                    :href="route('anggota.books.index')"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    + Pinjam Buku
                </Link>
            </div>

            <div v-if="activeLoans.length === 0" class="py-8 text-center text-slate-400">
                Kamu tidak sedang meminjam buku apa pun.
            </div>

            <div v-else class="space-y-3">
                <div
                    v-for="loan in activeLoans"
                    :key="loan.id"
                    class="flex flex-col gap-3 rounded-xl border border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div>
                        <p class="font-semibold text-slate-800">{{ loan.book?.title }}</p>
                        <p class="text-sm text-slate-500">
                            {{ loan.book?.author }} · {{ loan.book?.category?.name || 'Umum' }}
                        </p>
                    </div>

                    <div class="text-sm sm:text-right">
                        <p class="text-slate-500">
                            Batas kembali: {{ formatDate(loan.due_date) }}
                        </p>
                        <p v-if="daysUntil(loan.due_date) < 0" class="font-semibold text-rose-600">
                            Terlambat {{ Math.abs(daysUntil(loan.due_date)) }} hari
                        </p>
                        <p v-else-if="daysUntil(loan.due_date) === 0" class="font-semibold text-amber-600">
                            Jatuh tempo hari ini
                        </p>
                        <p v-else class="font-semibold text-emerald-600">
                            Sisa {{ daysUntil(loan.due_date) }} hari
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>