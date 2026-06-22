<script setup>

import { ref, onMounted, onUnmounted, computed } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';

// ========== DATOS DEL USUARIO Y ROL ==========
const page = usePage();

// ========== DATOS DEL USUARIO Y ROL ==========
const userRole = computed(() => page.props.auth.user.role_id);
const userName = computed(() => page.props.auth.user.name);

// ========== NOTIFICACIONES ==========
const showNotifications = ref(false);
// Esto toma las notificaciones que inyectamos en el HandleInertiaRequests.php
const notifications = computed(() => page.props.notifications || []);
const unreadCount = computed(() => notifications.value.filter(n => !n.read_at).length);
// Marca las notificaciones como leídas
const markAllAsRead = () => {
    router.post(route('notifications.markAllRead'), {}, {
        preserveScroll: true,
    });
};

// Título superior dinámico
const roleTitle = computed(() => {
    if (userRole.value === 1) return 'GUAYABA ADMIN';
    if (userRole.value === 2) return 'GUAYABA CLIENTE';
    return 'GUAYABA DEVELOPER';
});

// Acrónimo del recuadro rojo
const roleAcronym = computed(() => {
    if (userRole.value === 1) return 'AD';
    if (userRole.value === 2) return 'CL';
    return 'DV';
});

// ========== MENÚ DINÁMICO POR ROL ==========
const menuOptions = computed(() => {
    // Definimos el item de notificaciones como variable para no repetir código
    const notificationsItem = { 
        id: 'notifications', 
        name: 'NOTIFICACIONES', 
        route: 'notifications.index', 
        icon: 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9' 
    };

    // Menú para DEVELOPER / SQUAD (Rol 3)
    if (userRole.value === 3) {
        return [
            { id: 'Dashboard', name: 'PRINCIPAL', route: 'dev.dashboard', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
            { id: 'projects', name: 'PROYECTOS', route: 'dev.projects', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
            { id: 'marketplace', name: 'MARKETPLACE', route: 'dev.marketplace', icon: 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 1.5M17 13l1.5 1.5M9 21h6M12 18v3M6 21h12' },
            { 
                id: 'notifications', 
                name: 'NOTIFICACIONES', 
                route: 'notifications.index', 
                icon: 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9' 
            },
            { id: 'support', name: 'SOPORTE IA', route: 'dev.support', icon: 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z' },
            { id: 'chat', name: 'CHAT', route: 'dev.chat', icon: 'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z' }
        ];
    }
    
    // Menú para CLIENTE (Rol 2)
    else if (userRole.value === 2) {
        return [
            { id: 'dashboard', name: 'PRINCIPAL', route: 'client.dashboard', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
            { id: 'projects', name: 'PROYECTOS', route: 'client.projects', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
            { id: 'marketplace', name: 'MARKETPLACE', route: 'client.marketplace', icon: 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 1.5M17 13l1.5 1.5M9 21h6M12 18v3M6 21h12' },
            { 
                id: 'notifications', 
                name: 'NOTIFICACIONES', 
                route: 'notifications.index', 
                icon: 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9' 
            },
            { id: 'support', name: 'SOPORTE IA', route: 'client.support', icon: 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z' },
            { id: 'chat', name: 'CHAT', route: 'client.chat', icon: 'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z' }
        ];
    }
    // Menú para ADMIN (Rol 1)
    else if (userRole.value === 1) {
        return [
            { id: 'dashboard', name: 'PRINCIPAL', route: 'admin.dashboard', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
            { id: 'users', name: 'USUARIOS', route: 'admin.users', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z' },
            { id: 'squads', name: 'SQUADS', route: 'admin.squads', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z' },
            { id: 'projects', name: 'PROYECTOS', route: 'admin.projects', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
            { 
                id: 'notifications', 
                name: 'NOTIFICACIONES', 
                route: 'notifications.index', 
                icon: 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9' 
            },
            { id: 'support', name: 'SOPORTE IA', route: 'admin.support', icon: 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z' },
            { id: 'chat', name: 'CHAT', route: 'admin.chat', icon: 'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z' }
        ];
    }
});

// Función auxiliar para saber si un item del menú está activo
// Verifica si el nombre del componente actual de Inertia incluye la ruta del item
const isRouteActive = (routeName) => {
    // Si la ruta es '#' (aún no creada), no la marcamos
    if (routeName === '#') return false; 
    
    // Obtenemos el nombre base. Ej: 'dev.dashboard' -> 'Dashboard'
    const viewName = routeName.split('.').pop().toLowerCase();
    const currentComponent = page.component.toLowerCase();
    
    return currentComponent.includes(viewName);
};

// ========== SIDEBAR COLLAPSE ===========
const sidebarCollapsed = ref(false);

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
});

onUnmounted(() => {
    if (animationId) cancelAnimationFrame(animationId);
});
</script>

<template>
    <div class="min-h-screen bg-gray-950 relative overflow-hidden font-sans">
        <canvas ref="canvasRef" class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 opacity-50"></canvas>

            <header class="relative z-50 bg-gray-900/80 backdrop-blur-md border-b-2 border-green-500">
                 <div class="flex justify-between items-center px-8 py-4">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-green-500 flex items-center justify-center border-2 border-green-500">
                            <span class="text-black font-black text-xl">G</span>
                        </div>
                        <h1 class="text-white font-black text-2xl tracking-tighter">{{ roleTitle }}</h1>
                    </div>

                    <div class="flex items-center gap-3">

                                                <!-- CONTENEDOR DE NOTIFICACIONES -->
                        <div class="relative">
                            <button 
                                @click="showNotifications = !showNotifications" 
                                class="relative p-2 text-slate-400 hover:text-green-500 transition-colors rounded-lg border border-gray-800 hover:border-green-500/50"
                            >
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <span v-if="unreadCount > 0" class="absolute top-1 right-1 flex items-center justify-center w-4 h-4 text-[9px] font-black text-black bg-green-500 rounded-full border-2 border-gray-900">
                                    {{ unreadCount }}
                                </span>
                            </button>

                           <div v-if="showNotifications" class="absolute right-0 mt-3 w-80 bg-white border-2 border-slate-200 shadow-2xl z-50 overflow-hidden rounded-none"></div>

                               <transition
                                    enter-active-class="transition ease-out duration-200"
                                    enter-from-class="opacity-0 translate-y-2"
                                    enter-to-class="opacity-100 translate-y-0"
                                    leave-active-class="transition ease-in duration-150"
                                    leave-from-class="opacity-100"
                                    leave-to-class="opacity-0 translate-y-2"
                                >
                                    <div v-if="showNotifications" class="absolute right-0 mt-3 w-80 bg-white border-2 border-slate-200 shadow-2xl z-50 overflow-hidden rounded-lg">
                                        <div class="bg-slate-50 p-4 border-b-2 border-slate-100 flex justify-between items-center">
                                            <h3 class="font-black text-slate-900 text-xs tracking-widest uppercase">Notificaciones</h3>
                                            <button @click="markAllAsRead" class="text-[9px] font-bold text-[#E85D75] hover:text-[#D94F6A] uppercase tracking-widest transition-colors">
                                                Marcar leídas
                                            </button>
                                        </div>
                                        
                                        <div class="max-h-[300px] overflow-y-auto">
                                            <Link 
                                                v-for="notif in notifications" 
                                                :key="notif.id" 
                                                :href="route('notifications.index')" 
                                                class="block p-4 border-b border-slate-100 hover:bg-slate-50 transition-colors"
                                                :class="!notif.read_at ? 'bg-rose-50/50' : 'bg-white'"
                                                @click="showNotifications = false"
                                            >
                                                <p class="text-[11px] font-black text-slate-900 uppercase tracking-tight mb-1">
                                                    {{ notif.data?.title || 'Aviso' }}
                                                </p>
                                                <p class="text-[11px] text-slate-500 font-mono">
                                                    {{ notif.data?.message }}
                                                </p>
                                            </Link>
                                            
                                            <div v-if="notifications.length === 0" class="p-6 text-center text-slate-400 text-xs font-mono">
                                                Sin notificaciones nuevas.
                                            </div>
                                        </div>

                                        <div class="p-3 bg-slate-50 text-center border-t-2 border-slate-100">
                                            <Link :href="route('notifications.index')" class="text-[10px] font-black text-[#2D6A4F] uppercase tracking-widest hover:text-[#1b4332] transition-colors block w-full py-1" @click="showNotifications = false">
                                                Ver todas →
                                            </Link>
                                        </div>
                                    </div>
                                </transition>
                            </div>
                                <Link 
                                    :href="route('profile.edit')" 
                                    class="flex items-center gap-2 px-4 py-2 text-sm text-gray-300 hover:bg-green-500/10 hover:text-green-500 border border-gray-700 rounded-lg transition-all duration-200"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="font-mono uppercase">{{ userName }}</span>
                                </Link>

                                <button 
                                    @click="logout"
                                    class="flex items-center gap-2 px-4 py-2 text-sm text-gray-300 hover:bg-red-500/10 hover:text-red-500 border border-gray-700 rounded-lg transition-all duration-200 cursor-pointer"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span class="font-mono">SALIR</span>
                                </button>

                                <div class="w-10 h-10 bg-red-500 flex items-center justify-center border-2 border-red-500">
                                    <span class="text-black font-black">{{ roleAcronym }}</span>
                            </div>
                        </div>
                </div>
            </header>

        <div class="flex relative z-10">
            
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
                    <component
                        :is="item.route === '#' ? 'button' : Link"
                        v-for="item in menuOptions" 
                        :key="item.id"
                        :href="item.route !== '#' ? route(item.route) : null"
                        :class="[
                            'w-full cursor-pointer transition-all duration-200 flex items-center gap-3 py-3',
                            isRouteActive(item.route) ? 'border-l-4 border-green-500 bg-green-500/10' : 'hover:border-l-4 hover:border-green-500/50',
                            sidebarCollapsed ? 'justify-center px-2' : 'px-4'
                        ]"
                    >
                        <svg class="w-5 h-5" :class="isRouteActive(item.route) ? 'text-green-500' : 'text-gray-400 group-hover:text-green-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
                        </svg>
                        <span v-if="!sidebarCollapsed" :class="['font-bold tracking-wide text-sm whitespace-nowrap', isRouteActive(item.route) ? 'text-green-500' : 'text-gray-400 hover:text-green-500']">
                            {{ item.name }}
                        </span>
                    </component>
                </nav>
            </aside>

            <main class="flex-1 p-8">
                <div class="content-wrapper">
                    <slot />
                </div>
            </main>

        </div>
        <ChatbotWidget />
    </div>
</template>

<script>
import ChatbotWidget from '@/Components/ChatbotWidget.vue';

export default {
    components: {
        ChatbotWidget,
    },
};
</script>

<style>
/* Scrollbar Brutalista Global */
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