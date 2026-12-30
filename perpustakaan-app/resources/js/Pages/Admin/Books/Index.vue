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
        <template #header>Data Buku</template>

        <div class="mb-4 flex items-center justify-between">
            <div class="text-sm text-slate-500">Kelola semua koleksi buku perpustakaan.</div>
            <Link :href="route('admin.books.create')" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                + Tambah Buku
            </Link>
        </div>

        <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Penulis</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-center">Stok</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="book in books.data" :key="book.id" class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ book.title }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ book.author }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ book.category?.name }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold" 
                                  :class="book.stock_available > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'">
                                {{ book.stock_available }} / {{ book.stock_total }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <Link :href="route('admin.books.edit', book.id)" class="rounded bg-amber-500 px-3 py-1 text-xs font-medium text-white hover:bg-amber-600">Edit</Link>
                            <button @click="deleteBook(book.id)" class="ml-2 rounded bg-rose-500 px-3 py-1 text-xs font-medium text-white hover:bg-rose-600">Hapus</button>
                        </td>
                    </tr>
                    <tr v-if="books.data.length === 0">
                        <td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada data buku.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="mt-4 flex gap-2">
            <template v-for="link in books.links" :key="link.label">
                <Link v-if="link.url" :href="link.url" 
                      class="px-3 py-1 bg-white border border-slate-200 rounded hover:bg-slate-50"
                      :class="{ 'bg-indigo-500 text-white border-indigo-500 hover:bg-indigo-600': link.active }"
                      v-html="link.label">
                </Link>
                <span v-else class="px-3 py-1 text-slate-400" v-html="link.label"></span>
            </template>
        </div>
    </AuthenticatedLayout>
</template>