<script setup>
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ProUpgradeModal from '@/Components/ProUpgradeModal.vue';
import axios from 'axios';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    match: { type: Object, required: true },
    messages: { type: Array, default: () => [] },
    splits: { type: Array, default: () => [] },
    members: { type: Array, default: () => [] },
    isClient: { type: Boolean, default: false },
    isSquadLeader: { type: Boolean, default: false },
    isSquadMember: { type: Boolean, default: false },
    initialMilestoneId: { type: Number, default: null },
    contractUrl: { type: String, default: '' },
    membershipCapabilities: {
        type: Object,
        default: () => ({
            is_client_pro: false,
            can_use_realtime_chat: false,
            contract_access: 'preamble_only',
            can_use_escrow: true,
        }),
    },
});

const canNegotiate = computed(() => props.isClient || props.isSquadLeader);
const page = usePage();
const currentUser = computed(() => page.props.auth.user);

// --- ESTADO DEL MODAL PRO ---
const showProModal = ref(false);
const proFeatureName = ref('esta función');

const openProModal = (feature) => {
    proFeatureName.value = feature;
    showProModal.value = true;
};

// --- ESTADO DEL CHAT ---
const chatMessages = ref([...props.messages]);
const newMessage = ref('');
const sendingMessage = ref(false);
const chatBoxRef = ref(null);
let pollingInterval = null;

const scrollToBottom = async () => {
    await nextTick();
    if (chatBoxRef.value) {
        chatBoxRef.value.scrollTop = chatBoxRef.value.scrollHeight;
    }
};

const fetchMessages = async () => {
    try {
        const res = await axios.get(route('api.matches.messages.show', props.match.id));
        const incoming = res.data.messages || res.data;
        if (Array.isArray(incoming) && incoming.length !== chatMessages.value.length) {
            chatMessages.value = incoming;
            scrollToBottom();
        }
    } catch (e) {
        console.error('Error refrescando mensajes:', e);
    }
};

const sendMessage = async () => {
    if (!newMessage.value.trim() || sendingMessage.value) return;

    // Bloqueo preventivo si el plan del proyecto no tiene chat en tiempo real
    if (!props.membershipCapabilities?.can_use_realtime_chat) {
        openProModal('el chat directo en tiempo real');
        return;
    }

    sendingMessage.value = true;
    const text = newMessage.value;
    newMessage.value = '';

    try {
        const res = await axios.post(route('api.matches.messages.store', props.match.id), { text });
        const saved = res.data;
        if (saved && saved.id) {
            chatMessages.value.push(saved);
        } else {
            await fetchMessages();
        }
        scrollToBottom();
    } catch (e) {
        newMessage.value = text;
        if (e.response?.status === 403 && e.response?.data?.upgrade_required) {
            openProModal(e.response.data.feature_name || 'el chat directo en tiempo real');
            return;
        }
        const msg = e.response?.data?.message || 'No se pudo enviar el mensaje.';
        alert(msg);
    } finally {
        sendingMessage.value = false;
    }
};

// --- DESCARGA DE CONTRATO PDF (FREEMIUM) ---
const handleDownloadContract = () => {
    if (props.membershipCapabilities?.contract_access !== 'full') {
        openProModal('el contrato completo');
        return;
    }
    window.open(route('matches.contract.download', props.match.id), '_blank');
};

// --- PROPUESTA DE TÉRMINOS ---
const termsForm = ref({
    proposed_price: props.match.proposed_price || '',
    proposed_duration_days: props.match.proposed_duration_days || ''
});
const savingTerms = ref(false);

const submitTerms = () => {
    savingTerms.value = true;
    router.post(route('matches.proposeTerms', props.match.id), termsForm.value, {
        preserveScroll: true,
        onFinish: () => { savingTerms.value = false; }
    });
};

// --- TABLA DE SPLITS (100%) ---
const squadMembers = computed(() => {
    return props.members.length ? props.members : (props.match.squad?.members || []);
});

const buildSplitRows = () =>
    squadMembers.value.map(member => {
        const existing = props.splits.find(s => Number(s.user_id) === Number(member.id));
        return {
            user_id: member.id,
            name: `${member.name} ${member.last_name || ''}`.trim(),
            percentage: existing ? Number(existing.percentage) : 0,
            status: existing ? existing.status : 'pending',
            savedInDb: Boolean(existing)
        };
    });
const splitRows = ref(buildSplitRows());

watch(
    () => props.splits,
    () => {
        splitRows.value = buildSplitRows();
    },
    { deep: true }
);

const totalSplitPercentage = computed(() =>
    splitRows.value.reduce((acc, row) => acc + (Number(row.percentage) || 0), 0)
);

const savingSplits = ref(false);
const saveSplits = () => {
    if (Math.round(totalSplitPercentage.value) !== 100) {
        alert('La distribución entre los miembros debe sumar exactamente 100%.');
        return;
    }
    savingSplits.value = true;
    router.post(route('projects.splits.store', props.match.project_id), {
        splits: splitRows.value.map(r => ({ user_id: r.user_id, percentage: r.percentage }))
    }, {
        preserveScroll: true,
        onFinish: () => { savingSplits.value = false; }
    });
};

const acceptingSplit = ref(false);
const acceptMySplit = () => {
    acceptingSplit.value = true;
    router.post(route('projects.splits.accept', props.match.project_id), {}, {
        preserveScroll: true,
        onFinish: () => { acceptingSplit.value = false; }
    });
};

// --- FIRMA DIGITAL DEL CONTRATO ---
const signing = ref(false);
const isContractSigned = computed(() => props.match.status === 'contract_signed');

const userAlreadySigned = computed(() => {
    if (props.isClient) return props.match.client_accepted;
    if (props.isSquadLeader) return props.match.squad_accepted;
    return false;
});

const signContract = () => {
    if (!confirm('¿Confirmas los términos actuales y deseas firmar el contrato legal?')) return;
    signing.value = true;
    const role = props.isClient ? 'client' : 'squad';
    router.post(route('matches.approve', props.match.id), {
        role,
        validated_role: role
    }, {
        preserveScroll: true,
        onFinish: () => { signing.value = false; }
    });
};

onMounted(() => {
    scrollToBottom();
    if (canNegotiate.value && props.membershipCapabilities?.can_use_realtime_chat) {
        pollingInterval = setInterval(fetchMessages, 4000);
    }
});

onUnmounted(() => {
    if (pollingInterval) clearInterval(pollingInterval);
});
</script>

<template>
    <Head :title="`Negociación: ${match.project?.title || 'Proyecto'}`" />

    <SectionTitle
        :title="`SALA DE NEGOCIACIÓN — ${match.project?.title || 'PROYECTO'}`"
        :subtitle="`Squad: ${match.squad?.squad_name || match.squad?.name || 'Equipo'} • Acuerda precio, tiempos y firma el contrato`"
    />

    <!-- BANNER DE CONTRATO FIRMADO + ACCESO A PDF Y ANTICIPO ESCROW -->
    <div v-if="isContractSigned" class="mb-6 bg-emerald-50 border-2 border-emerald-500 rounded-xl p-5 flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <span class="inline-block bg-emerald-600 text-white text-xs font-black uppercase px-2.5 py-1 rounded mb-1">
                Contrato Firmado ✓
            </span>
            <h3 class="text-lg font-black text-slate-900">Acuerdo cerrado por ${{ match.proposed_price }} ({{ match.proposed_duration_days }} días)</h3>
            <p class="text-sm text-slate-600">El contrato legal PDF ya fue generado. El cliente debe depositar el anticipo del 50% en Escrow para iniciar.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button
                type="button"
                @click="handleDownloadContract"
                class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition cursor-pointer"
            >
                <span>Ver / Descargar Contrato PDF</span>
                <span
                    v-if="membershipCapabilities?.contract_access !== 'full'"
                    class="text-[10px] font-black uppercase bg-white/20 px-1.5 py-0.5 rounded"
                >
                    PRO
                </span>
            </button>
            <a
                v-if="isClient && initialMilestoneId"
                :href="route('milestones.checkout', initialMilestoneId)"
                class="px-5 py-2.5 bg-[#2D6A4F] hover:bg-[#1b4332] text-white font-black text-sm rounded-lg shadow transition-colors"
            >
                Depositar Anticipo 50% (Escrow) →
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- COLUMNA IZQUIERDA: CHAT EN VIVO -->
        <div class="lg:col-span-7 bg-white border-2 border-slate-200 rounded-xl flex flex-col h-[620px]">
            <div class="px-5 py-4 border-b-2 border-slate-100 flex justify-between items-center">
                <div>
                    <h3 class="font-black text-slate-900 uppercase text-sm tracking-wider">Canal Directo de Negociación</h3>
                    <p class="text-xs text-slate-500">Todos los acuerdos quedan registrados para el contrato</p>
                </div>
                <span class="text-xs font-bold px-2.5 py-1 rounded bg-emerald-50 text-[#2D6A4F] border border-emerald-200">
                    {{ isContractSigned ? 'CERRADO' : 'EN NEGOCIACIÓN' }}
                </span>
            </div>

            <!-- AVISO PLAN BÁSICO EN CHAT -->
            <div
                v-if="!membershipCapabilities?.can_use_realtime_chat"
                class="px-5 py-3 bg-rose-50 border-b border-rose-200 flex items-center justify-between gap-3"
            >
                <p class="text-xs text-slate-700 font-medium">
                    El chat directo en tiempo real requiere <strong class="text-[#E85D75]">Plan Pro</strong>. Aún puedes proponer términos y firmar el contrato.
                </p>
                <button
                    type="button"
                    @click="openProModal('el chat directo en tiempo real')"
                    class="shrink-0 px-3 py-1 bg-[#E85D75] hover:bg-[#d94f6a] text-white text-[11px] font-black uppercase tracking-wider rounded transition-colors cursor-pointer"
                >
                    Desbloquear
                </button>
            </div>

            <!-- LISTA DE MENSAJES -->
            <div ref="chatBoxRef" class="flex-1 overflow-y-auto p-5 space-y-3 bg-slate-50/50">
                <div v-if="chatMessages.length === 0" class="text-center text-slate-400 text-sm py-12">
                    Aún no hay mensajes. Inicia la conversación para acordar alcance, precio y plazo.
                </div>

                <div
                    v-for="msg in chatMessages"
                    :key="msg.id"
                    class="flex flex-col"
                    :class="msg.sender_id === currentUser.id ? 'items-end' : 'items-start'"
                >
                    <span class="text-[11px] font-bold text-slate-400 mb-1 px-1">
                        {{ msg.sender_id === currentUser.id ? 'Tú' : (msg.sender?.name || 'Contraparte') }}
                    </span>
                    <div
                        class="max-w-[80%] px-4 py-2.5 rounded-2xl text-sm leading-relaxed"
                        :class="msg.sender_id === currentUser.id
                            ? 'bg-[#2D6A4F] text-white rounded-br-none'
                            : 'bg-white border border-slate-200 text-slate-800 rounded-bl-none shadow-sm'"
                    >
                        {{ msg.text }}
                    </div>
                </div>
            </div>

            <!-- INPUT DE MENSAJE -->
            <form @submit.prevent="sendMessage" v-if="canNegotiate" class="p-4 border-t-2 border-slate-100 bg-white flex gap-3">
                <input
                    v-model="newMessage"
                    type="text"
                    :placeholder="membershipCapabilities?.can_use_realtime_chat ? 'Escribe una propuesta o mensaje...' : 'Mejora a Plan Pro para escribir en el chat en vivo...'"
                    @focus="!membershipCapabilities?.can_use_realtime_chat && openProModal('el chat directo en tiempo real')"
                    class="flex-1 rounded-lg border-slate-300 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]"
                />
                <button
                    type="submit"
                    :disabled="sendingMessage || !newMessage.trim()"
                    class="px-5 py-2.5 bg-[#2D6A4F] hover:bg-[#1b4332] disabled:opacity-50 text-white font-bold text-sm rounded-lg transition-colors"
                >
                    Enviar
                </button>
            </form>
        </div>

        <!-- COLUMNA DERECHA: TÉRMINOS, SPLITS Y FIRMA -->
        <div class="lg:col-span-5 space-y-6">
            <!-- 1. PROPUESTA DE TÉRMINOS -->
            <div class="bg-white border-2 border-slate-200 rounded-xl p-5">
                <h3 class="font-black text-slate-900 uppercase text-sm tracking-wider mb-1">1. Términos del Contrato</h3>
                <p class="text-xs text-slate-500 mb-4">Cualquier cambio reinicia las firmas para ambas partes.</p>

                <form @submit.prevent="submitTerms" class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Precio Total ($ USD)</label>
                            <input
                                v-model="termsForm.proposed_price"
                                type="number"
                                step="0.01"
                                min="1"
                                :disabled="isContractSigned || !canNegotiate"
                                required
                                class="w-full rounded-lg border-slate-300 text-sm font-bold"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Duración (Días)</label>
                            <input
                                v-model="termsForm.proposed_duration_days"
                                type="number"
                                min="1"
                                :disabled="isContractSigned || !canNegotiate"
                                required
                                class="w-full rounded-lg border-slate-300 text-sm font-bold"
                            />
                        </div>
                    </div>

                    <button
                        v-if="!isContractSigned && canNegotiate"
                        type="submit"
                        :disabled="savingTerms"
                        class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider rounded-lg transition-colors"
                    >
                        {{ savingTerms ? 'Actualizando...' : 'Proponer / Actualizar Términos' }}
                    </button>
                </form>
            </div>

            <!-- 2. DISTRIBUCIÓN DE SPLITS (100%) -->
            <div v-if="splitRows.length > 0" class="bg-white border-2 border-slate-200 rounded-xl p-5">
                <div class="flex justify-between items-center mb-1">
                    <h3 class="font-black text-slate-900 uppercase text-sm tracking-wider">2. Reparto del Squad (Splits)</h3>
                    <span
                        class="text-xs font-black px-2 py-0.5 rounded"
                        :class="Math.round(totalSplitPercentage) === 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'"
                    >
                        Total: {{ totalSplitPercentage }}%
                    </span>
                </div>
                <p class="text-xs text-slate-500 mb-4">Debe sumar 100% y estar aceptado antes de que el líder firme.</p>

                <div class="space-y-2.5 mb-4">
                    <div v-for="row in splitRows" :key="row.user_id" class="flex items-center justify-between gap-3 bg-slate-50 p-2.5 rounded-lg border border-slate-200">
                        <div>
                            <p class="text-sm font-bold text-slate-800">{{ row.name }}</p>
                            <span class="text-[11px] uppercase font-bold" :class="row.status === 'accepted' ? 'text-emerald-600' : 'text-amber-600'">
                                {{ row.status === 'accepted' ? 'Aceptado ✓' : 'Pendiente' }}
                            </span>
                            <button
                                v-if="!isContractSigned && Number(row.user_id) === Number(currentUser?.id) && row.savedInDb && row.status !== 'accepted'"
                                type="button"
                                @click="acceptMySplit"
                                :disabled="acceptingSplit"
                                class="block mt-1.5 px-3 py-1 bg-[#2D6A4F] hover:bg-[#1b4332] disabled:opacity-50 text-white font-bold text-xs uppercase rounded transition-colors"
                            >
                                {{ acceptingSplit ? 'Aceptando...' : `Aceptar mi ${row.percentage}%` }}
                            </button>
                        </div>
                        <div class="flex items-center gap-1">
                            <input
                                v-model.number="row.percentage"
                                type="number"
                                min="0"
                                max="100"
                                :disabled="!isSquadLeader || isContractSigned"
                                class="w-20 rounded border-slate-300 text-right text-sm font-bold"
                            />
                            <span class="text-sm font-bold text-slate-500">%</span>
                        </div>
                    </div>
                </div>

                <button
                    v-if="isSquadLeader && !isContractSigned"
                    @click="saveSplits"
                    :disabled="savingSplits || Math.round(totalSplitPercentage) !== 100"
                    class="w-full py-2.5 bg-amber-500 hover:bg-amber-600 disabled:opacity-50 text-white font-bold text-xs uppercase tracking-wider rounded-lg transition-colors"
                >
                    {{ savingSplits ? 'Guardando...' : 'Guardar Distribución (100%)' }}
                </button>
            </div>

            <!-- 3. FIRMA DIGITAL Y ESTADO DE ACEPTACIÓN -->
            <div class="bg-white border-2 border-slate-200 rounded-xl p-5">
                <h3 class="font-black text-slate-900 uppercase text-sm tracking-wider mb-3">3. Firma Digital del Acuerdo</h3>

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="p-3 rounded-lg border" :class="match.client_accepted ? 'bg-emerald-50 border-emerald-300' : 'bg-slate-50 border-slate-200'">
                        <p class="text-xs font-bold text-slate-500 uppercase">Cliente</p>
                        <p class="text-sm font-black mt-0.5" :class="match.client_accepted ? 'text-emerald-700' : 'text-slate-600'">
                            {{ match.client_accepted ? 'Firmado ✓' : 'Pendiente' }}
                        </p>
                    </div>
                    <div class="p-3 rounded-lg border" :class="match.squad_accepted ? 'bg-emerald-50 border-emerald-300' : 'bg-slate-50 border-slate-200'">
                        <p class="text-xs font-bold text-slate-500 uppercase">Líder Squad</p>
                        <p class="text-sm font-black mt-0.5" :class="match.squad_accepted ? 'text-emerald-700' : 'text-slate-600'">
                            {{ match.squad_accepted ? 'Firmado ✓' : 'Pendiente' }}
                        </p>
                    </div>
                </div>

                <button
                    v-if="!isContractSigned && (isClient || isSquadLeader)"
                    @click="signContract"
                    :disabled="signing || userAlreadySigned || !match.proposed_price || !match.proposed_duration_days"
                    class="w-full py-3 bg-[#2D6A4F] hover:bg-[#1b4332] disabled:opacity-50 text-white font-black text-sm uppercase tracking-wider rounded-lg shadow transition-colors"
                >
                    <span v-if="userAlreadySigned">Ya firmaste (Esperando contraparte)</span>
                    <span v-else-if="signing">Procesando firma y PDF...</span>
                    <span v-else>Aceptar Términos y Firmar Contrato</span>
                </button>
            </div>
        </div>
    </div>

    <ProUpgradeModal
        :is-open="showProModal"
        :feature-name="proFeatureName"
        route-name="client.pricing"
        @close="showProModal = false"
    />
</template>