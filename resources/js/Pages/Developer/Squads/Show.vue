<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm, usePage, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import StatusBadge from '@/Components/Dashboards/StatusBadge.vue';
import SquadMemberItem from '@/Components/Dashboards/SquadMemberItem.vue';
import ActionButton from '@/Components/ActionButton.vue';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    squad: Object,
    leader: { type: Object, default: null },
    members: { type: Array, default: () => [] },
    isLeader: { type: Boolean, default: false },
    pendingInvitations: { type: Array, default: () => [] },
    logo_url: String,
    portfolio: { type: Array, default: () => [] },
    isSquadPro: { type: Boolean, default: false },
});

const page = usePage();
const currentUser = page.props.auth.user;

// Lista unificada solo para el contador y los avatares de arriba
const allSquadUsers = computed(() => {
    const list = [];
    if (props.leader) list.push({ ...props.leader, is_leader: true });
    list.push(...props.members.map(m => ({ ...m, is_leader: false })));
    return list;
});

const totalMembers = computed(() => allSquadUsers.value.length);
const hasReachedPortfolioLimit = computed(() => !props.isSquadPro && props.portfolio.length >= 1);

// Logo upload
const logoFileInput = ref(null);
const triggerLogoSelect = () => {
    if (!props.isLeader) return;
    logoFileInput.value?.click();
};

const handleLogoUpload = (event) => {
    const file = event.target.files[0];
    if (!file) return;
    const logoForm = useForm({ logo: file });
    logoForm.post(route('squads.logo.update', props.squad.id), {
        preserveScroll: true,
    });
};

// About section
const isEditingAbout = ref(false);
const aboutForm = useForm({
    description: props.squad.description || '',
});

const toggleEditAbout = () => {
    if (!isEditingAbout.value) {
        aboutForm.description = props.squad.description || '';
        aboutForm.clearErrors();
    }
    isEditingAbout.value = !isEditingAbout.value;
};

const saveAboutSection = () => {
    aboutForm.put(route('squads.update', props.squad.id), {
        preserveScroll: true,
        onSuccess: () => { isEditingAbout.value = false; }
    });
};

// Modal de Portafolio
const isPortfolioModalOpen = ref(false);
const portfolioForm = useForm({
    title: '',
    live_url: '',
    description: '',
});
const openPortfolioModal = () => {
    portfolioForm.clearErrors();
    isPortfolioModalOpen.value = true;
};
const deletePortfolioProject = (projectId) => {
    if (confirm('¿Seguro que deseas eliminar este proyecto del portafolio?')) {
        router.delete(route('squads.portfolio.destroy', { squad: props.squad.id, squadProject: projectId }), {
            preserveScroll: true,
        });
    }
};

const submitPortfolioProject = () => {
    portfolioForm.post(route('squads.portfolio.store', props.squad.id), {
        preserveScroll: true,
        onSuccess: () => {
            portfolioForm.reset();
            isPortfolioModalOpen.value = false;
        },
    });
};

// Invite modal
const isInviteModalOpen = ref(false);
const inviteForm = useForm({ squad_id: props.squad.id, email: '' });

const sendInvitation = () => {
    inviteForm.post(route('squads.join'), {
        preserveScroll: true,
        onSuccess: () => {
            inviteForm.reset('email');
            isInviteModalOpen.value = false;
        },
    });
};

const removeMember = (userId) => {
    if (confirm('¿Estás seguro de expulsar a este programador del escuadrón?')) {
        router.delete(route('squads.members.destroy', { squad: props.squad.id, user: userId }));
    }
};
</script>

<template>
    <Head :title="'Squad: ' + squad.squad_name" />

    <!-- Back button y título -->
    <div class="mb-6">
        <Link
            v-if="isLeader"
            :href="route('squads.index')"
            class="inline-flex items-center text-slate-500 hover:text-[#2D6A4F] font-bold text-xs uppercase tracking-widest transition-colors mb-3"
        >
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Volver a mis squads
        </Link>
        <SectionTitle
            :title="isLeader ? 'Administrar Squad' : 'Perfil del Squad'"
            :subtitle="`${squad.squad_name} • ${squad.specialty}`"
        >
            <template #actions>
                <div class="flex items-center gap-3">
                    <div class="flex -space-x-2 overflow-hidden">
                        <div
                            v-for="u in allSquadUsers.slice(0, 5)"
                            :key="u.id"
                            class="inline-flex h-8 w-8 rounded-full ring-2 ring-white text-white font-black text-xs items-center justify-center shadow-sm"
                            :class="u.is_leader ? 'bg-[#E85D75]' : 'bg-[#2D6A4F]'"
                            :title="u.name + (u.is_leader ? ' (Líder)' : '')"
                        >
                            {{ u.avatar || u.name?.charAt(0) || 'U' }}
                        </div>
                        <div v-if="allSquadUsers.length > 5" class="inline-flex h-8 w-8 rounded-full ring-2 ring-white bg-slate-300 text-slate-600 font-black text-xs items-center justify-center">
                            +{{ allSquadUsers.length - 5 }}
                        </div>
                    </div>
                </div>
            </template>
        </SectionTitle>
    </div>

    <div class="bg-white border-2 border-slate-300 shadow-lg rounded-lg p-6 lg:p-8">
        <!-- Cabecera del Squad -->
        <div class="flex items-center gap-6 mb-8 pb-6 border-b-2 border-slate-200">
            <div
                @click="triggerLogoSelect"
                class="w-24 h-24 sm:w-32 sm:h-32 bg-slate-100 border-2 border-slate-200 flex items-center justify-center overflow-hidden shadow-sm flex-shrink-0 group relative"
                :class="{ 'cursor-pointer': isLeader }"
                :title="isLeader ? 'Haz clic para subir un nuevo logo' : squad.squad_name"
            >
                <img v-if="logo_url" :src="logo_url" alt="Logo" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                <span v-else class="text-5xl font-black text-[#E85D75] group-hover:scale-110 transition-transform">{{ squad.squad_name?.charAt(0) || 'S' }}</span>
                <div v-if="isLeader" class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                    <span class="text-white font-bold text-[10px] tracking-widest uppercase px-2 text-center">Cambiar Logo</span>
                </div>
                <input v-if="isLeader" ref="logoFileInput" type="file" accept="image/*" class="hidden" @change="handleLogoUpload">
            </div>

            <div class="flex-1">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">{{ squad.squad_name }}</h2>
                        <p class="text-slate-500 font-medium text-sm mt-1">
                            Especialistas en {{ squad.specialty }} • Creado en {{ new Date(squad.created_at).getFullYear() }}
                        </p>
                    </div>
                    <ActionButton
                        v-if="isLeader"
                        label="Subir Imagen"
                        color="green"
                        size="sm"
                        variant="outline"
                        @click="triggerLogoSelect"
                    />
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Columna principal -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Sobre el Squad -->
                <div class="bg-white border-2 border-slate-200 rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-black text-slate-900 tracking-tight">Sobre el Squad</h3>
                        <button
                            v-if="isLeader"
                            @click="toggleEditAbout"
                            class="text-xs font-bold uppercase tracking-wider transition-colors border-none bg-transparent cursor-pointer"
                            :class="isEditingAbout ? 'text-amber-600 hover:text-amber-700' : 'text-slate-400 hover:text-[#2D6A4F]'"
                        >
                            {{ isEditingAbout ? '✕ Cancelar' : '✎ Editar' }}
                        </button>
                    </div>

                    <div v-if="!isEditingAbout" class="mb-4">
                        <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-wrap font-medium">
                            {{ squad.description || `Somos un equipo enfocado en ${squad.specialty}. Aún no hemos redactado nuestra biografía.` }}
                        </p>
                    </div>

                    <form v-else @submit.prevent="saveAboutSection" class="space-y-3 mb-4">
                        <textarea
                            v-model="aboutForm.description"
                            rows="4"
                            placeholder="Redacta la biografía de tu escuadrón..."
                            class="w-full p-3 bg-slate-50 border-2 border-slate-200 rounded-lg text-sm text-slate-800 font-medium focus:outline-none focus:border-[#2D6A4F]"
                        ></textarea>
                        <p v-if="aboutForm.errors.description" class="text-rose-600 text-xs font-bold">
                            {{ aboutForm.errors.description }}
                        </p>
                        <div class="flex justify-end">
                            <ActionButton
                                type="submit"
                                label="Guardar texto"
                                color="green"
                                size="sm"
                                :loading="aboutForm.processing"
                            />
                        </div>
                    </form>

                    <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Stack Principal</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-rose-50 text-[#E85D75] px-3 py-1 text-xs font-bold border border-rose-200 rounded">Vue.js</span>
                        <span class="bg-slate-100 text-slate-600 px-3 py-1 text-xs font-bold border border-slate-200 rounded">Laravel</span>
                        <span class="bg-slate-100 text-slate-600 px-3 py-1 text-xs font-bold border border-slate-200 rounded">Tailwind CSS</span>
                    </div>
                </div>

                <!-- Portafolio -->
                <div class="bg-white border-2 border-slate-200 rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900 tracking-tight">Portafolio</h3>
                            <p class="text-xs text-slate-500 font-medium">Proyectos terminados y enlaces en vivo</p>
                        </div>
                        <ActionButton
                            v-if="isLeader && !hasReachedPortfolioLimit"
                            label="+ Proyecto"
                            color="rose"
                            size="sm"
                            @click="openPortfolioModal"
                        />
                        <Link
                            v-else-if="isLeader && hasReachedPortfolioLimit"
                            :href="route('client.pricing')"
                            class="px-3 py-1.5 bg-amber-50 border-2 border-amber-300 text-amber-800 text-[11px] font-black uppercase tracking-wider rounded hover:bg-amber-100 transition-colors"
                        >
                            Límite Esencial (1/1) • Subir a Pro
                        </Link>
                    </div>

                    <div v-if="portfolio.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div
                            v-for="item in portfolio"
                            :key="item.id"
                            class="p-4 bg-slate-50 border-2 border-slate-200 rounded-lg flex flex-col justify-between gap-3"
                        >
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="text-sm font-black text-slate-900 leading-snug">{{ item.title }}</h4>
                                    <button
                                        v-if="isLeader"
                                        type="button"
                                        @click="deletePortfolioProject(item.id)"
                                        class="text-slate-400 hover:text-rose-600 text-xs font-black bg-transparent border-none cursor-pointer"
                                        title="Eliminar proyecto"
                                    >
                                        ✕
                                    </button>
                                </div>
                                <p v-if="item.description" class="text-xs text-slate-600 font-medium mt-1.5 leading-relaxed">
                                    {{ item.description }}
                                </p>
                            </div>

                            <a
                                v-if="item.live_url"
                                :href="item.live_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2D6A4F] hover:underline break-all"
                            >
                                <span>Ver proyecto</span>
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div v-else class="p-8 text-center bg-slate-50 border-2 border-dashed border-slate-200 rounded-lg">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Sin proyectos cargados</p>
                        <p class="text-xs text-slate-400 mt-1 font-medium">Agrega los enlaces de tus mejores desarrollos para ganar reputación.</p>
                    </div>
                </div>

                <!-- Miembros -->
                <div class="bg-white border-2 border-slate-200 rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-black text-slate-900 tracking-tight">Miembros ({{ totalMembers }})</h3>
                        <ActionButton
                            v-if="isLeader"
                            label="Invitar"
                            color="rose"
                            size="sm"
                            icon="M12 4v16m8-8H4"
                            @click="isInviteModalOpen = true"
                        />
                    </div>

                    <div class="space-y-3">
                        <!-- Líder -->
                        <SquadMemberItem
                            v-if="leader"
                            :member="leader"
                            :is-leader="true"
                            :show-remove="false"
                        />

                        <!-- Miembros -->
                        <SquadMemberItem
                            v-for="member in members"
                            :key="member.id"
                            :member="member"
                            :is-leader="false"
                            :show-remove="isLeader"
                            @remove="removeMember(member.id)"
                        />

                        <div v-if="!leader && members.length === 0"
                             class="p-6 text-center border-2 border-dashed border-slate-200 rounded-lg">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Sin miembros registrados</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Estadísticas -->
                <div class="bg-white border-2 border-slate-200 rounded-lg p-6">
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4">Estadísticas del Equipo</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 font-medium">✓ Proyectos Exitosos</span>
                            <span class="text-slate-900 font-bold">0</span>
                        </div>
                        <div class="flex justify-between items-center border-t border-slate-100 pt-3">
                            <span class="text-slate-600 font-medium">★ Calificación</span>
                            <span class="text-slate-900 font-bold">N/A</span>
                        </div>
                        <div class="flex justify-between items-center border-t border-slate-100 pt-3">
                            <span class="text-slate-600 font-medium">⏱ Disponibilidad</span>
                            <span class="text-[#2D6A4F] font-bold">Inmediata</span>
                        </div>
                    </div>
                </div>

                <!-- Invitaciones Pendientes (solo líder) -->
                <div v-if="isLeader" class="bg-white border-2 border-slate-200 rounded-lg p-6">
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4">Invitaciones Pendientes</h3>
                    <ul v-if="pendingInvitations.length > 0" class="space-y-2">
                        <li v-for="invitation in pendingInvitations" :key="invitation.email" class="flex justify-between items-center border-b border-slate-100 pb-2 last:border-0 last:pb-0">
                            <span class="text-sm font-medium text-slate-700 truncate pr-2">{{ invitation.email }}</span>
                            <StatusBadge status="Pendiente" />
                        </li>
                    </ul>
                    <div v-else class="text-center p-4 border-2 border-dashed border-slate-200 rounded-lg">
                        <p class="text-xs text-slate-500 font-medium">No hay invitaciones en espera.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Invitación -->
    <div v-if="isLeader && isInviteModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white border-2 border-slate-300 w-full max-w-md shadow-xl rounded-lg">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4 flex justify-between items-center">
                <h3 class="text-white font-bold text-lg tracking-tight">Añadir al Equipo</h3>
                <button @click="isInviteModalOpen = false" class="text-slate-400 hover:text-rose-400 transition-colors border-none bg-transparent cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form @submit.prevent="sendInvitation" class="p-6 space-y-4">
                <p class="text-slate-600 text-sm leading-relaxed">
                    Ingresa el correo electrónico del desarrollador. Recibirá un enlace para unirse a tu squad.
                </p>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Correo Electrónico</label>
                    <input
                        v-model="inviteForm.email"
                        type="email"
                        placeholder="dev@ejemplo.com"
                        class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:outline-none focus:border-[#E85D75] text-sm"
                        required
                    >
                    <p v-if="inviteForm.errors.email" class="text-rose-500 text-xs mt-1 font-bold">{{ inviteForm.errors.email }}</p>
                </div>
                <div class="pt-2 flex gap-3">
                    <button type="button" @click="isInviteModalOpen = false" class="flex-1 px-4 py-2 border-2 border-slate-200 text-slate-600 font-bold hover:border-slate-300 hover:bg-slate-50 transition text-sm uppercase tracking-wider cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit" :disabled="inviteForm.processing" class="flex-1 px-4 py-2 bg-[#E85D75] text-white font-bold border-2 border-[#E85D75] hover:bg-[#D94F6A] transition text-sm uppercase tracking-wider disabled:opacity-50 cursor-pointer">
                        {{ inviteForm.processing ? 'Enviando...' : 'Invitar' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal de Portafolio -->
    <div v-if="isLeader && isPortfolioModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white border-2 border-slate-300 w-full max-w-md shadow-xl rounded-lg">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4 flex justify-between items-center">
                <h3 class="text-white font-bold text-lg tracking-tight">Agregar al Portafolio</h3>
                <button type="button" @click="isPortfolioModalOpen = false" class="text-slate-400 hover:text-rose-400 transition-colors border-none bg-transparent cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form @submit.prevent="submitPortfolioProject" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nombre del Proyecto</label>
                    <input
                        v-model="portfolioForm.title"
                        type="text"
                        placeholder="Ej: Plataforma E-commerce"
                        class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:outline-none focus:border-[#E85D75] text-sm"
                        required
                    >
                    <p v-if="portfolioForm.errors.title" class="text-rose-500 text-xs mt-1 font-bold">{{ portfolioForm.errors.title }}</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Enlace del Proyecto (URL)</label>
                    <input
                        v-model="portfolioForm.live_url"
                        type="url"
                        placeholder="https://github.com/tu-usuario/proyecto"
                        class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:outline-none focus:border-[#E85D75] text-sm"
                        required
                    >
                    <p v-if="portfolioForm.errors.live_url" class="text-rose-500 text-xs mt-1 font-bold">{{ portfolioForm.errors.live_url }}</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Descripción (Opcional)</label>
                    <textarea
                        v-model="portfolioForm.description"
                        rows="3"
                        placeholder="Breve resumen del proyecto o tecnologías usadas..."
                        class="w-full bg-white border-2 border-slate-200 text-slate-900 px-3 py-2 focus:outline-none focus:border-[#E85D75] text-sm"
                    ></textarea>
                    <p v-if="portfolioForm.errors.description" class="text-rose-500 text-xs mt-1 font-bold">{{ portfolioForm.errors.description }}</p>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" @click="isPortfolioModalOpen = false" class="flex-1 px-4 py-2 border-2 border-slate-200 text-slate-600 font-bold hover:border-slate-300 hover:bg-slate-50 transition text-sm uppercase tracking-wider cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit" :disabled="portfolioForm.processing" class="flex-1 px-4 py-2 bg-[#E85D75] text-white font-bold border-2 border-[#E85D75] hover:bg-[#D94F6A] transition text-sm uppercase tracking-wider disabled:opacity-50 cursor-pointer">
                        {{ portfolioForm.processing ? 'Guardando...' : 'Guardar' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

</template>