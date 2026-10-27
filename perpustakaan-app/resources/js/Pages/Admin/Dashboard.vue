<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard Admin" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <p class="text-lg">Selamat datang, <strong>{{ $page.props.auth.user.name }}</strong>!</p>
                    <p class="text-gray-600">Role: {{ $page.props.auth.user.role }}</p>
                </div>

                <!-- Menu Navigasi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <Link :href="route('admin.books.index')" class="block p-6 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition">
                        <h3 class="text-lg font-bold text-blue-800">Manajemen Buku</h3>
                        <p class="text-blue-600 mt-2">Kelola data buku, stok, dan kategori.</p>
                    </Link>
                    <!-- Nanti bisa ditambah card untuk Peminjaman, Anggota, dll -->
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>