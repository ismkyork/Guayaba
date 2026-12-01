<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import ProUpgradeModal from '@/Components/ProUpgradeModal.vue';
import { useProGate } from '@/Composables/useProGate';
import { router, Link, usePage } from '@inertiajs/vue3';
import logoGuayaba from '@/Assets/guayabalogo.png';
import gsap from 'gsap';

const page = usePage();
const {
    isUpgradeModalOpen,
    modalFeatureName,
    modalRouteName,
    openUpgradeModal,
    closeUpgradeModal,
} = useProGate();

// Escucha el flash 'upgrade_required' que envían los controladores de Laravel
watch(
    () => page.props.flash?.upgrade_required,
    (feature) => {
        if (feature) {
            if (typeof openUpgradeModal === 'function') {
                openUpgradeModal(feature);
            } else {
                modalFeatureName.value = feature;
                isUpgradeModalOpen.value = true;
            }
        }
    },
    { immediate: true }
);

const userRole = computed(() => page.props.auth.user.role_id);
const userName = computed(() => page.props.auth.user.name);

// Notificaciones
const showNotifications = ref(false);
const notifications = computed(() => page.props.notifications || []);
const unreadCount = computed(() => notifications.value.filter(n => !n.read_at).length);
const markAllAsRead = () => {
    router.post(route('notifications.markAllRead'), {}, { preserveScroll: true });
};

// Dropdown de usuario
const showUserDropdown = ref(false);

const roleConfig = computed(() => {
    if (userRole.value === 1) return { 
        title: 'Administrador', 
        badge: 'ADM', 
        badgeClass: 'bg-rose-100 text-rose-700 border-rose-200'
    };
    if (userRole.value === 2) return { 
        title: 'Cliente', 
        badge: 'CLI', 
        badgeClass: 'bg-emerald-100 text-emerald-700 border-emerald-200'
    };
    return { 
        title: 'Squad', 
        badge: 'DEV', 
        badgeClass: 'bg-violet-100 text-violet-700 border-violet-200'
    };
});

// --- Lógica para saber si es Pro ---
const isProPlan = computed(() => {
    return page.props.auth?.user?.is_pro === true;
});

// ========== MENÚ DINÁMICO POR ROL ==========
const menuOptions = computed(() => {
    const notificationsItem = { 
        id: 'notifications', 
        name: 'Notificaciones', 
        route: 'notifications.index', 
        icon: 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9' 
    };

    // Ítem unificado de Negociación (apunta a messages.index -> chat.view)
    const negotiationItem = {
        id: 'negotiation',
        name: 'Negociación',
        route: 'messages.index',
        icon: 'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z'
    };

    if (userRole.value === 3) {
        return [
            { id: 'Dashboard', name: 'Panel', route: 'dev.dashboard', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
            { id: 'projects', name: 'Proyectos', route: 'dev.projects', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
            { id: 'squads', name: 'Squads', route: 'squads.index', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z' },
            { id: 'marketplace', name: 'Marketplace', route: 'dev.marketplace', icon: 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 1.5M17 13l1.5 1.5M9 21h6M12 18v3M6 21h12' },
            notificationsItem,
            { id: 'support', name: 'Soporte IA', route: 'dev.support', icon: 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z' },
            negotiationItem,
        ];
    }
    else if (userRole.value === 2) {
        return [
            { id: 'dashboard', name: 'Panel', route: 'client.dashboard', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
            { id: 'projects', name: 'Mis proyectos', route: 'client.projects', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
            { id: 'marketplace', name: 'Explorar squads', route: 'client.marketplace', icon: 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 1.5M17 13l1.5 1.5M9 21h6M12 18v3M6 21h12' },
            notificationsItem,
            { id: 'support', name: 'Soporte IA', route: 'client.support', icon: 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z' },
            negotiationItem,
        ];
    }
    else {
        return [
            { id: 'dashboard', name: 'Panel', route: 'admin.dashboard', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' },
            { id: 'users', name: 'Usuarios', route: 'admin.users', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z' },
            { id: 'squads', name: 'Squads', route: 'admin.squads', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z' },
            { id: 'projects', name: 'Proyectos', route: 'admin.projects', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' },
            notificationsItem,
            { id: 'support', name: 'Soporte IA', route: 'admin.support', icon: 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z' },
            { id: 'chat', name: 'Chat', route: 'admin.chat', icon: 'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z' }
        ];
    }
});

const isRouteActive = (routeName) => {
    if (routeName === '#') return false;
    
    if (routeName === 'notifications.index') {
        return page.component === 'Notifications/Index';
    }

    if (routeName === 'messages.index') {
        return page.component === 'Negotiation/Chat';
    }
    
    const viewName = routeName.split('.').pop().toLowerCase();
    const currentComponent = page.component.toLowerCase();
    
    if (routeName.startsWith('squads.')) {
        return currentComponent.includes('squads');
    }
    
    return currentComponent.includes(viewName);
};

const closeDropdown = (event) => {
    if (!event.target.closest('.user-dropdown')) showUserDropdown.value = false;
};
if (typeof window !== 'undefined') window.addEventListener('click', closeDropdown);

// ========== PARTÍCULAS MEJORADAS ==========
const canvasRef = ref(null);
let ctx = null;
let width = 0, height = 0;
let particles = [];
let animationId = null;

class Particle {
    constructor(x, y) {
        this.x = x;
        this.y = y;
        this.vx = (Math.random() - 0.5) * 0.2;
        this.vy = (Math.random() - 0.5) * 0.2;
        this.size = Math.random() * 8 + 6;
        this.width = this.size;
        this.height = this.size * (Math.random() * 0.5 + 0.75);
        this.alpha = Math.random() * 0.4 + 0.5;
        this.rotation = Math.random() * 90;
        this.rotationSpeed = (Math.random() - 0.5) * 0.3;
        const colors = ['#2D6A4F', '#E85D75', '#8B5CF6', '#F59E0B', '#10B981', '#EF4444'];
        this.color = colors[Math.floor(Math.random() * colors.length)];
        this.isLine = Math.random() > 0.7;
        this.lineLength = Math.random() * 20 + 12;
        this.lineWidth = Math.random() * 2 + 1;
    }

    update() {
        this.x += this.vx;
        this.y += this.vy;
        this.rotation += this.rotationSpeed;

        if (this.x < -30 || this.x > width + 30) {
            this.vx *= -1;
            this.x = Math.min(Math.max(this.x, -30), width + 30);
        }
        if (this.y < -30 || this.y > height + 30) {
            this.vy *= -1;
            this.y = Math.min(Math.max(this.y, -30), height + 30);
        }

        this.vx += (Math.random() - 0.5) * 0.03;
        this.vy += (Math.random() - 0.5) * 0.03;
        this.vx *= 0.998;
        this.vy *= 0.998;
    }

    draw() {
        if (!ctx) return;
        ctx.save();
        ctx.translate(this.x, this.y);
        ctx.rotate((this.rotation * Math.PI) / 180);
        
        ctx.globalAlpha = this.alpha;
        ctx.fillStyle = this.color;
        ctx.strokeStyle = this.color;
        
        if (this.isLine) {
            ctx.lineWidth = this.lineWidth;
            ctx.beginPath();
            ctx.moveTo(-this.lineLength / 2, 0);
            ctx.lineTo(this.lineLength / 2, 0);
            ctx.stroke();
        } else {
            ctx.fillRect(-this.width / 2, -this.height / 2, this.width, this.height);
            if (this.size > 8) {
                ctx.globalAlpha = this.alpha * 0.4;
                ctx.lineWidth = 1.5;
                ctx.strokeRect(-this.width / 2, -this.height / 2, this.width, this.height);
            }
        }
        
        ctx.restore();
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
        particles = [];
        for (let i = 0; i < 35; i++) {
            particles.push(new Particle(
                Math.random() * width,
                Math.random() * height
            ));
        }
    };
    
    window.addEventListener('resize', resize);
    resize();
    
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

// ========== GSAP ANIMACIONES ==========
const animateSidebar = () => {
    gsap.fromTo('.sidebar-item', 
        { opacity: 0, x: -30, scale: 0.95 },
        { 
            opacity: 1, 
            x: 0, 
            scale: 1, 
            duration: 0.7, 
            stagger: 0.1, 
            ease: 'power2.out',
            delay: 0.1
        }
    );
};

const animateHeader = () => {
    gsap.fromTo('header', 
        { opacity: 0, y: -20 },
        { 
            opacity: 1, 
            y: 0, 
            duration: 1.6, 
            ease: 'power2.out'
        }
    );
};

const animateParticlesEntrance = () => {
    if (canvasRef.value) {
        gsap.fromTo(canvasRef.value, 
            { opacity: 0 },
            { 
                opacity: 0.8, 
                duration: 1.5, 
                ease: 'power2.out',
                delay: 0.3
            }
        );
    }
};

onMounted(() => {
    initParticles();
    animateSidebar();
    animateHeader();
    animateParticlesEntrance();
});

onUnmounted(() => {
    if (animationId) cancelAnimationFrame(animationId);
});
</script>

<template>
    <div class="min-h-screen bg-[#FAF8F6] font-sans antialiased selection:bg-[#E85D75]/25 selection:text-slate-900 relative">
        <!-- Canvas de partículas de fondo -->
        <canvas ref="canvasRef" class="fixed top-0 left-0 w-full h-full pointer-events-none z-0 opacity-80"></canvas>

        <!-- HEADER con efecto glass -->
        <header class="sticky top-0 z-40 bg-white/60 backdrop-blur-xl border-b-2 border-slate-200/80">
            <div class="flex justify-between items-center px-6 py-4">
                <!-- Logo + título -->
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 flex items-center justify-center shrink-0">
                        <img :src="logoGuayaba" alt="Guayaba Logo" class="w-full h-full object-contain" />
                    </div>
                    <h1 class="text-slate-800 font-black text-xl tracking-tight">{{ roleConfig.title }}</h1>
                    
                    <div :class="['px-3 py-1 text-xs font-bold uppercase tracking-wider border-2', roleConfig.badgeClass]">
                        {{ roleConfig.badge }}
                    </div>

                    <div v-if="isProPlan" class="px-3 py-1 text-xs font-black uppercase tracking-wider border-2 bg-amber-100 text-amber-700 border-amber-300 shadow-sm flex items-center gap-1">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 2l2.5 5.5L18 8.5l-4 4 1 6-5-3-5 3 1-6-4-4 5.5-1L10 2z" clip-rule="evenodd" />
                        </svg>
                        PRO
                    </div>
                </div>

                <!-- Acciones derecha -->
                <div class="flex items-center gap-4">
                    <!-- Notificaciones -->
                    <div class="relative">
                        <button 
                            @click="showNotifications = !showNotifications" 
                            class="relative px-3 py-2 text-sm font-bold uppercase tracking-wider text-slate-600 bg-white border-2 border-slate-200 hover:border-[#E85D75]/50 hover:bg-rose-50 transition-all shadow-sm hover:shadow-md"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span v-if="unreadCount > 0" class="absolute -top-1 -right-1 inline-flex items-center justify-center w-5 h-5 text-xs font-black text-white bg-[#E85D75] border-2 border-white shadow-sm">
                                {{ unreadCount }}
                            </span>
                        </button>

                        <div v-if="showNotifications" class="absolute right-0 mt-3 w-80 bg-white border-2 border-slate-200 shadow-xl z-50">
                            <div class="bg-slate-50 p-4 border-b-2 border-slate-200 flex justify-between items-center">
                                <h3 class="font-black text-slate-700 text-xs uppercase tracking-wider">Notificaciones</h3>
                                <button @click="markAllAsRead" class="text-[10px] font-bold text-[#E85D75] hover:text-[#D94F6A] uppercase tracking-wider transition-colors">Marcar leídas</button>
                            </div>
                            <div class="max-h-[300px] overflow-y-auto divide-y divide-slate-100">
                                <Link v-for="notif in notifications" :key="notif.id" :href="route('notifications.index')" class="block p-4 hover:bg-rose-50 transition-colors" :class="!notif.read_at ? 'bg-rose-50' : ''" @click="showNotifications = false">
                                    <p class="text-sm font-black text-slate-800">{{ notif.data?.title || 'Aviso' }}</p>
                                    <p class="text-xs text-slate-600 mt-1">{{ notif.data?.message }}</p>
                                </Link>
                                <div v-if="notifications.length === 0" class="p-6 text-center text-slate-500 text-xs font-bold uppercase">Sin notificaciones</div>
                            </div>
                            <div class="p-3 bg-slate-50 text-center border-t-2 border-slate-200">
                                <Link :href="route('notifications.index')" class="text-xs font-black text-[#2D6A4F] hover:underline transition-colors" @click="showNotifications = false">Ver todas →</Link>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Usuario -->
                    <div class="relative user-dropdown">
                        <button 
                            @click="showUserDropdown = !showUserDropdown"
                            class="px-4 py-2 text-sm font-bold uppercase tracking-wider text-slate-600 bg-white border-2 border-slate-200 hover:border-[#2D6A4F]/50 hover:bg-emerald-50 transition-all flex items-center gap-2 shadow-sm hover:shadow-md"
                        >
                            {{ userName }}
                            <svg class="w-4 h-4 transition-transform duration-200" :class="showUserDropdown ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div v-if="showUserDropdown" class="absolute right-0 mt-3 w-48 bg-white border-2 border-slate-200 shadow-xl z-50">
                            <Link :href="route('profile.edit')" class="flex items-center gap-3 px-4 py-3 text-sm font-bold uppercase tracking-wider text-slate-600 hover:bg-emerald-50 border-b-2 border-slate-100 transition-all" @click="showUserDropdown = false">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Perfil
                            </Link>
                            <Link 
                                :href="route('logout')" 
                                method="post" 
                                as="button" 
                                type="button"
                                class="flex items-center gap-3 w-full px-4 py-3 text-sm font-bold uppercase tracking-wider text-red-600 hover:bg-red-50 transition-all border-none bg-transparent cursor-pointer text-left"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Salir
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- SIDEBAR + MAIN -->
        <div class="flex relative z-10">
            <!-- Sidebar con sticky -->
            <aside class="w-20 bg-white/60 backdrop-blur-md border-r-2 border-slate-200/80 shadow-sm sticky top-[73px] self-start">
                <nav class="p-3 space-y-2">
                    <div v-for="item in menuOptions" :key="item.id" class="relative group sidebar-item">
                        <component
                            :is="item.route === '#' ? 'button' : Link"
                            :href="item.route !== '#' ? route(item.route) : null"
                            class="w-full cursor-pointer transition-all duration-200 flex items-center justify-center px-4 py-3 text-sm font-bold uppercase tracking-wider border-2 shadow-sm hover:shadow-md"
                            :class="[
                                isRouteActive(item.route) 
                                    ? 'bg-[#E85D75] text-white border-[#E85D75] shadow-md shadow-[#E85D75]/30' 
                                    : 'bg-white text-slate-600 border-slate-200 hover:border-[#E85D75]/50 hover:bg-rose-50 hover:text-[#E85D75]'
                            ]"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
                            </svg>
                        </component>
                        <!-- Tooltip -->
                        <div class="absolute left-full top-1/2 -translate-y-1/2 ml-3 px-3 py-2 bg-slate-800 text-white text-xs font-bold uppercase tracking-wider border-2 border-slate-600 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 whitespace-nowrap z-50 shadow-lg">
                            {{ item.name }}
                            <div class="absolute -left-1 top-1/2 -translate-y-1/2 w-2 h-2 bg-slate-800 border-l-2 border-b-2 border-slate-600 rotate-45"></div>
                        </div>
                    </div>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-8">
                <div class="max-w-7xl mx-auto">
                    <div 
                        v-if="$page.props.flash?.success" 
                        class="mb-6 bg-emerald-50 border-2 border-[#2D6A4F] text-[#2D6A4F] px-6 py-4 font-bold text-sm uppercase tracking-wider flex items-center justify-between shadow-sm"
                    >
                        <span>✓ {{ $page.props.flash.success }}</span>
                    </div>

                    <div 
                        v-if="$page.props.flash?.error" 
                        class="mb-6 bg-rose-50 border-2 border-[#E85D75] text-[#E85D75] px-6 py-4 font-bold text-sm uppercase tracking-wider flex items-center justify-between shadow-sm"
                    >
                        <span>✕ {{ $page.props.flash.error }}</span>
                    </div>
                    <slot />
                </div>
            </main>
        </div>
        <ChatbotWidget />
        <ProUpgradeModal
            :is-open="isUpgradeModalOpen"
            :feature-name="modalFeatureName"
            :route-name="modalRouteName"
            @close="closeUpgradeModal"
        />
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
* {
    border-radius: 0px !important;
}
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}
::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-left: 1px solid #e2e8f0;
}
::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border: 1px solid #94a3b8;
}
::-webkit-scrollbar-thumb:hover {
    background: #E85D75;
}
::selection {
    background: #E85D75;
    color: white;
}
</style>