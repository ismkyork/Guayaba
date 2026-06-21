<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ListCard from '@/Components/Dashboards/ListCard.vue';
import SquadMembersList from '@/Components/Dashboards/SquadMembersList.vue';
import ProjectMilestone from '@/Components/Dashboards/ProjectMilestone.vue';

defineOptions({ layout: DashboardLayout });

const activeProject = ref({
    id: 1,
    name: 'E-COMMERCE PLATFORM',
    client: 'TECHCORP',
    budget: '$12,500',
    progress: 65,
    description: 'PLATAFORMA DE COMERCIO ELECTRONICO CON CARRITO DE COMPRAS, PASARELA DE PAGOS Y PANEL DE ADMINISTRACION.',
    milestones: [
        { name: 'CONFIGURACION INICIAL', completed: true, date: '2026-05-15', description: 'SETUP DE ENTORNO, BASE DE DATOS Y AUTENTICACION' },
        { name: 'DESARROLLO FRONTEND', completed: true, date: '2026-05-22', description: 'MAQUETACION DE COMPONENTES Y VISTAS PRINCIPALES' },
        { name: 'INTEGRACION BACKEND', completed: false, date: '2026-05-29', description: 'API REST Y CONEXION CON FRONTEND' },
        { name: 'TESTING Y QA', completed: false, date: '2026-06-05', description: 'PRUEBAS UNITARIAS Y DE INTEGRACION' },
        { name: 'DESPLIEGUE', completed: false, date: '2026-06-12', description: 'DEPLOY A PRODUCCION Y MONITOREO' }
    ],
    team: [
        { name: 'MAYKEL', role: 'LIDER TECNICO', avatar: 'M' },
        { name: 'BEYKER', role: 'BACKEND', avatar: 'B' },
        { name: 'LUNA', role: 'BACKEND', avatar: 'L' },
        { name: 'FERNANDO', role: 'FRONTEND', avatar: 'F' },
        { name: 'JESUS', role: 'FRONTEND', avatar: 'J' }
    ]
});
</script>

<template>
    <Head title="Proyectos | Developer" />

    <SectionTitle 
        :title="'Detalle del Proyecto'" 
        :subtitle="`${activeProject.name} - ${activeProject.client}`"
    />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Hitos del Proyecto -->
        <div class="lg:col-span-2">
            <ListCard title="Hitos del Proyecto" color="green">
                <ProjectMilestone 
                    v-for="(milestone, idx) in activeProject.milestones" 
                    :key="idx"
                    :milestone="milestone"
                    :index="idx"
                />
            </ListCard>
        </div>

        <!-- Sidebar: Equipo y Resumen -->
        <div class="space-y-6">
            <!-- Equipo Asignado -->
            <SquadMembersList 
                :members="activeProject.team" 
                :show-actions="false"
            />

            <!-- Resumen -->
            <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)] transition-all duration-500">
                <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
                    <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Resumen</h2>
                </div>
                <div class="p-5 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500 font-bold uppercase tracking-wider">Progreso Total</span>
                        <span class="text-sm font-bold text-slate-900">{{ activeProject.progress }}%</span>
                    </div>
                    <div class="w-full h-2 bg-slate-200">
                        <div class="h-full bg-[#2D6A4F] transition-all duration-700" :style="{ width: activeProject.progress + '%' }"></div>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t-2 border-slate-200">
                        <span class="text-sm text-slate-500 font-bold uppercase tracking-wider">Hitos Completados</span>
                        <span class="text-sm font-bold text-slate-900">{{ activeProject.milestones.filter(m => m.completed).length }}/{{ activeProject.milestones.length }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500 font-bold uppercase tracking-wider">Cliente</span>
                        <span class="text-sm font-bold text-slate-900">{{ activeProject.client }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500 font-bold uppercase tracking-wider">Presupuesto</span>
                        <span class="text-sm font-bold text-slate-900">{{ activeProject.budget }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>