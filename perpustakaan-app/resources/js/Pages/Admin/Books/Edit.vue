<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    book: Object,
    categories: Array,
});

const form = useForm({
    category_id: props.book.category_id,
    title: props.book.title,
    author: props.book.author,
    publisher: props.book.publisher || '',
    isbn: props.book.isbn || '',
    year: props.book.year || '',
    stock_total: props.book.stock_total,
    description: props.book.description || '',
});

const submit = () => {
    form.put(route('admin.books.update', props.book.id));
};
</script>

<template>
    <Head title="Edit Buku" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Buku: {{ book.title }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori</label>
                            <select v-model="form.category_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <div v-if="form.errors.category_id" class="text-red-500 text-sm mt-1">{{ form.errors.category_id }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Judul Buku</label>
                            <input v-model="form.title" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required />
                            <div v-if="form.errors.title" class="text-red-500 text-sm mt-1">{{ form.errors.title }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Penulis</label>
                            <input v-model="form.author" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required />
                            <div v-if="form.errors.author" class="text-red-500 text-sm mt-1">{{ form.errors.author }}</div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Penerbit</label>
                                <input v-model="form.publisher" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tahun Terbit</label>
                                <input v-model="form.year" type="number" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">ISBN</label>
                                <input v-model="form.isbn" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                                <div v-if="form.errors.isbn" class="text-red-500 text-sm mt-1">{{ form.errors.isbn }}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Total Stok</label>
                                <input v-model="form.stock_total" type="number" min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required />
                                <p class="text-xs text-gray-500 mt-1">Stok tersedia: {{ book.stock_available }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deskripsi / Sinopsis</label>
                            <textarea v-model="form.description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        </div>

                        <div class="flex items-center gap-4 pt-4">
                            <button type="submit" :disabled="form.processing" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded disabled:opacity-50">
                                Update Buku
                            </button>
                            <Link :href="route('admin.books.index')" class="text-gray-600 hover:underline">Batal</Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>