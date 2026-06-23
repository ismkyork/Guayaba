<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ClientCard from '@/Components/Dashboards/ClientCard.vue';

defineOptions({ layout: DashboardLayout });

// Recibimos la data real desde el backend
const props = defineProps({
    clients: {
        type: Array,
        required: true,
        default: () => []
    }
});
</script>

<template>
    <Head title="Marketplace | Developer" />

    <SectionTitle 
        title="Marketplace de Proyectos" 
        subtitle="Encuentra clientes y proyectos que se ajusten a tu squad"
    />

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <ClientCard 
            v-for="client in clients" 
            :key="client.id"
            :client="client"
        />
    </div>

    <div v-if="clients.length === 0" class="text-center py-12 text-slate-500 font-black uppercase tracking-wider border-2 border-dashed border-slate-300 mt-8">
        No hay proyectos disponibles en este momento.
    </div>
</template>