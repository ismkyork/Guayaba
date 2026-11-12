<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ActionButton from '@/Components/ActionButton.vue';
import axios from 'axios';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    notifications: {
        type: Array,
        default: () => []
    }
});
const markAsRead = (notification) => {
    // Solo hacemos el request si aún no está leída 
    if (!notification.read_at) {
        router.post(route('notifications.read', notification.id), {}, {
            preserveScroll: true,
            
        });
    }
};

const openNotificationUrl = async (notification, rawUrl) => {
    const targetUrl = sanitizeUrl(rawUrl);
    if (!targetUrl) return;

    // Si aún no está leída, la marcamos en segundo plano antes de navegar sin cancelar la redirección
    if (!notification.read_at) {
        try {
            await axios.post(route('notifications.read', notification.id));
        } catch (e) {
            console.error(e);
        }
    }

    router.visit(targetUrl);
};

const sortedNotifications = computed(() => {
    return [...props.notifications].sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
});

const actedNotifications = ref({});

const markAllAsRead = () => {
    router.post(route('notifications.markAllRead'), {}, {
        preserveScroll: true,
        onSuccess: () => { console.log('Notificaciones actualizadas.'); }
    });
};

const sanitizeUrl = (absoluteUrl) => {
    if (!absoluteUrl) return '';
    try {
        const parsed = new URL(absoluteUrl);
        return parsed.pathname + parsed.search; 
    } catch (e) {
        return absoluteUrl;
    }
};

const respondToInvitation = (url, method = 'post', notifId, actionTaken) => {
    if (!url) return;
    const cleanPath = sanitizeUrl(url);

    actedNotifications.value[notifId] = 'loading';

    router[method](cleanPath, {}, {
        preserveScroll: true,
        onSuccess: () => {
            actedNotifications.value[notifId] = actionTaken;
            console.log("¡Contrato firmado en MySQL!");
        },
        onError: (errores) => {
            delete actedNotifications.value[notifId];
            const mensajeError = errores.error || "Operación rechazada por el servidor";
            alert("No te pudiste unir: " + mensajeError);
        }
    });
};

const respondToProposal = (url, notifId, actionTaken) => {
    if (!url) return;
    const cleanPath = sanitizeUrl(url);

    actedNotifications.value[notifId] = 'loading';

    router.post(cleanPath, {notification_id: notifId}, {
        preserveScroll: true,
        onSuccess: (page) => {
            if (page.props.flash?.error) {
                delete actedNotifications.value[notifId];
                alert(page.props.flash.error);
                return;
            }

            actedNotifications.value[notifId] = actionTaken;
        },
        onError: (errores) => {
            delete actedNotifications.value[notifId];
            const mensajeError = errores.error || "Operación rechazada por el servidor";
            alert("Error al procesar la propuesta: " + mensajeError);
        }
    });
};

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

    <SectionTitle 
        title="Notificaciones" 
        subtitle="Mantente al tanto de tu actividad en la plataforma"
    >
        <template #actions>
            <button 
                v-if="notifications.some(n => !n.read_at)"
                @click="markAllAsRead" 
                class="text-xs font-bold text-slate-500 hover:text-[#2D6A4F] uppercase tracking-widest transition-colors flex items-center gap-2 cursor-pointer border-none bg-transparent"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Marcar todas como leídas
            </button>
        </template>
    </SectionTitle>

    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)] transition-all duration-500">
        <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
            <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Todas las Notificaciones</h2>
        </div>
        
        <div v-if="notifications.length > 0" class="divide-y-2 divide-slate-100">
            <div 
                v-for="notification in sortedNotifications" 
                :key="notification.id" 
                @click="markAsRead(notification)"
                class="p-6 flex gap-4 transition-colors hover:bg-rose-50/30 cursor-pointer"
                :class="notification.read_at ? 'bg-white' : 'bg-rose-50/30'"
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
                            {{ notification.data?.title || 'Aviso del Sistema' }}
                        </h3>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest whitespace-nowrap">
                            {{ timeAgo(notification.created_at) }}
                        </span>
                    </div>
                    
                    <p class="text-sm text-slate-600 font-medium mb-4">
                        {{ notification.data?.message }}
                    </p>
                    
                    <div class="flex flex-wrap items-center gap-3 pt-3 border-t border-slate-100">
                        
                       <template v-if="notification.data?.type === 'squad_invitation'">
                            
                            <span 
                                v-if="notification.data?.outcome === 'accepted' || actedNotifications[notification.id] === 'accepted'" 
                                class="text-xs font-black text-[#2D6A4F] bg-emerald-50 border border-[#2D6A4F]/30 px-3 py-1.5 uppercase tracking-widest flex items-center gap-1.5"
                            >
                                ✓ ¡Te has unido al equipo!
                            </span>

                            <span 
                                v-else-if="notification.data?.outcome === 'rejected' || actedNotifications[notification.id] === 'rejected'" 
                                class="text-xs font-bold text-slate-400 italic bg-slate-100 px-3 py-1.5"
                            >
                                Invitación rechazada
                            </span>

                            <span 
                                v-else-if="actedNotifications[notification.id] === 'loading'" 
                                class="text-xs font-bold text-amber-600 bg-amber-50 px-3 py-1.5 animate-pulse"
                            >
                                Procesando respuesta...
                            </span>

                            <template v-else>
                                <button 
                                    @click.stop="respondToInvitation(notification.data.actions?.accept_url, 'get', notification.id, 'accepted')"
                                    class="px-4 py-2 bg-[#2D6A4F] hover:bg-[#1b4332] text-white font-bold text-xs uppercase tracking-widest transition-all cursor-pointer border-none shadow-sm"
                                >
                                    Aceptar Invitación
                                </button>

                                <button 
                                    @click.stop="respondToInvitation(notification.data.actions?.reject_url, 'post', notification.id, 'rejected')"
                                    class="px-4 py-2 bg-slate-200 hover:bg-rose-100 text-slate-700 hover:text-rose-700 font-bold text-xs uppercase tracking-widest transition-all cursor-pointer border-none"
                                >
                                    Rechazar
                                </button>
                            </template>

                        </template>

                        <template v-else-if="notification.data?.type === 'project_apply'">

                            <!-- Estado: Aceptado -->
                            <template v-if="notification.data?.outcome === 'accepted' || actedNotifications[notification.id] === 'accepted'">
                                <span class="text-xs font-black text-[#2D6A4F] bg-emerald-50 border border-[#2D6A4F]/30 px-3 py-1.5 uppercase tracking-widest flex items-center gap-1.5">
                                    ✓ Propuesta aceptada
                                </span>

                                <Link 
                                    v-if="notification.data?.payload?.match_id"
                                    :href="route('chat.view', notification.data.payload.match_id)"
                                    class="px-3 py-1.5 bg-[#2D6A4F] hover:bg-[#1b4332] text-white font-bold text-xs uppercase tracking-widest transition-all flex items-center gap-1.5 no-underline shadow-sm cursor-pointer"
                                >
                                    Ir a la Negociación →
                                </Link>
                            </template>

                            <!-- Estado: Rechazado -->
                            <span 
                                v-else-if="notification.data?.outcome === 'rejected' || actedNotifications[notification.id] === 'rejected'" 
                                    class="text-xs font-bold text-slate-400 italic bg-slate-100 px-3 py-1.5"
                                >
                                Propuesta rechazada
                            </span>

                            <!-- Estado: Cargando -->
                            <span 
                                v-else-if="actedNotifications[notification.id] === 'loading'" 
                                class="text-xs font-bold text-amber-600 bg-amber-50 px-3 py-1.5 animate-pulse"
                            >
                                Procesando respuesta...
                            </span>


                            <template v-else>

                                <button 
                                    @click.stop="respondToProposal(notification.data.actions?.accept_url, notification.id, 'accepted')"
                                    class="px-4 py-2 bg-[#2D6A4F] hover:bg-[#1b4332] text-white font-bold text-xs uppercase tracking-widest transition-all cursor-pointer border-none shadow-sm flex items-center gap-1.5"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Aceptar Propuesta
                                </button>

                                <button 
                                    @click.stop="respondToProposal(notification.data.actions?.reject_url, notification.id, 'rejected')"
                                    class="px-4 py-2 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-300 hover:border-rose-200 font-bold text-xs uppercase tracking-widest transition-all cursor-pointer"
                                >
                                    Rechazar
                                </button>

                                <Link 
                                    v-if="notification.data.payload?.squad_id"
                                    :href="route('squads.show', notification.data.payload.squad_id)"
                                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs uppercase tracking-widest transition-all border border-slate-300 flex items-center gap-1.5 no-underline"
                                >
                                    Ver Perfil →
                                </Link>
                            </template>

                        </template>

                        <template v-else-if="notification.data?.type === 'match_accepted' || notification.data?.type === 'new_message'">
                            <Link 
                                v-if="notification.data?.actions?.chat_url"
                                :href="notification.data.actions.chat_url"
                                class="px-4 py-2 bg-[#2D6A4F] hover:bg-[#1b4332] text-white font-bold text-xs uppercase tracking-widest transition-all flex items-center gap-1.5 no-underline shadow-sm cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                {{ notification.data?.type === 'match_accepted' ? 'Entrar a la Negociación →' : 'Ir al Chat →' }}
                            </Link>
                        </template>
                        <template v-else-if="notification.data?.type === 'match_accepted' || notification.data?.type === 'new_message'">
                            <Link 
                                v-if="notification.data?.actions?.chat_url"
                                :href="notification.data.actions.chat_url"
                                class="px-4 py-2 bg-[#2D6A4F] hover:bg-[#1b4332] text-white font-bold text-xs uppercase tracking-widest transition-all flex items-center gap-1.5 no-underline shadow-sm cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                {{ notification.data?.type === 'match_accepted' ? 'Entrar a la Negociación →' : 'Ir al Chat →' }}
                            </Link>
                        </template>

                        <!-- Botón general de redirección para notificaciones del Administrador y KYC (view_url) -->
                        <template v-else-if="notification.data?.actions?.view_url">
                            <button 
                                type="button"
                                @click.stop="openNotificationUrl(notification, notification.data.actions.view_url)"
                                class="px-4 py-2 bg-[#2D6A4F] hover:bg-[#1b4332] text-white font-bold text-xs uppercase tracking-widest transition-all flex items-center gap-1.5 no-underline shadow-sm cursor-pointer border-none"
                            >
                                Ver Detalles →
                            </button>
                        </template>

                        <span v-if="!notification.read_at" class="flex items-center gap-1 text-[10px] font-black text-[#E85D75] uppercase tracking-widest" :class="{ 'ml-auto': !notification.data?.actions?.view_url }">
                            <span class="w-2 h-2 rounded-full bg-[#E85D75]"></span> Nueva
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="p-12 text-center border-t-2 border-slate-200">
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