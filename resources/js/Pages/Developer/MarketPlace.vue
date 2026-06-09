<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

// Datos mock de clientes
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

// Helper para mostrar estrellas
const getStars = (rating) => {
    const fullStars = Math.floor(rating);
    const hasHalf = rating - fullStars >= 0.5;
    let stars = '';
    for (let i = 0; i < fullStars; i++) stars += '★';
    if (hasHalf) stars += '½';
    for (let i = 0; i < 5 - fullStars - (hasHalf ? 1 : 0); i++) stars += '☆';
    return stars;
};
</script>

<template>
    <Head title="Marketplace | Developer" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">MARKETPLACE DE PROYECTOS</h1>
        <p class="text-gray-500 font-mono mt-2">ENCUENTRA CLIENTES Y PROYECTOS QUE SE AJUSTEN A TU SQUAD</p>
    </div>

    <!-- Grid de Clientes -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div 
            v-for="client in clients" 
            :key="client.id" 
            class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 rounded-lg overflow-hidden hover:border-green-500 hover:shadow-lg hover:shadow-green-500/10 transition-all duration-300 hover:transform hover:-translate-y-1 flex flex-col"
        >
            <!-- Cabecera -->
            <div class="bg-gradient-to-r from-green-900/30 to-gray-800/50 p-4 border-b border-gray-700">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-black text-white tracking-tighter">{{ client.company }}</h2>
                        <p class="text-xs text-gray-400 font-mono mt-1">Cliente: {{ client.clientName }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-yellow-400 text-sm">{{ getStars(client.reputation) }}</div>
                        <span class="text-xs text-gray-500">({{ client.reputation }})</span>
                    </div>
                </div>
            </div>

            <!-- Contenido -->
            <div class="p-4 flex-1 space-y-3">
                <!-- Industria -->
                <div class="flex items-center justify-between">
                    <span class="text-gray-400 text-xs font-mono tracking-wide">INDUSTRIA</span>
                    <span class="text-green-400 text-xs font-black">{{ client.industry }}</span>
                </div>

                <!-- Presupuesto -->
                <div class="flex items-center justify-between">
                    <span class="text-gray-400 text-xs font-mono tracking-wide">PRESUPUESTO</span>
                    <span class="text-white text-sm font-black">{{ client.budget }}</span>
                </div>

                <!-- Proyectos (extra) -->
                <div class="flex items-center justify-between">
                    <span class="text-gray-400 text-xs font-mono tracking-wide">PROYECTOS</span>
                    <div class="flex gap-3">
                        <span class="text-green-400 text-xs font-mono">{{ client.activeProjects }} activos</span>
                        <span class="text-gray-500 text-xs font-mono">{{ client.totalProjects }} total</span>
                    </div>
                </div>

                <!-- Línea divisoria -->
                <div class="border-t border-gray-700/50 my-2"></div>

                <!-- Descripción -->
                <div>
                    <p class="text-gray-400 text-xs font-mono tracking-wide mb-1">DESCRIPCIÓN</p>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        {{ client.description }}
                    </p>
                </div>
            </div>

            <!-- Botón de acción -->
            <div class="p-4 border-t border-gray-700 bg-gray-800/30">
                <button class="w-full py-2.5 bg-green-500 text-black font-black border-2 border-green-500 hover:bg-green-400 hover:border-green-400 transition-all duration-200 text-sm tracking-wide cursor-pointer">
                    POSTULARSE →
                </button>
            </div>
        </div>
    </div>

    <!-- Mensaje vacío -->
    <div v-if="clients.length === 0" class="text-center py-16 text-gray-500 font-mono border-2 border-dashed border-gray-700 rounded-lg mt-8">
        NO HAY CLIENTES DISPONIBLES EN ESTE MOMENTO
    </div>
</template>