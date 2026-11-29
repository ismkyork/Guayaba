<script setup>
import { ref, nextTick, onMounted, onUnmounted, watch } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import ActionButton from '@/Components/ActionButton.vue';
import axios from 'axios';

defineOptions({ layout: DashboardLayout });

// Estado de la sala de chat
const messages = ref([]);
const newMessage = ref('');
const chatBody = ref(null);

// Estado de la conexión
const modoHumano = ref(false);
const ticketId = ref(null);
const isConnecting = ref(false);
let pollingInterval = null;

const getCurrentTime = () => {
    const now = new Date();
    return now.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
};

const formatTime = (isoString) => {
    if (!isoString) return getCurrentTime();
    return new Date(isoString).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
};

onMounted(() => {
    const guardado = localStorage.getItem('soporte_historial');
    const ticketGuardado = localStorage.getItem('soporte_ticket');

    if (guardado) {
        messages.value = JSON.parse(guardado);
    } else {
        messages.value = [
            {
                role: 'model',
                text: 'Hola. Soy tu asistente técnico. ¿En qué puedo ayudarte?',
                sender: 'Asistente IA',
                time: getCurrentTime()
            },
            {
                role: 'system',
                text: 'Puedo ayudarte a:\n- Ver el contrato\n- Reportar bugs\n- Contactar soporte humano (Escribe "admin")',
                sender: 'Sistema',
                time: getCurrentTime()
            }
        ];
    }

    if (ticketGuardado) {
        ticketId.value = ticketGuardado;
        modoHumano.value = true;
        iniciarSincronizacionTicket(ticketGuardado);
    }

    scrollToBottom();
});

onUnmounted(() => {
    detenerPolling();
});

watch(messages, (nuevosMensajes) => {
    localStorage.setItem('soporte_historial', JSON.stringify(nuevosMensajes));
}, { deep: true });

watch(ticketId, (nuevoTicket) => {
    if (nuevoTicket) {
        localStorage.setItem('soporte_ticket', nuevoTicket);
    }
});

const scrollToBottom = async () => {
    await nextTick();
    if (chatBody.value) {
        chatBody.value.scrollTop = chatBody.value.scrollHeight;
    }
};

const detenerPolling = () => {
    if (pollingInterval) {
        clearInterval(pollingInterval);
        pollingInterval = null;
    }
};

const sincronizarMensajesTicket = async (id) => {
    try {
        const { data } = await axios.get(`/support-tickets/${id}`);
        if (!Array.isArray(data)) return;

        const mapeados = data.map((m) => {
            if (m.role === 'support') {
                return { role: 'admin', text: m.text, sender: 'Admin', time: formatTime(m.created_at) };
            }
            if (m.role === 'system') {
                return { role: 'system', text: m.text, sender: 'Sistema', time: formatTime(m.created_at) };
            }
            return { role: 'user', text: m.text, sender: 'Tú', time: formatTime(m.created_at) };
        });

        if (mapeados.length !== messages.value.length) {
            messages.value = mapeados;
            await scrollToBottom();
        }
    } catch (e) {
        console.error('Error sincronizando ticket:', e);
    }
};

const iniciarSincronizacionTicket = (id) => {
    if (window.Echo) {
        window.Echo.leave(`support-ticket.${id}`);
        window.Echo.private(`support-ticket.${id}`)
            .listen('TicketMessageCreated', () => {
                sincronizarMensajesTicket(id);
            });
    }

    detenerPolling();
    sincronizarMensajesTicket(id);
    pollingInterval = setInterval(() => {
        sincronizarMensajesTicket(id);
    }, 3000);
};

const checkHandoffTriggers = (text) => {
    const textLower = text.toLowerCase();
    const triggers = ['humano', 'asesor', 'soporte', 'admin'];

    if (messages.value.length > 6 || triggers.some(trigger => textLower.includes(trigger))) {
        contactRealSupport();
        return true;
    }
    return false;
};

const contactRealSupport = async () => {
    isConnecting.value = true;
    try {
        const response = await axios.post('/support-tickets', {
            history: messages.value
        });

        ticketId.value = response.data.ticket_id;
        modoHumano.value = true;

        messages.value.push({
            role: 'system',
            text: `Ticket #${ticketId.value} creado. Conectando con soporte humano...`,
            sender: 'Sistema',
            time: getCurrentTime()
        });
        iniciarSincronizacionTicket(ticketId.value);

    } catch (error) {
        console.error('Handoff error:', error);
        messages.value.push({
            role: 'system',
            text: 'Error al contactar soporte. Intenta de nuevo.',
            sender: 'Sistema',
            time: getCurrentTime()
        });
    } finally {
        isConnecting.value = false;
        await scrollToBottom();
    }
};

const sendMessage = async () => {
    const text = newMessage.value.trim();
    if (!text) return;

    const userMessage = {
        role: 'user',
        text: text,
        sender: 'Tú',
        time: getCurrentTime()
    };
    messages.value.push(userMessage);
    newMessage.value = '';
    await scrollToBottom();

    if (!modoHumano.value) {
        const handoffTriggered = checkHandoffTriggers(text);
        if (handoffTriggered) return;
    }

    try {
        if (modoHumano.value && ticketId.value) {
            await axios.post(`/support-tickets/${ticketId.value}/messages`, {
                text: text
            });
            await sincronizarMensajesTicket(ticketId.value);
        } else {
            const response = await axios.post('/chatbot/message', {
                message: text,
                history: messages.value.slice(0, -1)
            });

            if (response.data && response.data.reply) {
                messages.value.push({
                    role: 'model',
                    text: response.data.reply,
                    sender: 'Asistente IA',
                    time: getCurrentTime()
                });
            }
        }
    } catch (error) {
        console.error('Chat error:', error);
        messages.value.push({
            role: 'system',
            text: 'Error del servidor. Conexión rechazada.',
            sender: 'Sistema',
            time: getCurrentTime()
        });
    } finally {
        await scrollToBottom();
    }
};

const limpiarChat = () => {
    if (confirm('¿Seguro que deseas borrar el historial y empezar de nuevo?')) {
        detenerPolling();
        localStorage.removeItem('soporte_historial');
        localStorage.removeItem('soporte_ticket');
        window.location.reload();
    }
};
</script>

<template>
    <Head title="Soporte IA | Developer" />

    <SectionTitle 
        title="Soporte Técnico IA" 
        subtitle="Asistencia 24/7 para desarrolladores"
    />

    <div class="bg-white border-2 border-slate-300 shadow-lg hover:shadow-[0_8px_25px_-8px_rgba(232,93,117,0.15)] transition-all duration-500">
        <div class="p-6">
            <div class="flex flex-col h-[500px]">
                <!-- Mensajes -->
                <div ref="chatBody" class="flex-1 overflow-y-auto mb-4 space-y-3 border-2 border-slate-200 p-4 bg-slate-50/50">
                    <div v-for="(msg, index) in messages" :key="index" :class="['flex', msg.role === 'user' ? 'justify-end' : 'justify-start']">
                        
                        <!-- Mensaje de IA (model) -->
                        <div v-if="msg.role === 'model'" class="border-2 border-[#2D6A4F] p-3 max-w-md bg-white">
                            <p class="text-[10px] text-[#2D6A4F] font-black uppercase tracking-wider mb-1">{{ msg.sender || 'Asistente IA' }} - {{ msg.time || 'Ahora' }}</p>
                            <p class="text-slate-700 text-sm font-bold whitespace-pre-line">{{ msg.text }}</p>
                        </div>
                        
                        <!-- Mensaje de Sistema -->
                        <div v-else-if="msg.role === 'system'" class="border-2 border-slate-300 p-3 max-w-md bg-white">
                            <p class="text-[10px] text-slate-500 font-black uppercase tracking-wider mb-1">{{ msg.sender || 'Sistema' }} - {{ msg.time || 'Ahora' }}</p>
                            <p class="text-slate-700 text-sm font-bold whitespace-pre-line">{{ msg.text }}</p>
                        </div>

                        <!-- Mensaje de Admin (conexión humana) -->
                        <div v-else-if="msg.role === 'admin'" class="border-2 border-violet-400 p-3 max-w-md bg-violet-50">
                            <p class="text-[10px] text-violet-600 font-black uppercase tracking-wider mb-1">{{ msg.sender || 'Admin' }} - {{ msg.time || 'Ahora' }}</p>
                            <p class="text-slate-700 text-sm font-bold whitespace-pre-line">{{ msg.text }}</p>
                        </div>

                        <!-- Mensaje de Usuario (enviado) -->
                        <div v-else class="border-2 border-[#E85D75] p-3 max-w-md bg-rose-50">
                            <p class="text-[10px] text-[#E85D75] font-black uppercase tracking-wider mb-1">{{ msg.sender || 'Tú' }} - {{ msg.time || 'Ahora' }}</p>
                            <p class="text-slate-800 text-sm font-bold whitespace-pre-line">{{ msg.text }}</p>
                        </div>
                    </div>
                </div>

                <!-- Input -->
                <div class="flex gap-2">
                    <input 
                        v-model="newMessage" 
                        @keyup.enter="sendMessage" 
                        :disabled="isConnecting"
                        type="text" 
                        placeholder="Escribe tu mensaje..." 
                        class="flex-1 px-4 py-3 bg-white border-2 border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-[#E85D75] disabled:opacity-50"
                    >
                    <ActionButton 
                        label="Enviar"
                        color="rose"
                        size="lg"
                        :disabled="isConnecting || !newMessage.trim()"
                        @click="sendMessage"
                    />
                </div>
                
                <!-- Acciones rápidas -->
                <div class="flex gap-3 mt-4 flex-wrap">
                    <button class="text-xs font-black uppercase tracking-wider border-2 border-slate-200 text-slate-500 px-3 py-1.5 hover:border-[#2D6A4F] hover:text-[#2D6A4F] hover:bg-emerald-50/30 transition-all duration-300">
                        Ver Contrato
                    </button>
                    <button class="text-xs font-black uppercase tracking-wider border-2 border-slate-200 text-slate-500 px-3 py-1.5 hover:border-[#2D6A4F] hover:text-[#2D6A4F] hover:bg-emerald-50/30 transition-all duration-300">
                        Documentación
                    </button>
                    <button @click="limpiarChat" class="ml-auto text-xs font-black uppercase tracking-wider border-2 border-rose-200 text-rose-500 px-3 py-1.5 hover:border-rose-400 hover:bg-rose-50/30 transition-all duration-300">
                        Terminar / Limpiar Chat
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>