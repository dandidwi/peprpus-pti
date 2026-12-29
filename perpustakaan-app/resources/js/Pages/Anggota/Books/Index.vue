<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    books: Object,
    categories: Array,
    filters: Object,
});

const search = ref(props.filters.search || '');
const categoryId = ref(props.filters.category_id || '');

watch([search, categoryId], ([newSearch, newCategory]) => {
    router.get(
        route('anggota.books.index'),
        { search: newSearch, category_id: newCategory },
        { preserveState: true, replace: true }
    );
});

const borrowBook = (bookId) => {
    if (confirm('Yakin ingin meminjam buku ini?')) {
        router.post(route('anggota.books.borrow', bookId), {}, {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Katalog Buku" />

    <AuthenticatedLayout>
        <template #header>
            Katalog Buku
        </template>

        <div class="space-y-6">
            <!-- Notifikasi Flash -->
            <div v-if="$page.props.flash?.success" class="p-4 bg-emerald-100 text-emerald-700 rounded-lg">
                {{ $page.props.flash.success }}
            </div>
            <div v-if="$page.props.flash?.error" class="p-4 bg-rose-100 text-rose-700 rounded-lg">
                {{ $page.props.flash.error }}
            </div>

            <!-- Filter & Search -->
            <div class="bg-white p-4 rounded-xl shadow-sm flex flex-col sm:flex-row gap-4">
                <input
                    v-model="search"
                    type="text"
                    placeholder="Cari judul atau penulis..."
                    class="border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm w-full sm:w-2/3"
                />
                <select
                    v-model="categoryId"
                    class="border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm w-full sm:w-1/3"
                >
                    <option value="">Semua Kategori</option>
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                        {{ cat.name }}
                    </option>
                </select>
            </div>

            <!-- Grid Buku -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="book in books.data"
                    :key="book.id"
                    class="bg-white rounded-xl shadow-sm p-5 flex flex-col justify-between"
                >
                    <div>
                        <span class="text-xs font-semibold px-2 py-1 bg-indigo-100 text-indigo-700 rounded">
                            {{ book.category?.name || 'Umum' }}
                        </span>
                        <h3 class="mt-2 text-lg font-bold text-slate-900">{{ book.title }}</h3>
                        <p class="text-sm text-slate-600">{{ book.author }}</p>
                        <p class="mt-2 text-sm">
                            Stok Tersedia:
                            <span :class="book.stock_available > 0 ? 'text-emerald-600 font-semibold' : 'text-rose-600 font-semibold'">
                                {{ book.stock_available }} / {{ book.stock_total }}
                            </span>
                        </p>
                    </div>

                    <div class="mt-4">
                        <button
                            @click="borrowBook(book.id)"
                            :disabled="book.stock_available < 1"
                            class="w-full py-2 px-4 rounded-lg text-sm font-medium text-white transition"
                            :class="book.stock_available > 0
                                ? 'bg-indigo-600 hover:bg-indigo-700'
                                : 'bg-slate-400 cursor-not-allowed'"
                        >
                            {{ book.stock_available > 0 ? 'Pinjam Buku' : 'Stok Habis' }}
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="books.data.length === 0" class="text-center text-slate-500 py-8">
                Buku tidak ditemukan.
            </div>
        </div>
    </AuthenticatedLayout>
</template>