<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

// Datos mock de squads
const squads = ref([
    {
        id: 1,
        name: 'SQUAD ALPHA',
        leader: 'Carlos Perez',
        specialty: 'FULLSTACK',
        reputation: 4,
        members: 5,
        projectsCompleted: 12,
        description: 'Especialistas en desarrollo fullstack con React + Laravel. Metodología ágil garantizada.',
        image: null
    },
    {
        id: 2,
        name: 'SQUAD BETA',
        leader: 'Dono Sanchez',
        specialty: 'BACKEND',
        reputation: 5,
        members: 4,
        projectsCompleted: 8,
        description: 'Expertos en APIs REST, microservicios y bases de datos. Alta disponibilidad.',
        image: null
    },
    {
        id: 3,
        name: 'SQUAD GAMMA',
        leader: 'Miguel Mendoza',
        specialty: 'FRONTEND',
        reputation: 5,
        members: 4,
        projectsCompleted: 10,
        description: 'Maestros en Vue.js, Tailwind y experiencia de usuario. Interfaces modernas y responsivas.',
        image: null
    },
    {
        id: 4,
        name: 'SQUAD DELTA',
        leader: 'Peperi Rodriguez',
        specialty: 'DEVOPS',
        reputation: 4,
        members: 3,
        projectsCompleted: 6,
        description: 'Automatización, CI/CD, monitoreo y escalabilidad. Infraestructura como código.',
        image: null
    },
    {
        id: 5,
        name: 'SQUAD EPSILON',
        leader: 'Fernando Montalla',
        specialty: 'MOBILE',
        reputation: 4,
        members: 4,
        projectsCompleted: 7,
        description: 'Desarrollo de apps nativas en iOS y Android. React Native y Flutter.',
        image: null
    },
    {
        id: 6,
        name: 'SQUAD ZETA',
        leader: 'Carlos Perez',
        specialty: 'DATA SCIENCE',
        reputation: 5,
        members: 5,
        projectsCompleted: 5,
        description: 'Análisis de datos, machine learning e inteligencia artificial. Modelos predictivos.',
        image: null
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
    <Head title="Marketplace | Cliente" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">MARKETPLACE DE SQUADS</h1>
        <p class="text-gray-500 font-mono mt-2">ENCUENTRA EL EQUIPO PERFECTO PARA TU PROYECTO</p>
    </div>

    <!-- Grid de Squads -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div 
            v-for="squad in squads" 
            :key="squad.id" 
            class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 rounded-lg overflow-hidden hover:border-green-500 transition-all duration-300 hover:transform hover:-translate-y-1 flex flex-col"
        >
            <!-- Cabecera del Squad -->
            <div class="bg-gradient-to-r from-green-900/30 to-gray-800/50 p-4 border-b border-gray-700">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-black text-white tracking-tighter">{{ squad.name }}</h2>
                        <p class="text-xs text-gray-400 font-mono mt-1">LÍDER: {{ squad.leader }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-yellow-400 text-sm">{{ getStars(squad.reputation) }}</div>
                        <span class="text-xs text-gray-400">({{ squad.reputation }})</span>
                    </div>
                </div>
            </div>

            <!-- Contenido del Squad -->
            <div class="p-4 flex-1">
                <div class="flex justify-between text-sm mb-3">
                    <span class="text-gray-400 font-mono">ESPECIALIDAD</span>
                    <span class="text-green-500 font-black">{{ squad.specialty }}</span>
                </div>
                <div class="flex justify-between text-sm mb-3">
                    <span class="text-gray-400 font-mono">MIEMBROS</span>
                    <span class="text-white font-bold">{{ squad.members }}</span>
                </div>
                <div class="flex justify-between text-sm mb-4">
                    <span class="text-gray-400 font-mono">PROYECTOS COMPLETADOS</span>
                    <span class="text-white font-bold">{{ squad.projectsCompleted }}</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed border-t border-gray-700 pt-3 mt-1">
                    {{ squad.description }}
                </p>
            </div>

            <!-- Botón de acción -->
            <div class="p-4 border-t border-gray-700">
                <button class="w-full py-2 bg-green-500 text-black font-black border-2 border-green-500 hover:bg-green-400 transition text-sm">
                    CONTRATAR SQUAD →
                </button>
            </div>
        </div>
    </div>

    <!-- Mensaje cuando no hay squads (mock) -->
    <div v-if="squads.length === 0" class="text-center py-12 text-gray-500 font-mono">
        NO HAY SQUADS DISPONIBLES EN ESTE MOMENTO.
    </div>
</template>