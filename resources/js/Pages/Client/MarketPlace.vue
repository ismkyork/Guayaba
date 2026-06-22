<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import SquadCard from '@/Components/Dashboards/SquadCard.vue';

defineOptions({ layout: DashboardLayout });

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
</script>

<template>
    <Head title="Marketplace | Cliente" />

    <SectionTitle 
        title="Marketplace de Squads" 
        subtitle="Encuentra el equipo perfecto para tu proyecto"
    />

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <SquadCard 
            v-for="squad in squads" 
            :key="squad.id"
            :squad="squad"
        />
    </div>

    <div v-if="squads.length === 0" class="text-center py-12 text-slate-500 font-black uppercase tracking-wider border-2 border-dashed border-slate-300 mt-8">
        No hay squads disponibles en este momento.
    </div>
</template>