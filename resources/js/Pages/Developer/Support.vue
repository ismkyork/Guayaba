<script setup>
import { ref, nextTick, onMounted, watch } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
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

// --- MAGIA PARA QUE NO SE BORRE AL RECARGAR ---
onMounted(() => {
    // 1. Intentar recuperar datos guardados en el navegador
    const guardado = localStorage.getItem('soporte_historial');
    const ticketGuardado = localStorage.getItem('soporte_ticket');

    // 2. Restaurar mensajes o cargar los por defecto
    if (guardado) {
        messages.value = JSON.parse(guardado);
    } else {
        messages.value = [
            { role: 'model', text: 'HOLA. SOY TU ASISTENTE TECNICO. ¿EN QUE PUEDO AYUDARTE?' },
            { role: 'system', text: 'PUEDO AYUDARTE A:\n- VER EL CONTRATO\n- REPORTAR BUGS\n- CONTACTAR SOPORTE HUMANO (Escribe "admin")' }
        ];
    }

    // 3. Si había un ticket activo, restaurar el modo humano y reconectar la radio
    if (ticketGuardado) {
        ticketId.value = ticketGuardado;
        modoHumano.value = true;
        iniciarRadarReverb(ticketGuardado); 
    }
    
    // Bajar el scroll al inicio
    scrollToBottom();
});

// Guardar automáticamente en el navegador cada vez que cambian los mensajes
watch(messages, (nuevosMensajes) => {
    localStorage.setItem('soporte_historial', JSON.stringify(nuevosMensajes));
}, { deep: true });

// Guardar el ID del ticket cuando se cree uno nuevo
watch(ticketId, (nuevoTicket) => {
    if (nuevoTicket) {
        localStorage.setItem('soporte_ticket', nuevoTicket);
    }
});
// ----------------------------------------------

const scrollToBottom = async () => {
    await nextTick();
    if (chatBody.value) {
        chatBody.value.scrollTop = chatBody.value.scrollHeight;
    }
};

const iniciarRadarReverb = (id) => {
    if (window.Echo) {
        // Asegurarse de no suscribirse dos veces al mismo canal
        window.Echo.leave(`support-ticket.${id}`);
        
        window.Echo.private(`support-ticket.${id}`)
            .listen('TicketMessageCreated', (e) => {
                console.log('¡Radar Reverb Activado!', e);
                // Extraer el texto de forma segura
                const textoMensaje = e.message?.text || e.text || e.message; 
                messages.value.push({ role: 'admin', text: textoMensaje });
                scrollToBottom();
            });
    } else {
        console.warn("Laravel Echo no está disponible. Revisa tu bootstrap.js");
    }
};

const checkHandoffTriggers = (text) => {
    const textLower = text.toLowerCase();
    const triggers = ['humano', 'asesor', 'soporte', 'admin'];

    if (messages.value.length > 6 || triggers.some(trigger => textLower.includes(trigger))) {
        contactRealSupport();
        return true; // Se activó el handoff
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

        messages.value.push({ role: 'system', text: 'INICIANDO PROTOCOLO DE TRANSFERENCIA... CONECTANDO CON ADMIN.' });

        // Encender el radar de WebSockets
        iniciarRadarReverb(ticketId.value);

    } catch (error) {
        console.error('Handoff error:', error);
        messages.value.push({ role: 'system', text: 'ERROR AL CONTACTAR SOPORTE. INTENTA DE NUEVO.' });
    } finally {
        isConnecting.value = false;
        await scrollToBottom();
    }
};

const sendMessage = async () => {
    const text = newMessage.value.trim();
    if (!text) return;

    // Agregar mensaje del usuario a la pantalla
    messages.value.push({ role: 'user', text });
    newMessage.value = '';
    await scrollToBottom();

    // Si no estamos en modo humano, verificar si el usuario quiere saltar la IA
    if (!modoHumano.value) {
        const handoffTriggered = checkHandoffTriggers(text);
        if (handoffTriggered) return; // Detener aquí para no llamar a Gemini
    }

    try {
        if (modoHumano.value && ticketId.value) {
            // Enviar mensaje al humano a través del backend
            await axios.post(`/support-tickets/${ticketId.value}/messages`, {
                text: text
            });
        } else {
            // IA Normal (Gemini)
            const response = await axios.post('/chatbot/message', {
                message: text,
                history: messages.value.slice(0, -1)
            });

            if (response.data && response.data.reply) {
                messages.value.push({ role: 'model', text: response.data.reply });
            }
        }
    } catch (error) {
        console.error('Chat error:', error);
        messages.value.push({ role: 'system', text: 'ERROR DEL SERVIDOR. CONEXION RECHAZADA.' });
    } finally {
        await scrollToBottom();
    }
};

// --- NUEVA FUNCIÓN PARA LIMPIAR EL CHAT ---
const limpiarChat = () => {
    if (confirm('¿Seguro que deseas borrar el historial y empezar de nuevo?')) {
        localStorage.removeItem('soporte_historial');
        localStorage.removeItem('soporte_ticket');
        window.location.reload(); // Recarga la página para reiniciar todas las variables
    }
};
</script>

<template>
    <Head title="Soporte IA | Admin" />

    <div class="bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6">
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
            <div ref="chatBody" class="flex-1 overflow-y-auto mb-4 space-y-3 border-2 border-gray-700 p-4 bg-gray-900/30">
                
                <div v-for="(msg, index) in messages" :key="index" :class="['flex', msg.role === 'user' ? 'justify-end' : 'justify-start']">
                    <div v-if="msg.role === 'model'" class="border-2 border-green-500 p-3 max-w-md bg-gray-900/80">
                        <p class="text-green-500 text-sm font-mono whitespace-pre-line">{{ msg.text }}</p>
                    </div>
                    
                    <div v-else-if="msg.role === 'system'" class="border-2 border-red-500 p-3 max-w-md bg-gray-900/80">
                        <p class="text-red-500 text-sm font-mono whitespace-pre-line">{{ msg.text }}</p>
                    </div>

                    <div v-else-if="msg.role === 'admin'" class="border-2 border-purple-500 p-3 max-w-md bg-gray-900/80 shadow-[0_0_10px_rgba(168,85,247,0.5)]">
                        <p class="text-purple-400 text-sm font-mono whitespace-pre-line">[ADMIN]: {{ msg.text }}</p>
                    </div>

                    <div v-else class="border-2 border-blue-500 p-3 max-w-md bg-gray-900/80 text-right">
                        <p class="text-blue-400 text-sm font-mono whitespace-pre-line">{{ msg.text }}</p>
                    </div>
                </div>

            </div>

            <div class="flex gap-2">
                <input 
                    v-model="newMessage" 
                    @keyup.enter="sendMessage" 
                    :disabled="isConnecting"
                    type="text" 
                    placeholder="ESCRIBE TU MENSAJE..." 
                    class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500 disabled:opacity-50"
                >
                <button 
                    @click="sendMessage" 
                    :disabled="isConnecting || !newMessage.trim()"
                    class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ isConnecting ? '...' : 'ENVIAR' }}
                </button>
            </div>
            
            <div class="flex gap-4 mt-4">
                <button class="text-gray-500 text-xs font-mono border border-gray-700 px-3 py-1 hover:text-green-500 transition">VER CONTRATO</button>
                <button class="text-gray-500 text-xs font-mono border border-gray-700 px-3 py-1 hover:text-green-500 transition">DOCUMENTACION</button>
                
                <button @click="limpiarChat" class="ml-auto text-red-500 text-xs font-mono border border-red-900 px-3 py-1 hover:bg-red-900/30 transition">
                    TERMINAR / LIMPIAR CHAT
                </button>
            </div>
        </div>
    </div>
</template>