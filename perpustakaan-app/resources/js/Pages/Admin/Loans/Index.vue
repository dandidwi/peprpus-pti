<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    loans: Object,
    members: Array,
    books: Array,
});

// Form Peminjaman
const form = useForm({
    user_id: '',
    book_id: '',
});

const submitLoan = () => {
    form.post(route('admin.loans.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

// Proses Pengembalian
const returnBook = (id) => {
    if (confirm('Proses pengembalian buku ini?')) {
        router.patch(route('admin.loans.return', id), {}, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Peminjaman & Pengembalian" />
    <AuthenticatedLayout>
        <template #header>Peminjaman Buku</template>

        <!-- Notifikasi -->
        <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-emerald-100 text-emerald-700 rounded-lg">
            {{ $page.props.flash.success }}
        </div>
        <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-rose-100 text-rose-700 rounded-lg">
            {{ $page.props.flash.error }}
        </div>

        <!-- Form Pinjam Buku -->
        <div class="mb-6 rounded-2xl bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold mb-4">Form Pinjam Buku</h3>
            <form @submit.prevent="submitLoan" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[250px]">
                    <label class="block text-sm font-medium mb-1">Pilih Anggota</label>
                    <select v-model="form.user_id" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                        <option value="" disabled>-- Pilih Anggota --</option>
                        <option v-for="member in members" :key="member.id" :value="member.id">
                            {{ member.name }} ({{ member.member_code }})
                        </option>
                    </select>
                    <div v-if="form.errors.user_id" class="text-rose-500 text-xs mt-1">{{ form.errors.user_id }}</div>
                </div>
                
                <div class="flex-1 min-w-[250px]">
                    <label class="block text-sm font-medium mb-1">Pilih Buku (Stok Tersedia)</label>
                    <select v-model="form.book_id" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                        <option value="" disabled>-- Pilih Buku --</option>
                        <option v-for="book in books" :key="book.id" :value="book.id">
                            {{ book.title }} (Sisa: {{ book.stock_available }})
                        </option>
                    </select>
                    <div v-if="form.errors.book_id" class="text-rose-500 text-xs mt-1">{{ form.errors.book_id }}</div>
                </div>

                <button type="submit" :disabled="form.processing" class="rounded-lg bg-indigo-600 px-6 py-2 font-medium text-white hover:bg-indigo-700 disabled:opacity-50">
                    Pinjamkan Buku
                </button>
            </form>
        </div>

        <!-- Tabel Riwayat Peminjaman -->
        <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Peminjam</th>
                        <th class="px-4 py-3">Buku</th>
                        <th class="px-4 py-3">Tgl Pinjam</th>
                        <th class="px-4 py-3">Jatuh Tempo</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="loan in loans.data" :key="loan.id" class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ loan.user.name }}</p>
                            <p class="text-xs text-slate-500">{{ loan.user.member_code }}</p>
                        </td>
                        <td class="px-4 py-3">{{ loan.book.title }}</td>
                        <td class="px-4 py-3">{{ loan.loan_date }}</td>
                        <td class="px-4 py-3">{{ loan.due_date }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium" 
                                  :class="loan.status === 'borrowed' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700'">
                                {{ loan.status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button v-if="loan.status === 'borrowed'" @click="returnBook(loan.id)" 
                                    class="rounded bg-emerald-600 px-3 py-1 text-xs font-medium text-white hover:bg-emerald-700">
                                Kembalikan
                            </button>
                        </td>
                    </tr>
                    <tr v-if="loans.data.length === 0">
                        <td colspan="6" class="px-4 py-6 text-center text-slate-400">Belum ada data peminjaman.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="mt-4 flex gap-2">
            <template v-for="link in loans.links" :key="link.label">
                <a v-if="link.url" :href="link.url" 
                      class="px-3 py-1 bg-white border border-slate-200 rounded hover:bg-slate-50"
                      :class="{ 'bg-indigo-500 text-white border-indigo-500 hover:bg-indigo-600': link.active }"
                      v-html="link.label">
                </a>
                <span v-else class="px-3 py-1 text-slate-400" v-html="link.label"></span>
            </template>
        </div>
    </AuthenticatedLayout>
</template>