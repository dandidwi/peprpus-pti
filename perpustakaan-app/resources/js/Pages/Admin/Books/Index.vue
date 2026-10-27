<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    books: Object,
});

const deleteBook = (id) => {
    if (confirm('Yakin ingin menghapus buku ini?')) {
        router.delete(route('admin.books.destroy', id));
    }
};
</script>

<template>
    <Head title="Manajemen Buku" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Buku</h2>
                <Link :href="route('admin.books.create')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    + Tambah Buku
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    
                    <!-- Notifikasi Sukses -->
                    <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ $page.props.flash.success }}
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 border-b">
                                    <th class="p-3">No</th>
                                    <th class="p-3">Judul</th>
                                    <th class="p-3">Penulis</th>
                                    <th class="p-3">Kategori</th>
                                    <th class="p-3">Stok (Tersedia/Total)</th>
                                    <th class="p-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(book, index) in books.data" :key="book.id" class="border-b hover:bg-gray-50">
                                    <td class="p-3">{{ index + 1 + (books.current_page - 1) * books.per_page }}</td>
                                    <td class="p-3 font-semibold">{{ book.title }}</td>
                                    <td class="p-3">{{ book.author }}</td>
                                    <td class="p-3">{{ book.category?.name }}</td>
                                    <td class="p-3">{{ book.stock_available }} / {{ book.stock_total }}</td>
                                    <td class="p-3 flex gap-2">
                                        <Link :href="route('admin.books.edit', book.id)" class="text-blue-600 hover:underline">Edit</Link>
                                        <button @click="deleteBook(book.id)" class="text-red-600 hover:underline">Hapus</button>
                                    </td>
                                </tr>
                                <tr v-if="books.data.length === 0">
                                    <td colspan="6" class="text-center p-4 text-gray-500">Belum ada data buku.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4 flex gap-2">
                        <template v-for="link in books.links" :key="link.label">
                            <Link v-if="link.url" :href="link.url" 
                                  class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300"
                                  :class="{ 'bg-blue-500 text-white hover:bg-blue-600': link.active }"
                                  v-html="link.label">
                            </Link>
                            <span v-else class="px-3 py-1 text-gray-400" v-html="link.label"></span>
                        </template>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>