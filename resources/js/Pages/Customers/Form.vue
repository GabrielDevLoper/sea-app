<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    customer: Object
});

const isEditing = !!props.customer.id;

const form = useForm({
    name: props.customer.name || '',
    document: props.customer.document || '',
    email: props.customer.email || '',
    phone: props.customer.phone || '',
    situation: props.customer.situation || 'Pendente',
});

const submit = () => {
    if (isEditing) {
        form.put(route('customers.update', props.customer.id));
    } else {
        form.post(route('customers.store'));
    }
};

const situations = [
    { label: 'Ativo', value: 'Ativo' },
    { label: 'Pendente', value: 'Pendente' },
    { label: 'Suspenso', value: 'Suspenso' },
    { label: 'Cancelado', value: 'Cancelado' }
];
</script>

<template>
    <Head :title="isEditing ? 'Editar Cliente' : 'Novo Cliente'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center space-x-4">
                <Link :href="route('customers.index')" class="text-gray-500 hover:text-indigo-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </Link>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ isEditing ? 'Editar Cliente' : 'Novo Cliente' }}
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-8 text-gray-900 border-b border-gray-200">
                        <form @submit.prevent="submit" class="space-y-6">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nome Completo</label>
                                    <input v-model="form.name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required />
                                    <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Documento (CPF/CNPJ)</label>
                                    <input v-model="form.document" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required />
                                    <div v-if="form.errors.document" class="text-red-600 text-sm mt-1">{{ form.errors.document }}</div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">E-mail</label>
                                    <input v-model="form.email" type="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                    <div v-if="form.errors.email" class="text-red-600 text-sm mt-1">{{ form.errors.email }}</div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Telefone / WhatsApp</label>
                                    <input v-model="form.phone" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                    <div v-if="form.errors.phone" class="text-red-600 text-sm mt-1">{{ form.errors.phone }}</div>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Situação Atual (Manual)</label>
                                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                                        <label v-for="sit in situations" :key="sit.value" :class="[
                                            'relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none transition',
                                            form.situation === sit.value ? 'border-indigo-600 ring-2 ring-indigo-600 bg-indigo-50' : 'border-gray-300 hover:bg-gray-50'
                                        ]">
                                            <input type="radio" v-model="form.situation" :value="sit.value" class="sr-only" />
                                            <span class="flex flex-1">
                                                <span class="flex flex-col">
                                                    <span class="block text-sm font-medium text-gray-900">{{ sit.label }}</span>
                                                </span>
                                            </span>
                                            <svg v-if="form.situation === sit.value" class="h-5 w-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                            </svg>
                                        </label>
                                    </div>
                                    <div v-if="form.errors.situation" class="text-red-600 text-sm mt-1">{{ form.errors.situation }}</div>
                                    <p class="text-sm text-gray-500 mt-3">
                                        <span class="font-semibold">Nota:</span> A integração com a API atualizará este status automaticamente. 
                                        Você também pode forçar uma atualização manual acima caso julgue necessário.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-end pt-6 border-t border-gray-200 space-x-3 mt-8">
                                <Link :href="route('customers.index')" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                    Cancelar
                                </Link>
                                <button type="submit" :disabled="form.processing" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 transition">
                                    {{ isEditing ? 'Salvar Alterações' : 'Cadastrar Cliente' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
