<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    totalCustomers: Number,
    bySituation: Object
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Painel Gerencial</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-indigo-500 hover:shadow-md transition">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold text-gray-700">Total de Clientes</h3>
                            <p class="text-5xl font-extrabold text-indigo-600 mt-4">{{ totalCustomers || 0 }}</p>
                            <Link :href="route('customers.index')" class="text-sm text-indigo-500 font-medium hover:text-indigo-700 hover:underline mt-4 inline-block">
                                Ver base de clientes &rarr;
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold text-gray-700 mb-6">Clientes por Situação</h3>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6" v-if="Object.keys(bySituation || {}).length > 0">
                            <div v-for="(count, status) in bySituation" :key="status" class="bg-gray-50 border border-gray-100 p-6 rounded-xl text-center shadow-sm hover:shadow transition">
                                <p class="text-xs text-gray-500 uppercase tracking-widest font-bold">{{ status }}</p>
                                <p class="text-3xl font-black text-gray-800 mt-3">{{ count }}</p>
                            </div>
                        </div>
                        <div v-else class="text-gray-500 italic p-6 bg-gray-50 rounded text-center border border-dashed border-gray-300">
                            Nenhum cliente cadastrado ainda. Acompanhe aqui as estatísticas de situações dos clientes após os primeiros cadastros.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
