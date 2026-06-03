<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Head, router, usePage, Link } from '@inertiajs/vue3';
import gsap from 'gsap';

// ========== SIDEBAR COLLAPSE ===========
const sidebarCollapsed = ref(false);

// ========== SECCIONES ==========
const activeSection = ref('main');

const sections = [
    { id: 'main', name: 'PRINCIPAL', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
    { id: 'projects', name: 'PROYECTO ACTIVO', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
    { id: 'support', name: 'SOPORTE IA', icon: 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z' },
    { id: 'chat', name: 'CHAT', icon: 'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z' }
];

// ========== CERRAR SESIÓN ==========
const logout = () => {
    router.post(route('logout'), {}, {
        onSuccess: () => {
            window.location.href = '/Guayaba/public';
        },
        onError: (errors) => {
            console.error('Error al cerrar sesión:', errors);
        }
    });
};

// ========== CAMBIAR SECCIÓN ==========
const changeSection = (section) => {
    activeSection.value = section;
    gsap.fromTo('.content-wrapper', 
        { opacity: 0, y: 20 },
        { opacity: 1, y: 0, duration: 0.3, ease: 'power2.out' }
    );
};

// ========== DATOS PRINCIPALES ==========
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

// ========== PARTÍCULAS CON GSAP ==========
const canvasRef = ref(null);
let ctx = null;
let width = 0, height = 0;
let particles = [];
let animationId = null;
let mouseX = 0, mouseY = 0;

class Particle {
    constructor(x, y) {
        this.x = x;
        this.y = y;
        this.vx = (Math.random() - 0.5) * 0.5;
        this.vy = (Math.random() - 0.5) * 0.5;
        this.size = Math.random() * 2 + 1;
        this.alpha = Math.random() * 0.4 + 0.1;
        this.color = Math.random() > 0.6 ? '#10B981' : '#EF4444';
    }

    update() {
        this.x += this.vx;
        this.y += this.vy;

        if (this.x < 0 || this.x > width) {
            this.vx *= -1;
            this.x = Math.min(Math.max(this.x, 0), width);
        }
        if (this.y < 0 || this.y > height) {
            this.vy *= -1;
            this.y = Math.min(Math.max(this.y, 0), height);
        }

        const dx = mouseX - this.x;
        const dy = mouseY - this.y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < 100) {
            const angle = Math.atan2(dy, dx);
            this.vx -= Math.cos(angle) * 0.03;
            this.vy -= Math.sin(angle) * 0.03;
        }
    }

    draw() {
        if (!ctx) return;
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        ctx.fillStyle = this.color;
        ctx.globalAlpha = this.alpha;
        ctx.fill();
    }
}

const initParticles = () => {
    const canvas = canvasRef.value;
    if (!canvas) return;
    
    ctx = canvas.getContext('2d');
    
    const resize = () => {
        const rect = canvas.parentElement.getBoundingClientRect();
        width = rect.width;
        height = rect.height;
        canvas.width = width;
        canvas.height = height;
    };
    
    window.addEventListener('resize', resize);
    resize();
    
    for (let i = 0; i < 60; i++) {
        particles.push(new Particle(
            Math.random() * width,
            Math.random() * height
        ));
    }
    
    window.addEventListener('mousemove', (e) => {
        const rect = canvas.getBoundingClientRect();
        mouseX = e.clientX - rect.left;
        mouseY = e.clientY - rect.top;
    });
    
    const animate = () => {
        if (!ctx) return;
        ctx.clearRect(0, 0, width, height);
        
        particles.forEach(particle => {
            particle.update();
            particle.draw();
        });
        
        animationId = requestAnimationFrame(animate);
    };
    
    animate();
};

onMounted(() => {
    initParticles();
    gsap.fromTo('.stat-card', 
        { opacity: 0, y: 30 },
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power2.out' }
    );
    gsap.fromTo('.task-item', 
        { opacity: 0, x: -20 },
        { opacity: 1, x: 0, duration: 0.3, stagger: 0.05, ease: 'power2.out' }
    );
});

onUnmounted(() => {
    if (animationId) cancelAnimationFrame(animationId);
});
</script>

<template>
    <div class="min-h-screen bg-gray-950 relative overflow-hidden">
        <Head title="Developer Dashboard - Guayaba" />

        <!-- Canvas de partículas -->
        <canvas ref="canvasRef" class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 opacity-50"></canvas>

        <!-- HEADER con botones visibles -->
        <header class="relative z-10 bg-gray-900/80 backdrop-blur-md border-b-2 border-green-500">
            <div class="flex justify-between items-center px-8 py-4">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-green-500 flex items-center justify-center border-2 border-green-500">
                        <span class="text-black font-black text-xl">G</span>
                    </div>
                    <h1 class="text-white font-black text-2xl tracking-tighter">GUAYABA DEVELOPER</h1>
                </div>

                <!-- Botones de usuario visibles -->
                <div class="flex items-center gap-3">

                    <!-- Botón MI PERFIL -->
                    <Link 
                        :href="route('profile.edit')" 
                        class="flex items-center gap-2 px-4 py-2 text-sm text-gray-300 hover:bg-green-500/10 hover:text-green-500 border border-gray-700 rounded-lg transition-all duration-200"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="font-mono">MI PERFIL</span>
                    </Link>

                    <!-- Botón CERRAR SESION -->
                    <button 
                        @click="logout"
                        class="flex items-center gap-2 px-4 py-2 text-sm text-gray-300 hover:bg-red-500/10 hover:text-red-500 border border-gray-700 rounded-lg transition-all duration-200 cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="font-mono">CERRAR SESION</span>
                    </button>

                    <!-- Cuadro rojo DV -->
                    <div class="w-10 h-10 bg-red-500 flex items-center justify-center border-2 border-red-500">
                        <span class="text-black font-black">DV</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- LAYOUT PRINCIPAL -->
        <div class="flex relative z-10">
            <!-- SIDEBAR COLLAPSABLE -->
            <aside :class="[
                'border-r-2 border-green-500/50 min-h-screen bg-gray-900/50 backdrop-blur-sm transition-all duration-300',
                sidebarCollapsed ? 'w-20' : 'w-64'
            ]">
                <div class="border-b border-gray-800 p-4 flex justify-end">
                    <button @click="sidebarCollapsed = !sidebarCollapsed" class="text-gray-400 hover:text-green-500 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path v-if="!sidebarCollapsed" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <nav class="p-4 space-y-2">
                    <div 
                        v-for="section in sections" 
                        :key="section.id"
                        @click="changeSection(section.id)"
                        :class="[
                            'cursor-pointer transition-all duration-200 flex items-center gap-3 py-3',
                            activeSection === section.id ? 'border-l-4 border-green-500 bg-green-500/10' : 'hover:border-l-4 hover:border-green-500/50',
                            sidebarCollapsed ? 'justify-center px-2' : 'px-4'
                        ]"
                    >
                        <svg class="w-5 h-5" :class="activeSection === section.id ? 'text-green-500' : 'text-gray-400 group-hover:text-green-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="section.icon" />
                        </svg>
                        <span v-if="!sidebarCollapsed" :class="['font-bold tracking-wide text-sm', activeSection === section.id ? 'text-green-500' : 'text-gray-400 hover:text-green-500']">
                            {{ section.name }}
                        </span>
                    </div>
                </nav>
            </aside>

            <!-- CONTENIDO PRINCIPAL -->
            <main class="flex-1 p-8">
                <div class="content-wrapper">
                    
                    <!-- ==================== SECCION PRINCIPAL ==================== -->
                    <div v-if="activeSection === 'main'">
                        <div class="mb-8 border-l-4 border-green-500 pl-4">
                            <h1 class="text-white font-black text-4xl tracking-tighter">MI TRABAJO</h1>
                            <p class="text-gray-500 font-mono mt-2">RESUMEN DE TU ACTIVIDAD Y PROGRESO</p>
                        </div>

                        <!-- STATS CARDS -->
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

                        <!-- PROYECTO ACTIVO Y EQUIPO -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                            <!-- Proyecto Activo -->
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

                            <!-- Mi Equipo -->
                            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5">
                                <h3 class="text-lg font-black text-white tracking-tighter mb-4">MI EQUIPO</h3>
                                <div class="space-y-3">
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

                        <!-- Mis Tareas -->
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
                    </div>

                    <!-- ==================== SECCION PROYECTO ACTIVO (DETALLE) ==================== -->
                    <div v-else-if="activeSection === 'projects'">
                        <div class="mb-8 border-l-4 border-green-500 pl-4">
                            <h1 class="text-white font-black text-4xl tracking-tighter">DETALLE DEL PROYECTO</h1>
                            <p class="text-gray-500 font-mono mt-2">{{ activeProject.name }} - {{ activeProject.client }}</p>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <!-- Hitos -->
                            <div class="lg:col-span-2 bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5">
                                <h3 class="text-lg font-black text-white tracking-tighter mb-4">HITOS DEL PROYECTO</h3>
                                <div class="space-y-4">
                                    <div v-for="(milestone, idx) in activeProject.milestones" :key="idx" class="flex items-start gap-3 p-3 border border-gray-800 hover:border-green-500 transition">
                                        <div :class="[
                                            'w-8 h-8 border-2 flex items-center justify-center flex-shrink-0',
                                            milestone.completed ? 'border-green-500 bg-green-500' : 'border-gray-600'
                                        ]">
                                            <svg v-if="milestone.completed" class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span v-else class="text-xs text-gray-500 font-mono">{{ idx + 1 }}</span>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex justify-between items-center">
                                                <p class="text-sm font-bold text-white">{{ milestone.name }}</p>
                                                <span :class="[
                                                    'text-xs px-2 py-0.5 border font-mono',
                                                    milestone.completed ? 'border-green-500 text-green-500' : 'border-yellow-500 text-yellow-500'
                                                ]">{{ milestone.completed ? 'COMPLETADO' : 'PENDIENTE' }}</span>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-1">{{ milestone.description }}</p>
                                            <p class="text-xs text-gray-600 mt-1">FECHA ESTIMADA: {{ milestone.date }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Equipo y Resumen -->
                            <div class="space-y-6">
                                <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5">
                                    <h3 class="text-lg font-black text-white tracking-tighter mb-3">EQUIPO ASIGNADO</h3>
                                    <div class="space-y-3">
                                        <div v-for="member in activeProject.team" :key="member.name" class="flex items-center gap-3">
                                            <div class="w-8 h-8 border-2 border-green-500 flex items-center justify-center bg-gray-900">
                                                <span class="text-green-500 font-black text-xs">{{ member.avatar }}</span>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-white">{{ member.name }}</p>
                                                <p class="text-xs text-gray-500 font-mono">{{ member.role }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5">
                                    <h3 class="text-lg font-black text-white tracking-tighter mb-3">RESUMEN</h3>
                                    <div class="space-y-3">
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-500 font-mono">PROGRESO TOTAL</span>
                                            <span class="text-sm font-bold text-white">{{ activeProject.progress }}%</span>
                                        </div>
                                        <div class="w-full h-2 bg-gray-800">
                                            <div class="h-full bg-green-500" :style="{ width: activeProject.progress + '%' }"></div>
                                        </div>
                                        <div class="flex justify-between mt-3">
                                            <span class="text-sm text-gray-500 font-mono">HITOS COMPLETADOS</span>
                                            <span class="text-sm font-bold text-white">{{ activeProject.milestones.filter(m => m.completed).length }}/{{ activeProject.milestones.length }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-500 font-mono">CLIENTE</span>
                                            <span class="text-sm font-bold text-white">{{ activeProject.client }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-500 font-mono">PRESUPUESTO</span>
                                            <span class="text-sm font-bold text-white">{{ activeProject.budget }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ==================== SECCION SOPORTE IA ==================== -->
                    <div v-else-if="activeSection === 'support'" class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-green-500 flex items-center justify-center border-2 border-green-500">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-black text-white tracking-tighter">SOPORTE TECNICO IA</h2>
                                <p class="text-sm text-gray-500 font-mono">ASISTENCIA 24/7 PARA DESARROLLADORES</p>
                            </div>
                        </div>
                        <div class="flex flex-col h-[500px]">
                            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border-2 border-gray-700 p-4 bg-gray-900/30">
                                <div class="flex justify-start">
                                    <div class="border-2 border-green-500 p-3 max-w-xs bg-gray-900/80">
                                        <p class="text-green-500 text-sm font-mono">HOLA. SOY TU ASISTENTE TECNICO. ¿EN QUE PUEDO AYUDARTE?</p>
                                    </div>
                                </div>
                                <div class="flex justify-start">
                                    <div class="border-2 border-red-500 p-3 max-w-xs bg-gray-900/80">
                                        <p class="text-red-500 text-sm font-mono">PUEDO AYUDARTE A:</p>
                                        <ul class="text-gray-400 text-sm mt-2 space-y-1">
                                            <li>VER EL CONTRATO DEL PROYECTO</li>
                                            <li>REPORTAR BUGS</li>
                                            <li>ACCEDER A DOCUMENTACION TECNICA</li>
                                            <li>SOLICITAR RECURSOS ADICIONALES</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" placeholder="ESCRIBE TU PREGUNTA TECNICA..." class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500">
                                <button class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition">ENVIAR</button>
                            </div>
                            <div class="flex gap-4 mt-4">
                                <button class="text-green-500 text-sm font-mono border border-green-500 px-3 py-1 hover:bg-green-500/10">VER CONTRATO</button>
                                <button class="text-green-500 text-sm font-mono border border-green-500 px-3 py-1 hover:bg-green-500/10">DOCUMENTACION</button>
                                <button class="text-green-500 text-sm font-mono border border-green-500 px-3 py-1 hover:bg-green-500/10">REPORTAR BUG</button>
                            </div>
                        </div>
                    </div>

                    <!-- ==================== SECCION CHAT ==================== -->
                    <div v-else-if="activeSection === 'chat'" class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-green-500 flex items-center justify-center border-2 border-green-500">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-black text-white tracking-tighter">CHAT DEL EQUIPO</h2>
                                <p class="text-sm text-gray-500 font-mono">COMUNICACION CON TU SQUAD Y EL CLIENTE</p>
                            </div>
                        </div>
                        <div class="flex flex-col h-[500px]">
                            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border-2 border-gray-700 p-4 bg-gray-900/30">
                                <div class="flex justify-start">
                                    <div class="border border-gray-700 p-3 max-w-xs">
                                        <p class="text-xs text-gray-500 font-mono mb-1">MAYKEL (LIDER) - HOY 09:30</p>
                                        <p class="text-gray-300 text-sm">EQUIPO, AVANCE DEL DIA: COMPLETAMOS INTEGRACION DE USUARIOS</p>
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <div class="border-2 border-green-500 p-3 max-w-xs">
                                        <p class="text-xs text-green-500 font-mono mb-1">TU - HOY 09:32</p>
                                        <p class="text-white text-sm">PERFECTO. YO VOY AVANZANDO CON LOS COMPONENTES DEL FRONTEND</p>
                                    </div>
                                </div>
                                <div class="flex justify-start">
                                    <div class="border border-gray-700 p-3 max-w-xs">
                                        <p class="text-xs text-gray-500 font-mono mb-1">CLIENTE (TECHCORP) - HOY 09:35</p>
                                        <p class="text-gray-300 text-sm">BUEN TRABAJO EQUIPO. CUALQUIER DUDA ME AVISAN</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" placeholder="ESCRIBE UN MENSAJE..." class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500">
                                <button class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition">ENVIAR</button>
                            </div>
                            <div class="flex gap-4 mt-4 text-xs text-gray-600 font-mono justify-center">
                                <span>● 5 MIEMBROS CONECTADOS</span>
                                <span>● CLIENTE PRESENTE</span>
                                <span>● ULTIMO MENSAJE HACE 2 MIN</span>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</template>

<style scoped>
/* ESTILOS BRUTALISTAS */
.stat-card {
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
}

/* Scrollbar */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: #1F2937;
    border-left: 1px solid #374151;
}

::-webkit-scrollbar-thumb {
    background: #10B981;
    border-radius: 0px;
}

::-webkit-scrollbar-thumb:hover {
    background: #EF4444;
}

::selection {
    background: #10B981;
    color: black;
}
</style>