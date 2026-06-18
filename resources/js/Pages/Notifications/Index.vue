<script setup>
import { computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    notifications: {
        type: Array,
        default: () => []
    }
});

// Ordenar notificaciones
const sortedNotifications = computed(() => {
    return [...props.notifications].sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
});

// Acción para marcar como leídas
const markAllAsRead = () => {
    router.post(route('notifications.markAllRead'), {}, {
        preserveScroll: true,
        onSuccess: () => {
            console.log('Notificaciones actualizadas con éxito.');
        }
    });
};

// Función simple para formatear fechas a "Hace X tiempo"
const timeAgo = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.round((now - date) / 1000);
    
    if (seconds < 60) return 'Hace un momento';
    const minutes = Math.floor(seconds / 60);
    if (minutes < 60) return `Hace ${minutes} min`;
    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `Hace ${hours} horas`;
    const days = Math.floor(hours / 24);
    return `Hace ${days} días`;
};
</script>

<template>
    <Head title="Notificaciones | Guayaba" />

    <!-- SOLO CAMBIÉ: mb-6 → mb-8 para que coincida con las demás vistas -->
    <div class="mb-8 border-l-4 border-[#E85D75] pl-4 flex justify-between items-end">
        <div>
            <h1 class="text-slate-900 font-black text-3xl tracking-tighter uppercase">NOTIFICACIONES</h1>
            <p class="text-slate-500 font-medium text-sm mt-1">Mantente al tanto de tu actividad en la plataforma</p>
        </div>
        
        <button 
            v-if="notifications.some(n => !n.read_at)"
            @click="markAllAsRead" 
            class="text-xs font-bold text-slate-500 hover:text-[#2D6A4F] uppercase tracking-widest transition-colors flex items-center gap-2"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            Marcar todas como leídas
        </button>
    </div>

    <div class="w-full bg-white border-2 border-slate-300 shadow-sm overflow-hidden">
        
        <div v-if="notifications.length > 0" class="divide-y-2 divide-slate-100">
            <div 
                v-for="notification in sortedNotifications" 
                :key="notification.id"
                class="p-6 flex gap-4 transition-colors hover:bg-slate-50"
                :class="notification.read_at ? 'bg-white' : 'bg-rose-50/50'"
            >
                <div class="flex-shrink-0 mt-1">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center border-2"
                         :class="notification.read_at ? 'bg-slate-100 border-slate-200 text-slate-400' : 'bg-white border-[#E85D75]/30 text-[#E85D75]'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-start mb-1">
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight truncate pr-4">
                            {{ notification.data.title || 'Aviso del Sistema' }}
                        </h3>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest whitespace-nowrap">
                            {{ timeAgo(notification.created_at) }}
                        </span>
                    </div>
                    
                    <p class="text-sm text-slate-600 font-medium mb-3">
                        {{ notification.data.message }}
                    </p>
                    
                    <div class="flex items-center gap-4">
                        <Link 
                            v-if="notification.data.action_url" 
                            :href="notification.data.action_url" 
                            class="text-xs font-bold text-[#2D6A4F] hover:text-[#1b4332] uppercase tracking-widest transition-colors"
                        >
                            Ver detalle &rarr;
                        </Link>
                        
                        <span v-if="!notification.read_at" class="flex items-center gap-1 text-[10px] font-black text-[#E85D75] uppercase tracking-widest">
                            <span class="w-2 h-2 rounded-full bg-[#E85D75]"></span> Nueva
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="p-12 text-center">
            <div class="w-16 h-16 bg-slate-100 text-slate-300 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
            </div>
            <h3 class="text-lg font-black text-slate-900 uppercase tracking-tight">Cero Notificaciones</h3>
            <p class="text-slate-500 font-medium text-sm mt-1">Estás al día con todas tus alertas.</p>
        </div>
    </div>
</template>