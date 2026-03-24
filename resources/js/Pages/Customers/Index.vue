<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    customers: Object,
    filters: Object
});

const search = ref(props.filters?.search || '');
const form = useForm({});

const fileInput = ref(null);
const importForm = useForm({ file: null });

const triggerImport = () => fileInput.value.click();
const handleFileChange = (e) => {
    if (e.target.files.length) {
        importForm.file = e.target.files[0];
        importForm.post(route('customers.import'), {
            preserveScroll: true,
            onSuccess: () => {
                alert('Planilha importada com sucesso!');
                fileInput.value = null; // Reseta após a reatividade
            }
        });
    }
};

const searchCustomers = () => {
    form.get(route('customers.index', { search: search.value }), {
        preserveState: true,
        replace: true
    });
};

const deleteCustomer = (id) => {
    if (confirm('Tem certeza que deseja remover este cliente?')) {
        form.delete(route('customers.destroy', id), {
            preserveScroll: true,
        });
    }
};

const getSituationColor = (situation) => {
    const s = situation?.toLowerCase() || '';
    if (['ativo', 'aprovado', 'ok'].includes(s)) return 'bg-green-100 text-green-800';
    if (['pendente', 'aguardando'].includes(s)) return 'bg-yellow-100 text-yellow-800';
    if (['inativo', 'bloqueado', 'cancelado', 'suspenso'].includes(s)) return 'bg-red-100 text-red-800';
    return 'bg-gray-100 text-gray-800';
};
</script>

<template>
    <Head title="Clientes" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestão de Clientes</h2>
                <div class="space-x-2">
                    <input type="file" ref="fileInput" class="hidden" accept=".csv" @change="handleFileChange" />
                    <button @click="triggerImport" :disabled="importForm.processing" class="bg-indigo-100 text-indigo-700 font-semibold px-4 py-2 rounded shadow hover:bg-indigo-200 transition">
                        <span v-if="importForm.processing">Importando...</span>
                        <span v-else>Importar CSV</span>
                    </button>
                    <Link :href="route('customers.create')" class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded shadow hover:bg-indigo-700 transition">
                        + Novo Cliente
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Search Box -->
                <div class="mb-6 flex justify-between">
                    <input 
                        v-model="search" 
                        @keyup.enter="searchCustomers"
                        type="text" 
                        placeholder="Buscar por nome ou documento..." 
                        class="w-full md:w-1/3 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition"
                    />
                </div>

                <!-- Table -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b">
                                    <th class="p-4 text-sm font-semibold text-gray-600">ID</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600">Nome</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600">Documento</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600">Contato</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600">Situação</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600 text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="customer in customers.data" :key="customer.id" class="border-b hover:bg-gray-50 transition">
                                    <td class="p-4 text-sm text-gray-500">#{{ customer.id }}</td>
                                    <td class="p-4 text-sm font-medium">{{ customer.name }}</td>
                                    <td class="p-4 text-sm text-gray-600">{{ customer.document }}</td>
                                    <td class="p-4 text-sm text-gray-600">
                                        {{ customer.email }} <br v-if="customer.email && customer.phone" /> <span class="text-xs text-gray-400">{{ customer.phone }}</span>
                                    </td>
                                    <td class="p-4 text-sm">
                                        <span :class="`px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full cursor-default ${getSituationColor(customer.situation)}`">
                                            {{ customer.situation.toUpperCase() }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-sm text-right space-x-4">
                                        <Link :href="route('customers.edit', customer.id)" class="text-indigo-600 hover:text-indigo-900 font-medium">Editar</Link>
                                        <button @click="deleteCustomer(customer.id)" class="text-red-600 hover:text-red-900 font-medium">Excluir</button>
                                    </td>
                                </tr>
                                <tr v-if="customers.data.length === 0">
                                    <td colspan="6" class="p-8 text-center text-gray-500">Nenhum cliente encontrado em nossa base de dados.</td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <!-- Pagination -->
                        <div class="mt-6 flex space-x-1" v-if="customers.links && customers.links.length > 3">
                            <template v-for="(link, i) in customers.links" :key="i">
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    v-html="link.label"
                                    :class="['px-3 py-1 border rounded text-sm transition', link.active ? 'bg-indigo-600 text-white border-indigo-600' : 'text-gray-600 hover:bg-gray-100']"
                                />
                                <span v-else v-html="link.label" class="px-3 py-1 border rounded text-sm text-gray-300"></span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
