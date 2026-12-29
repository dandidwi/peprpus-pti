<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    categories: Object,
});

const deleteCategory = (id, name) => {
    if (confirm(`Yakin ingin menghapus kategori "${name}"?`)) {
        router.delete(route('admin.categories.destroy', id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Manajemen Kategori" />
    <AuthenticatedLayout>
        <template #header>Data Kategori</template>

        <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-emerald-100 text-emerald-700 rounded-lg">
            {{ $page.props.flash.success }}
        </div>
        <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-rose-100 text-rose-700 rounded-lg">
            {{ $page.props.flash.error }}
        </div>

        <div class="mb-4 flex items-center justify-between">
            <div class="text-sm text-slate-500">Kelola kategori buku perpustakaan.</div>
            <Link
                :href="route('admin.categories.create')"
                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
            >
                + Tambah Kategori
            </Link>
        </div>

        <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Nama Kategori</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3">Deskripsi</th>
                        <th class="px-4 py-3 text-center">Jumlah Buku</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="category in categories.data" :key="category.id" class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ category.name }}</td>
                        <td class="px-4 py-3 text-slate-500 font-mono text-xs">{{ category.slug }}</td>
                        <td class="px-4 py-3 text-slate-600 max-w-xs truncate">
                            {{ category.description || '-' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold bg-indigo-100 text-indigo-700">
                                {{ category.books_count }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <Link
                                :href="route('admin.categories.edit', category.id)"
                                class="rounded bg-amber-500 px-3 py-1 text-xs font-medium text-white hover:bg-amber-600"
                            >
                                Edit
                            </Link>
                            <button
                                @click="deleteCategory(category.id, category.name)"
                                class="ml-2 rounded bg-rose-500 px-3 py-1 text-xs font-medium text-white hover:bg-rose-600"
                            >
                                Hapus
                            </button>
                        </td>
                    </tr>
                    <tr v-if="categories.data.length === 0">
                        <td colspan="5" class="px-4 py-6 text-center text-slate-400">
                            Belum ada data kategori.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex gap-2">
            <template v-for="link in categories.links" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    class="px-3 py-1 bg-white border border-slate-200 rounded hover:bg-slate-50"
                    :class="{ 'bg-indigo-500 text-white border-indigo-500 hover:bg-indigo-600': link.active }"
                    v-html="link.label"
                />
                <span v-else class="px-3 py-1 text-slate-400" v-html="link.label"></span>
            </template>
        </div>
    </AuthenticatedLayout>
</template>