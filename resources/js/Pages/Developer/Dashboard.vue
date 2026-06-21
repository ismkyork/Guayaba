<script setup>
import { ref, onMounted, computed } from 'vue'; // <-- Añadimos computed
import { Head, Link } from '@inertiajs/vue3';
import gsap from 'gsap';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

// Recibimos la variable desde el Controlador
const props = defineProps({
    managedSquadId: {
        type: Number,
        default: null
    }
});

// Es líder si managedSquadId tiene un número.
const isLeader = computed(() => props.managedSquadId !== null);

// Ahora es dinámico: Si squadId tiene un número, es true. Si es null, es false.
const hasSquad = computed(() => props.squadId !== null);

// ========== DATOS DE LA VISTA ==========
const activeProject = ref({
    id: 1,
    name: 'E-COMMERCE PLATFORM',
    client: 'TECHCORP',
    budget: '$12,500',
    progress: 65,
    description: 'PLATAFORMA DE COMERCIO ELECTRONICO CON CARRITO DE COMPRAS, PASARELA DE PAGOS Y PANEL DE ADMINISTRACION.',
    team: [
        { name: 'MAYKEL', role: 'LIDER TECNICO', avatar: 'M' },
        { name: 'BEYKER', role: 'BACKEND', avatar: 'B' },
        { name: 'LUNA', role: 'BACKEND', avatar: 'L' },
        { name: 'FERNANDO', role: 'FRONTEND', avatar: 'F' },
        { name: 'JESUS', role: 'FRONTEND', avatar: 'J' }
    ],
    tasks: [
        { id: 1, name: 'DISENAR COMPONENTES PRINCIPALES', completed: true, dueDate: '2026-05-20' },
        { id: 2, name: 'IMPLEMENTAR AUTENTICACION', completed: true, dueDate: '2026-05-22' },
        { id: 3, name: 'CREAR API DE PRODUCTOS', completed: false, dueDate: '2026-05-28' },
        { id: 4, name: 'INTEGRAR PASARELA DE PAGOS', completed: false, dueDate: '2026-06-02' },
        { id: 5, name: 'PRUEBAS DE RENDIMIENTO', completed: false, dueDate: '2026-06-08' }
    ]
});

const stats = ref([
    { label: 'TAREAS COMPLETADAS', value: '24', icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' },
    { label: 'HORAS TRABAJADAS', value: '128', icon: 'M12 8v4l3 3M12 2a10 10 0 100 20 10 10 0 000-20z' },
    { label: 'COMMITS', value: '89', icon: 'M8 9l3 3-3 3m5-6h4' },
    { label: 'PRS ABIERTOS', value: '4', icon: 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15' }
]);

// ========== ANIMACIONES ==========
onMounted(() => {
    gsap.fromTo('.stat-card', 
        { opacity: 0, y: 30 },
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power2.out' }
    );
    gsap.fromTo('.task-item', 
        { opacity: 0, x: -20 },
        { opacity: 1, x: 0, duration: 0.3, stagger: 0.05, ease: 'power2.out' }
    );
});
</script>

<template>
    <Head title="Mi Trabajo | Developer" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">MI TRABAJO</h1>
        <p class="text-gray-500 font-mono mt-2">RESUMEN DE TU ACTIVIDAD Y PROGRESO</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
        <div v-for="(stat, idx) in stats" :key="idx" class="stat-card bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4 hover:border-green-500 transition-all duration-300 group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-gray-500 font-mono group-hover:text-green-500">{{ stat.label }}</p>
                    <p class="text-2xl font-black text-white mt-1">{{ stat.value }}</p>
                </div>
                <div class="w-10 h-10 border-2 border-gray-700 flex items-center justify-center group-hover:border-green-500">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="stat.icon" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-black text-white tracking-tighter">PROYECTO ACTIVO</h3>
                <span class="text-xs text-green-500 font-mono border border-green-500 px-2 py-0.5">EN DESARROLLO</span>
            </div>
            <div class="mb-4">
                <p class="text-xl font-black text-white">{{ activeProject.name }}</p>
                <p class="text-sm text-gray-500 font-mono mt-1">CLIENTE: {{ activeProject.client }} • {{ activeProject.budget }}</p>
                <p class="text-sm text-gray-500 mt-2">{{ activeProject.description }}</p>
            </div>
            <div class="mb-4">
                <div class="flex justify-between text-sm text-gray-400 font-mono mb-1">
                    <span>PROGRESO GENERAL</span>
                    <span class="text-green-500">{{ activeProject.progress }}%</span>
                </div>
                <div class="w-full h-2 bg-gray-800">
                    <div class="h-full bg-green-500" :style="{ width: activeProject.progress + '%' }"></div>
                </div>
            </div>
            <div class="flex gap-3">
                <button class="flex-1 px-3 py-2 bg-green-500 text-black font-black border-2 border-green-500 hover:bg-red-500 hover:border-red-500 transition text-sm">VER PROYECTO</button>
                <button class="px-3 py-2 border-2 border-gray-700 text-gray-400 font-mono text-sm hover:border-green-500 hover:text-green-500 transition">REPORTAR AVANCE</button>
            </div>
        </div>

        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5 flex flex-col">
          <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-3">
                    <h3 class="text-lg font-black text-white tracking-tighter">MI SQUAD</h3>
                    <Link :href="route('squads.index')" class="text-xs text-gray-500 font-mono hover:text-green-500 transition underline decoration-gray-700 underline-offset-2">
                        Ver todos
                    </Link>
                </div>
                
                <Link 
                    v-if="isLeader" 
                    :href="route('squads.index', props.managedSquadId)" 
                    class="text-xs px-4 py-2 bg-green-500/10 text-green-400 font-bold border border-green-500 hover:bg-green-500 hover:text-black transition tracking-wider"
                >
                    GESTIONAR SQUAD →
                </Link>
                
                <Link 
                    v-else 
                    :href="route('squads.create')" 
                    class="text-xs px-4 py-2 bg-green-500 text-black font-black border-2 border-green-500 hover:bg-green-400 transition shadow-[2px_2px_0px_0px_rgba(255,255,255,0.2)]"
                >
                    + CREAR SQUAD
                </Link>
            </div>

            <div class="space-y-3 flex-1">
                <div v-for="member in activeProject.team" :key="member.name" class="flex items-center gap-3 p-2 border border-gray-800 hover:border-green-500 transition">
                    <div class="w-10 h-10 border-2 border-green-500 flex items-center justify-center bg-gray-900">
                        <span class="text-green-500 font-black text-sm">{{ member.avatar }}</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">{{ member.name }}</p>
                        <p class="text-xs text-gray-500 font-mono">{{ member.role }}</p>
                    </div>
                    <div class="ml-auto">
                        <span class="text-xs text-green-500">ACTIVO</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5">
        <h3 class="text-lg font-black text-white tracking-tighter mb-4">MIS TAREAS</h3>
        <div class="space-y-2">
            <div v-for="task in activeProject.tasks" :key="task.id" class="task-item flex items-center gap-3 p-3 border border-gray-800 hover:border-green-500 transition">
                <div :class="[
                    'w-5 h-5 border-2 flex items-center justify-center',
                    task.completed ? 'border-green-500 bg-green-500' : 'border-gray-600'
                ]">
                    <svg v-if="task.completed" class="w-3 h-3 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div class="flex-1">
                    <p :class="['text-sm font-mono', task.completed ? 'text-gray-600 line-through' : 'text-gray-300']">{{ task.name }}</p>
                    <p class="text-xs text-gray-600">VENCE: {{ task.dueDate }}</p>
                </div>
                <button v-if="!task.completed" class="text-xs text-green-500 hover:text-green-400 font-mono">MARCAR</button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.stat-card {
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
}
</style>