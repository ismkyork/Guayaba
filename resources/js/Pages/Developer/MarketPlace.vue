<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ClientCard from '@/Components/Dashboards/ClientCard.vue';

defineOptions({ layout: DashboardLayout });

const clients = ref([
    {
        id: 1,
        company: 'TECHCORP',
        clientName: 'Carlos Méndez',
        industry: 'Tecnología / E-commerce',
        reputation: 4,
        budget: '$45,000 - $80,000',
        description: 'Empresa líder en soluciones de e-commerce. Buscan un squad para desarrollar una plataforma escalable con IA para recomendaciones personalizadas.',
        activeProjects: 3,
        totalProjects: 8
    },
    {
        id: 2,
        company: 'STARTUPX',
        clientName: 'Valentina Ruiz',
        industry: 'Fintech',
        reputation: 4,
        budget: '$25,000 - $50,000',
        description: 'Startup innovadora en el sector financiero. Necesitan una app móvil para gestión de finanzas personales con IA.',
        activeProjects: 2,
        totalProjects: 5
    },
    {
        id: 3,
        company: 'DATAFLOW',
        clientName: 'Andrés Herrera',
        industry: 'Data Analytics / BI',
        reputation: 5,
        budget: '$60,000 - $120,000',
        description: 'Especialistas en análisis de datos. Buscan squad para desarrollar dashboard interactivo en tiempo real.',
        activeProjects: 4,
        totalProjects: 12
    },
    {
        id: 4,
        company: 'CLOUDSYSTEMS',
        clientName: 'Sofía Jiménez',
        industry: 'Cloud Computing',
        reputation: 3,
        budget: '$40,000 - $90,000',
        description: 'Infraestructura cloud. Proyecto: plataforma de orquestación de microservicios en la nube.',
        activeProjects: 2,
        totalProjects: 6
    },
    {
        id: 5,
        company: 'SALESFORCE',
        clientName: 'Roberto Díaz',
        industry: 'CRM / Ventas',
        reputation: 4,
        budget: '$50,000 - $100,000',
        description: 'Líderes en soluciones CRM. Buscan squad para sistema de automatización de ventas con IA predictiva.',
        activeProjects: 5,
        totalProjects: 10
    },
    {
        id: 6,
        company: 'FINTRUST',
        clientName: 'Laura Paredes',
        industry: 'Fintech / Pagos',
        reputation: 5,
        budget: '$70,000 - $150,000',
        description: 'Seguridad financiera. Proyecto: pasarela de pagos con sistema antifraude basado en IA.',
        activeProjects: 3,
        totalProjects: 7
    }
]);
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
        No hay clientes disponibles en este momento.
    </div>
</template>