<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    description: '',
});

const submit = () => {
    form.post(route('admin.categories.store'));
};
</script>

<template>
    <Head title="Tambah Kategori" />
    <AuthenticatedLayout>
        <template #header>Tambah Kategori Baru</template>

        <div class="max-w-2xl">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6">
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Kategori</label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full border-slate-300 rounded-lg shadow-sm"
                            required
                        />
                        <div v-if="form.errors.name" class="text-rose-500 text-sm mt-1">
                            {{ form.errors.name }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea
                            v-model="form.description"
                            rows="4"
                            class="mt-1 block w-full border-slate-300 rounded-lg shadow-sm"
                        ></textarea>
                        <div v-if="form.errors.description" class="text-rose-500 text-sm mt-1">
                            {{ form.errors.description }}
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded-lg disabled:opacity-50"
                        >
                            Simpan Kategori
                        </button>
                        <Link :href="route('admin.categories.index')" class="text-gray-600 hover:underline">
                            Batal
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>