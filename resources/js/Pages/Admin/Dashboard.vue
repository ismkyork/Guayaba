<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Head, router, usePage, Link } from '@inertiajs/vue3';
import gsap from 'gsap';

// ========== OBTENER USUARIO ===========
const page = usePage();
const user = page.props.auth?.user || null;

// ========== SIDEBAR COLLAPSE ==========
const sidebarCollapsed = ref(false);

// ========== SECCIONES ==========
const activeSection = ref('main');

const sections = [
    { id: 'main', name: 'PRINCIPAL', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
    { id: 'projects', name: 'PROYECTOS', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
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
const stats = ref([
    { label: 'PROYECTOS TOTALES', value: '24', change: '+12%', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
    { label: 'PROYECTOS COMPLETADOS', value: '18', change: '+8%', icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' },
    { label: 'PRESUPUESTO TOTAL', value: '$45.2K', change: '+23%', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z' },
    { label: 'USUARIOS ACTIVOS', value: '156', change: '+5%', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z' }
]);

const allProjects = ref([
    { id: 1, name: 'E-COMMERCE PLATFORM', client: 'TECHCORP', budget: '$12,500', status: 'EN PROGRESO', progress: 65, team: 'SQUAD ALPHA', deadline: '2026-06-15', members: 5, priority: 'ALTA' },
    { id: 2, name: 'MOBILE APP', client: 'STARTUPX', budget: '$8,200', status: 'COMPLETADO', progress: 100, team: 'SQUAD BETA', deadline: '2026-05-20', members: 4, priority: 'MEDIA' },
    { id: 3, name: 'DASHBOARD ANALYTICS', client: 'DATAFLOW', budget: '$15,000', status: 'EN PROGRESO', progress: 30, team: 'SQUAD GAMMA', deadline: '2026-07-01', members: 6, priority: 'ALTA' },
    { id: 4, name: 'API INTEGRATION', client: 'CLOUDSYSTEMS', budget: '$5,500', status: 'PENDIENTE', progress: 0, team: 'SQUAD DELTA', deadline: '2026-06-30', members: 3, priority: 'BAJA' },
    { id: 5, name: 'CRM SYSTEM', client: 'SALESFORCE', budget: '$22,000', status: 'EN PROGRESO', progress: 45, team: 'SQUAD EPSILON', deadline: '2026-07-20', members: 7, priority: 'CRITICA' },
    { id: 6, name: 'PAYMENT GATEWAY', client: 'FINTRUST', budget: '$9,800', status: 'EN PROGRESO', progress: 75, team: 'SQUAD ZETA', deadline: '2026-06-10', members: 4, priority: 'ALTA' },
    { id: 7, name: 'CHATBOT IA', client: 'SERVICORP', budget: '$6,500', status: 'PENDIENTE', progress: 10, team: 'SQUAD ETA', deadline: '2026-07-25', members: 3, priority: 'MEDIA' },
    { id: 8, name: 'BLOCKCHAIN WALLET', client: 'CRYPTOX', budget: '$35,000', status: 'EN PROGRESO', progress: 20, team: 'SQUAD THETA', deadline: '2026-08-15', members: 8, priority: 'CRITICA' }
]);

const projectStats = ref({
    totalBudget: '$124,500',
    activeTeams: 8,
    completedProjects: 18,
    pendingMilestones: 12,
    avgCompletionTime: '45 DIAS'
});

const recentMilestones = ref([
    { id: 1, project: 'E-COMMERCE PLATFORM', milestone: 'FRONTEND COMPLETADO', date: '2026-05-28', status: 'COMPLETADO' },
    { id: 2, project: 'MOBILE APP', milestone: 'TESTING FINAL', date: '2026-05-20', status: 'COMPLETADO' },
    { id: 3, project: 'DASHBOARD ANALYTICS', milestone: 'DISEÑO UI/UX', date: '2026-06-05', status: 'EN PROGRESO' },
    { id: 4, project: 'PAYMENT GATEWAY', milestone: 'INTEGRACION API', date: '2026-06-08', status: 'PENDIENTE' },
    { id: 5, project: 'CRM SYSTEM', milestone: 'BASE DE DATOS', date: '2026-06-15', status: 'PENDIENTE' }
]);

const recentActivities = ref([
    { id: 1, action: 'NUEVO PROYECTO CREADO', project: 'BLOCKCHAIN WALLET', user: 'ADMIN', time: 'HACE 2 HORAS' },
    { id: 2, action: 'PROYECTO COMPLETADO', project: 'MOBILE APP', user: 'ADMIN', time: 'HACE 1 DIA' },
    { id: 3, action: 'USUARIO REGISTRADO', project: '-', user: 'CARLOS M.', time: 'HACE 3 DIAS' },
    { id: 4, action: 'SQUAD ASIGNADO', project: 'E-COMMERCE PLATFORM', user: 'ADMIN', time: 'HACE 5 DIAS' },
    { id: 5, action: 'HITO COMPLETADO', project: 'PAYMENT GATEWAY', user: 'SQUAD ZETA', time: 'HACE 6 DIAS' },
    { id: 6, action: 'PRESUPUESTO APROBADO', project: 'CRM SYSTEM', user: 'FINANZAS', time: 'HACE 1 SEMANA' }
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

// ========== LIFECYCLE HOOKS ==========
onMounted(() => {
    initParticles();
    gsap.fromTo('.brutal-card', 
        { opacity: 0, y: 30 },
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.1, ease: 'power2.out' }
    );
});

onUnmounted(() => {
    if (animationId) cancelAnimationFrame(animationId);
});
</script>

<template>
    <div class="min-h-screen bg-gray-950 relative overflow-hidden">
        <Head title="Admin Dashboard - Guayaba" />

        <!-- Canvas de partículas -->
        <canvas ref="canvasRef" class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 opacity-50"></canvas>

        <!-- HEADER con botones visibles -->
        <header class="relative z-10 bg-gray-900/80 backdrop-blur-md border-b-2 border-green-500">
            <div class="flex justify-between items-center px-8 py-4">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-green-500 flex items-center justify-center border-2 border-green-500">
                        <span class="text-black font-black text-xl">G</span>
                    </div>
                    <h1 class="text-white font-black text-2xl tracking-tighter">GUAYABA ADMIN</h1>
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

                                        <!-- Cuadro rojo AD -->
                    <div class="w-10 h-10 bg-red-500 flex items-center justify-center border-2 border-red-500">
                        <span class="text-black font-black">AD</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- LAYOUT PRINCIPAL -->
        <div class="flex relative z-10">
            <!-- SIDEBAR COLLAPSABLE -->
            <aside :class="[
                'border-r-2 border-green-500/50 min-h-screen bg-gray-900/50 backdrop-blur-sm transition-all duration-300',
                sidebarCollapsed ? 'w-20' : 'w-56'
            ]">
                <!-- Botón colapsar -->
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
                            <h1 class="text-white font-black text-4xl tracking-tighter">PANEL DE ADMINISTRACION</h1>
                            <p class="text-gray-500 font-mono mt-2">BIENVENIDO DE VUELTA, ADMINISTRADOR</p>
                        </div>

                        <!-- STATS CARDS -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            <div v-for="(stat, idx) in stats" :key="idx" class="brutal-card bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5 hover:border-green-500 transition-all duration-300 group">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-gray-500 text-xs font-mono group-hover:text-green-500">{{ stat.label }}</p>
                                        <p class="text-white text-4xl font-black mt-1">{{ stat.value }}</p>
                                        <span class="text-green-500 text-xs font-mono mt-1 inline-block">{{ stat.change }}</span>
                                    </div>
                                    <div class="w-12 h-12 border-2 border-gray-700 flex items-center justify-center group-hover:border-green-500 group-hover:bg-green-500/10">
                                        <svg class="w-6 h-6 text-gray-400 group-hover:text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="stat.icon" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ESTADISTICAS ADICIONALES -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4">
                                <p class="text-gray-500 text-xs font-mono">PRESUPUESTO TOTAL</p>
                                <p class="text-white text-2xl font-black mt-1">{{ projectStats.totalBudget }}</p>
                            </div>
                            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4">
                                <p class="text-gray-500 text-xs font-mono">EQUIPOS ACTIVOS</p>
                                <p class="text-white text-2xl font-black mt-1">{{ projectStats.activeTeams }}</p>
                            </div>
                            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4">
                                <p class="text-gray-500 text-xs font-mono">PROYECTOS COMPLETADOS</p>
                                <p class="text-white text-2xl font-black mt-1">{{ projectStats.completedProjects }}</p>
                            </div>
                            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4">
                                <p class="text-gray-500 text-xs font-mono">HITOS PENDIENTES</p>
                                <p class="text-white text-2xl font-black mt-1">{{ projectStats.pendingMilestones }}</p>
                            </div>
                        </div>

                        <!-- PROYECTOS RECIENTES -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
                                <div class="border-b-2 border-gray-700 p-4">
                                    <h2 class="text-white font-black text-xl tracking-tighter">PROYECTOS RECIENTES</h2>
                                </div>
                                <div class="p-4 space-y-3">
                                    <div v-for="project in allProjects.slice(0, 4)" :key="project.id" class="border border-gray-800 p-3 hover:border-green-500 transition">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="text-white font-bold">{{ project.name }}</p>
                                                <p class="text-gray-500 text-xs font-mono mt-1">{{ project.client }} • {{ project.team }}</p>
                                            </div>
                                            <div class="text-right">
                                                <span :class="[
                                                    'text-xs px-2 py-1 font-mono border',
                                                    project.status === 'COMPLETADO' ? 'border-green-500 text-green-500' :
                                                    project.status === 'EN PROGRESO' ? 'border-yellow-500 text-yellow-500' :
                                                    'border-red-500 text-red-500'
                                                ]">{{ project.status }}</span>
                                                <p class="text-gray-500 text-xs mt-1">{{ project.progress }}%</p>
                                            </div>
                                        </div>
                                        <div class="mt-2 flex justify-between text-xs text-gray-600 font-mono">
                                            <span>MIEMBROS: {{ project.members }}</span>
                                            <span>PRIORIDAD: {{ project.priority }}</span>
                                            <span>VENCE: {{ project.deadline }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
                                <div class="border-b-2 border-gray-700 p-4">
                                    <h2 class="text-white font-black text-xl tracking-tighter">ACTIVIDAD RECIENTE</h2>
                                </div>
                                <div class="p-4 space-y-3">
                                    <div v-for="activity in recentActivities" :key="activity.id" class="border border-gray-800 p-3 hover:border-green-500 transition">
                                        <div class="flex items-start gap-3">
                                            <div class="w-2 h-2 mt-1 bg-green-500"></div>
                                            <div>
                                                <p class="text-sm text-white font-mono">{{ activity.action }} <span class="text-red-500">{{ activity.project }}</span></p>
                                                <p class="text-xs text-gray-600 font-mono mt-1">{{ activity.user }} • {{ activity.time }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- HITOS RECIENTES -->
                        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 mb-8">
                            <div class="border-b-2 border-gray-700 p-4">
                                <h2 class="text-white font-black text-xl tracking-tighter">HITOS RECIENTES</h2>
                            </div>
                            <div class="p-4 space-y-3">
                                <div v-for="milestone in recentMilestones" :key="milestone.id" class="border border-gray-800 p-3 hover:border-green-500 transition">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="text-white font-bold">{{ milestone.project }}</p>
                                            <p class="text-gray-500 text-xs font-mono mt-1">{{ milestone.milestone }}</p>
                                        </div>
                                        <div class="text-right">
                                            <span :class="[
                                                'text-xs px-2 py-1 font-mono border',
                                                milestone.status === 'COMPLETADO' ? 'border-green-500 text-green-500' :
                                                milestone.status === 'EN PROGRESO' ? 'border-yellow-500 text-yellow-500' :
                                                'border-red-500 text-red-500'
                                            ]">{{ milestone.status }}</span>
                                            <p class="text-gray-500 text-xs mt-1">{{ milestone.date }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ==================== SECCION PROYECTOS ==================== -->
                    <div v-else-if="activeSection === 'projects'">
                        <div class="mb-8 border-l-4 border-green-500 pl-4">
                            <h1 class="text-white font-black text-4xl tracking-tighter">GESTION DE PROYECTOS</h1>
                            <p class="text-gray-500 font-mono mt-2">ADMINISTRA TODOS LOS PROYECTOS DE LA PLATAFORMA</p>
                        </div>

                        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
                            <div class="overflow-x-auto p-4">
                                <table class="w-full border-collapse">
                                    <thead>
                                        <tr class="border-b-2 border-gray-700">
                                            <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">ID</th>
                                            <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">PROYECTO</th>
                                            <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">CLIENTE</th>
                                            <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">EQUIPO</th>
                                            <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">MIEMBROS</th>
                                            <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">PRESUPUESTO</th>
                                            <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">FECHA LIMITE</th>
                                            <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">ESTADO</th>
                                            <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">PROGRESO</th>
                                            <th class="text-left py-3 px-4 text-gray-400 font-mono text-xs">PRIORIDAD</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="project in allProjects" :key="project.id" class="border-b border-gray-800 hover:bg-gray-800/30 transition">
                                            <td class="py-3 px-4 text-gray-500 font-mono">#{{ project.id }}</td>
                                            <td class="py-3 px-4 text-white font-bold">{{ project.name }}</td>
                                            <td class="py-3 px-4 text-gray-400">{{ project.client }}</td>
                                            <td class="py-3 px-4 text-gray-400">{{ project.team }}</td>
                                            <td class="py-3 px-4 text-gray-400">{{ project.members }}</td>
                                            <td class="py-3 px-4 text-white font-bold">{{ project.budget }}</td>
                                            <td class="py-3 px-4 text-gray-500 font-mono">{{ project.deadline }}</td>
                                            <td class="py-3 px-4">
                                                <span :class="[
                                                    'text-xs px-2 py-1 font-mono border',
                                                    project.status === 'COMPLETADO' ? 'border-green-500 text-green-500' :
                                                    project.status === 'EN PROGRESO' ? 'border-yellow-500 text-yellow-500' :
                                                    'border-red-500 text-red-500'
                                                ]">{{ project.status }}</span>
                                            </td>
                                            <td class="py-3 px-4">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-20 h-2 bg-gray-800">
                                                        <div class="h-full bg-green-500" :style="{ width: project.progress + '%' }"></div>
                                                    </div>
                                                    <span class="text-gray-500 text-xs">{{ project.progress }}%</span>
                                                </div>
                                            </td>
                                            <td class="py-3 px-4">
                                                <span :class="[
                                                    'text-xs px-2 py-1 font-mono',
                                                    project.priority === 'CRITICA' ? 'text-red-500' :
                                                    project.priority === 'ALTA' ? 'text-orange-500' :
                                                    project.priority === 'MEDIA' ? 'text-yellow-500' :
                                                    'text-green-500'
                                                ]">{{ project.priority }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- ==================== SECCION SOPORTE IA ==================== -->
                    <div v-else-if="activeSection === 'support'">
                        <div class="mb-8 border-l-4 border-green-500 pl-4">
                            <h1 class="text-white font-black text-4xl tracking-tighter">ASISTENTE IA</h1>
                            <p class="text-gray-500 font-mono mt-2">SOPORTE INTELIGENTE 24/7</p>
                        </div>

                        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
                            <div class="flex flex-col h-[500px]">
                                <div class="flex-1 overflow-y-auto mb-4 space-y-3 border border-gray-800 p-4">
                                    <div class="flex justify-start">
                                        <div class="border-2 border-green-500 p-3 max-w-xs bg-gray-900/80">
                                            <p class="text-green-500 text-sm font-mono">HOLA. SOY EL ASISTENTE IA DE GUAYABA. ¿EN QUE PUEDO AYUDARTE?</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-start">
                                        <div class="border-2 border-red-500 p-3 max-w-xs bg-gray-900/80">
                                            <p class="text-red-500 text-sm font-mono">PUEDO AYUDARTE A:</p>
                                            <ul class="text-gray-400 text-sm mt-2 space-y-1">
                                                <li>VER CONTRATOS FIRMADOS</li>
                                                <li>GENERAR REPORTES</li>
                                                <li>GESTIONAR USUARIOS</li>
                                                <li>CONFIGURACION DEL SISTEMA</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <input type="text" placeholder="ESCRIBE TU PREGUNTA..." class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500">
                                    <button class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition">ENVIAR</button>
                                </div>
                                <div class="flex gap-4 mt-4">
                                    <button class="text-green-500 text-sm font-mono hover:text-white border border-green-500 px-3 py-1 hover:bg-green-500/10">VER CONTRATO</button>
                                    <button class="text-green-500 text-sm font-mono hover:text-white border border-green-500 px-3 py-1 hover:bg-green-500/10">REPORTES</button>
                                    <button class="text-green-500 text-sm font-mono hover:text-white border border-green-500 px-3 py-1 hover:bg-green-500/10">AYUDA</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ==================== SECCION CHAT ==================== -->
                    <div v-else-if="activeSection === 'chat'">
                        <div class="mb-8 border-l-4 border-green-500 pl-4">
                            <h1 class="text-white font-black text-4xl tracking-tighter">CHAT GENERAL</h1>
                            <p class="text-gray-500 font-mono mt-2">COMUNICACION CON EQUIPOS Y CLIENTES</p>
                        </div>

                        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
                            <div class="flex flex-col h-[500px]">
                                <div class="flex-1 overflow-y-auto mb-4 space-y-3 border border-gray-800 p-4">
                                    <div class="flex justify-start">
                                        <div class="border border-gray-700 p-3 max-w-xs bg-gray-900/80">
                                            <p class="text-xs text-gray-500 font-mono mb-1">SISTEMA - HOY 09:30</p>
                                            <p class="text-gray-300 text-sm">BIENVENIDO AL CHAT DE GUAYABA</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-end">
                                        <div class="border-2 border-green-500 p-3 max-w-xs bg-gray-900/80">
                                            <p class="text-xs text-green-500 font-mono mb-1">TU - HOY 09:32</p>
                                            <p class="text-white text-sm">HOLA. ¿COMO VA EL PROGRESO DEL PROYECTO?</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-start">
                                        <div class="border border-gray-700 p-3 max-w-xs bg-gray-900/80">
                                            <p class="text-xs text-gray-500 font-mono mb-1">SOPORTE - HOY 09:33</p>
                                            <p class="text-gray-300 text-sm">TODO BIEN. EL PROYECTO E-COMMERCE VA AL 65% DE PROGRESO.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <input type="text" placeholder="ESCRIBE UN MENSAJE..." class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500">
                                    <button class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition">ENVIAR</button>
                                </div>
                                <div class="flex gap-4 mt-4 text-xs text-gray-600 font-mono justify-center">
                                    <span>● 3 CONECTADOS</span>
                                    <span>● ULTIMA ACTIVIDAD HACE 2 MIN</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</template>

<style scoped>
.brutal-card {
    transition: all 0.3s ease;
}

.brutal-card:hover {
    transform: translateY(-4px);
}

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