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
    { label: 'PROYECTOS ACTIVOS', value: '4', change: '+2', icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' },
    { label: 'COMPLETADOS', value: '3', change: '+1', icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' },
    { label: 'PRESUPUESTO INVERTIDO', value: '$45.5K', change: '+23%', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z' }
]);

const projects = ref([
    { id: 1, name: 'E-COMMERCE PLATFORM', squad: 'SQUAD ALPHA', budget: '$12,500', progress: 65, nextMilestone: 'FRONTEND - SEMANA 2', dueDate: '2026-06-15', status: 'EN PROGRESO', priority: 'ALTA' },
    { id: 2, name: 'MOBILE APP', squad: 'SQUAD BETA', budget: '$8,200', progress: 40, nextMilestone: 'BACKEND API', dueDate: '2026-06-30', status: 'EN PROGRESO', priority: 'MEDIA' },
    { id: 3, name: 'DASHBOARD ANALYTICS', squad: 'SQUAD GAMMA', budget: '$15,000', progress: 20, nextMilestone: 'DISENO UI/UX', dueDate: '2026-07-15', status: 'EN PROGRESO', priority: 'ALTA' },
    { id: 4, name: 'PAYMENT GATEWAY', squad: 'SQUAD ZETA', budget: '$9,800', progress: 75, nextMilestone: 'INTEGRACION API', dueDate: '2026-06-10', status: 'EN PROGRESO', priority: 'CRITICA' }
]);

const completedProjects = ref([
    { id: 5, name: 'LANDING PAGE', squad: 'SQUAD DELTA', budget: '$3,500', completedDate: '2026-04-15', rating: 5 },
    { id: 6, name: 'CRM INTEGRATION', squad: 'SQUAD ALPHA', budget: '$7,200', completedDate: '2026-03-10', rating: 4.8 },
    { id: 7, name: 'ANALYTICS DASHBOARD', squad: 'SQUAD GAMMA', budget: '$9,800', completedDate: '2026-02-20', rating: 5 }
]);

const invoices = ref([
    { id: 'INV-001', project: 'E-COMMERCE PLATFORM', amount: '$6,250', date: '2026-05-15', status: 'PAGADO' },
    { id: 'INV-002', project: 'MOBILE APP', amount: '$4,100', date: '2026-05-01', status: 'PAGADO' },
    { id: 'INV-003', project: 'E-COMMERCE PLATFORM', amount: '$6,250', date: '2026-06-01', status: 'PENDIENTE' },
    { id: 'INV-004', project: 'PAYMENT GATEWAY', amount: '$4,900', date: '2026-06-05', status: 'PENDIENTE' }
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
});

onUnmounted(() => {
    if (animationId) cancelAnimationFrame(animationId);
});
</script>

<template>
    <div class="min-h-screen bg-gray-950 relative overflow-hidden">
        <Head title="Cliente Dashboard - Guayaba" />

        <!-- Canvas de partículas -->
        <canvas ref="canvasRef" class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 opacity-50"></canvas>

        <!-- HEADER con botones visibles -->
        <header class="relative z-10 bg-gray-900/80 backdrop-blur-md border-b-2 border-green-500">
            <div class="flex justify-between items-center px-8 py-4">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-green-500 flex items-center justify-center border-2 border-green-500">
                        <span class="text-black font-black text-xl">G</span>
                    </div>
                    <h1 class="text-white font-black text-2xl tracking-tighter">GUAYABA CLIENTE</h1>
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

                                        <!-- Cuadro rojo CL -->
                    <div class="w-10 h-10 bg-red-500 flex items-center justify-center border-2 border-red-500">
                        <span class="text-black font-black">CL</span>
                    </div>

                </div>
            </div>
        </header>

        <!-- LAYOUT PRINCIPAL -->
        <div class="flex relative z-10">
            <!-- SIDEBAR COLLAPSABLE -->
            <aside :class="[
                'border-r-2 border-green-500/50 min-h-screen bg-gray-900/50 backdrop-blur-sm transition-all duration-300',
                sidebarCollapsed ? 'w-20' : 'w-55'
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
                            <h1 class="text-white font-black text-4xl tracking-tighter">MIS PROYECTOS</h1>
                            <p class="text-gray-500 font-mono mt-2">SEGUIMIENTO Y GESTION DE TUS PROYECTOS ACTIVOS</p>
                        </div>

                        <!-- STATS CARDS -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div v-for="(stat, idx) in stats" :key="idx" class="stat-card bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-5 hover:border-green-500 transition-all duration-300 group">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-gray-500 text-xs font-mono group-hover:text-green-500">{{ stat.label }}</p>
                                        <p class="text-white text-3xl font-black mt-1">{{ stat.value }}</p>
                                        <span class="text-green-500 text-xs font-mono mt-1 inline-block">{{ stat.change }}</span>
                                    </div>
                                    <div class="w-12 h-12 border-2 border-gray-700 flex items-center justify-center group-hover:border-green-500">
                                        <svg class="w-6 h-6 text-gray-400 group-hover:text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="stat.icon" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- RESUMEN PROYECTOS -->

                        <div class="bg-gray-900/60 mb-6 backdrop-blur-sm border-2 border-gray-700">
                            <div class="border-b-2 border-gray-700 p-4">
                                <h2 class="text-white font-black text-xl tracking-tighter">PROYECTOS ACTIVOS</h2>
                            </div>
                            <div class="overflow-x-auto p-4">
                                <table class="w-full border-collapse">
                                    <thead>
                                        <tr class="border-b-2 border-gray-700">
                                            <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">PROYECTO</th>
                                            <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">EQUIPO</th>
                                            <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">PRESUPUESTO</th>
                                            <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">PROGRESO</th>
                                            <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">PROXIMO HITO</th>
                                            <th class="text-left py-3 px-4 text-gray-500 font-mono text-xs">PRIORIDAD</th>
                                          </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="project in projects" :key="project.id" class="border-b border-gray-800 hover:bg-gray-800/30 transition">
                                            <td class="py-3 px-4 text-white font-bold">{{ project.name }}</td>
                                            <td class="py-3 px-4 text-gray-400">{{ project.squad }}</td>
                                            <td class="py-3 px-4 text-white font-bold">{{ project.budget }}</td>
                                            <td class="py-3 px-4">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-20 h-2 bg-gray-800">
                                                        <div class="h-full bg-green-500" :style="{ width: project.progress + '%' }"></div>
                                                    </div>
                                                    <span class="text-xs text-gray-500">{{ project.progress }}%</span>
                                                </div>
                                            </td>
                                            <td class="py-3 px-4 text-sm text-gray-400">{{ project.nextMilestone }}</td>
                                            <td class="py-3 px-4">
                                                <span :class="['text-xs px-2 py-1 border', project.priority === 'CRITICA' ? 'border-red-500 text-red-500' : project.priority === 'ALTA' ? 'border-orange-500 text-orange-500' : 'border-yellow-500 text-yellow-500']">
                                                    {{ project.priority }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- PROYECTOS COMPLETADOS Y FACTURAS -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
                                <div class="border-b-2 border-gray-700 p-4">
                                    <h2 class="text-white font-black text-xl tracking-tighter">PROYECTOS COMPLETADOS</h2>
                                </div>
                                <div class="p-4 space-y-3">
                                    <div v-for="project in completedProjects" :key="project.id" class="border border-gray-800 p-3 hover:border-green-500 transition">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-bold text-white">{{ project.name }}</p>
                                                <p class="text-xs text-gray-500 font-mono">{{ project.squad }} • {{ project.completedDate }}</p>
                                            </div>
                                            <div class="flex gap-1 text-yellow-500">
                                                <span v-for="star in 5" :key="star">★</span>
                                                <span class="text-xs text-gray-500 ml-2">{{ project.rating }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700">
                                <div class="border-b-2 border-gray-700 p-4">
                                    <h2 class="text-white font-black text-xl tracking-tighter">FACTURAS RECIENTES</h2>
                                </div>
                                <div class="p-4 space-y-3">
                                    <div v-for="invoice in invoices" :key="invoice.id" class="border border-gray-800 p-3 hover:border-green-500 transition">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="font-bold text-white">{{ invoice.project }}</p>
                                                <p class="text-xs text-gray-500 font-mono">{{ invoice.id }} • {{ invoice.date }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-bold text-white">{{ invoice.amount }}</p>
                                                <span :class="['text-xs px-2 py-0.5 border', invoice.status === 'PAGADO' ? 'border-green-500 text-green-500' : 'border-yellow-500 text-yellow-500']">{{ invoice.status }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ==================== SECCION PROYECTOS ==================== -->
                    <div v-else-if="activeSection === 'projects'">
                        <div class="mb-8 border-l-4 border-green-500 pl-4">
                            <h1 class="text-white font-black text-4xl tracking-tighter">DETALLE DE PROYECTOS</h1>
                            <p class="text-gray-500 font-mono mt-2">INFORMACION DETALLADA DE TUS PROYECTOS</p>
                        </div>

                        <!-- PROYECTOS ACTIVOS -->
                        <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 mb-8">
                            <div class="p-4 space-y-4">
                                <div v-for="project in projects" :key="project.id" class="border border-gray-800 p-4 hover:border-green-500 transition">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <h3 class="text-lg font-bold text-white">{{ project.name }}</h3>
                                            <p class="text-sm text-gray-500 font-mono">{{ project.squad }} | VENCE: {{ project.dueDate }} | PRIORIDAD: <span :class="project.priority === 'CRITICA' ? 'text-red-500' : project.priority === 'ALTA' ? 'text-orange-500' : 'text-yellow-500'">{{ project.priority }}</span></p>
                                        </div>
                                        <span class="text-sm font-bold text-white bg-gray-800 px-3 py-1 border border-gray-700">{{ project.budget }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <div class="flex justify-between text-sm text-gray-400 font-mono mb-1">
                                            <span>PROGRESO</span>
                                            <span class="text-green-500">{{ project.progress }}%</span>
                                        </div>
                                        <div class="w-full h-2 bg-gray-800">
                                            <div class="h-full bg-green-500" :style="{ width: project.progress + '%' }"></div>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <p class="text-sm text-gray-500 font-mono">PROXIMO HITO: {{ project.nextMilestone }}</p>
                                        <button class="text-sm text-green-500 hover:text-green-400">VER DETALLES →</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ==================== SECCION SOPORTE IA ==================== -->
                    <div v-else-if="activeSection === 'support'" class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-green-500 flex items-center justify-center">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-black text-white">ASISTENTE IA</h2>
                                <p class="text-sm text-gray-500 font-mono">SOPORTE INTELIGENTE PARA TUS PROYECTOS</p>
                            </div>
                        </div>
                        <div class="flex flex-col h-[500px]">
                            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border border-gray-800 p-4">
                                <div class="flex justify-start">
                                    <div class="border-2 border-green-500 p-3 max-w-xs bg-gray-900/80">
                                        <p class="text-green-500 text-sm font-mono">HOLA. SOY TU ASISTENTE. ¿EN QUE PUEDO AYUDARTE?</p>
                                    </div>
                                </div>
                                <div class="flex justify-start">
                                    <div class="border-2 border-red-500 p-3 max-w-xs bg-gray-900/80">
                                        <p class="text-red-500 text-sm font-mono">PUEDO AYUDARTE A:</p>
                                        <ul class="text-gray-400 text-sm mt-2 space-y-1">
                                            <li>VER CONTRATOS FIRMADOS</li>
                                            <li>VER ESTADO DE TUS PAGOS</li>
                                            <li>CONTACTAR CON TU SQUAD</li>
                                            <li>SOLICITAR CAMBIOS</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" placeholder="ESCRIBE TU PREGUNTA..." class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500">
                                <button class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition">ENVIAR</button>
                            </div>
                            <div class="flex gap-4 mt-4">
                                <button class="text-green-500 text-sm font-mono border border-green-500 px-3 py-1 hover:bg-green-500/10">VER CONTRATO</button>
                                <button class="text-green-500 text-sm font-mono border border-green-500 px-3 py-1 hover:bg-green-500/10">SOPORTE</button>
                                <button class="text-green-500 text-sm font-mono border border-green-500 px-3 py-1 hover:bg-green-500/10">FAQ</button>
                            </div>
                        </div>
                    </div>

                    <!-- ==================== SECCION CHAT ==================== -->
                    <div v-else-if="activeSection === 'chat'" class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-green-500 flex items-center justify-center">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-black text-white">CHAT CON TU SQUAD</h2>
                                <p class="text-sm text-gray-500 font-mono">COMUNICACION DIRECTA CON EL EQUIPO DE DESARROLLO</p>
                            </div>
                        </div>
                        <div class="flex flex-col h-[500px]">
                            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border border-gray-800 p-4">
                                <div class="flex justify-start">
                                    <div class="border border-gray-700 p-3 max-w-xs">
                                        <p class="text-xs text-gray-500 font-mono mb-1">SQUAD ALPHA - HOY 09:30</p>
                                        <p class="text-gray-300 text-sm">EL PROYECTO E-COMMERCE VA AL 65% DE PROGRESO.</p>
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <div class="border-2 border-green-500 p-3 max-w-xs">
                                        <p class="text-xs text-green-500 font-mono mb-1">TU - HOY 09:32</p>
                                        <p class="text-white text-sm">EXCELENTE. CUANDO ESTIMAN TENER EL FRONTEND LISTO?</p>
                                    </div>
                                </div>
                                <div class="flex justify-start">
                                    <div class="border border-gray-700 p-3 max-w-xs">
                                        <p class="text-xs text-gray-500 font-mono mb-1">SQUAD ALPHA - HOY 09:33</p>
                                        <p class="text-gray-300 text-sm">PARA EL 15 DE JUNIO.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" placeholder="ESCRIBE UN MENSAJE..." class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500">
                                <button class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition">ENVIAR</button>
                            </div>
                            <div class="flex gap-4 mt-4 text-xs text-gray-600 font-mono justify-center">
                                <span>● SQUAD ALPHA CONECTADO</span>
                                <span>● ULTIMA RESPUESTA HACE 2 MIN</span>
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