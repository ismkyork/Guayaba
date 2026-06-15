<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { ref, onMounted, nextTick } from 'vue';
import axios from 'axios';

defineOptions({ layout: DashboardLayout });

const tickets = ref([]);
const activeTicketId = ref(null);
const messages = ref([]);
const newMessage = ref('');
const chatContainer = ref(null);

const fetchTickets = async () => {
    try {
        const response = await axios.get('/api/admin/support/tickets');
        tickets.value = response.data;
    } catch (error) {
        console.error('Error fetching tickets', error);
    }
};

const selectTicket = async (ticket) => {
    // Unsubscribe from previous ticket channel
    if (activeTicketId.value && window.Echo) {
        window.Echo.leave(`support.ticket.${activeTicketId.value}`);
    }

    activeTicketId.value = ticket.id;
    try {
        const response = await axios.get(`/api/admin/support/tickets/${ticket.id}/messages`);
        messages.value = response.data;
        scrollToBottom();

        // Subscribe to new ticket channel
        if (window.Echo) {
            window.Echo.private(`support.ticket.${ticket.id}`)
                .listen('TicketMessageCreated', (e) => {
                    if (e.message.role !== 'admin') {
                        messages.value.push(e.message);
                        scrollToBottom();
                    }
                });
        }
    } catch (error) {
        console.error('Error fetching messages', error);
    }
};

const sendMessage = async () => {
    if (!newMessage.value.trim() || !activeTicketId.value) return;

    const text = newMessage.value;
    newMessage.value = '';

    try {
        const response = await axios.post(`/support/tickets/${activeTicketId.value}/messages`, {
            text: text
        });
        messages.value.push(response.data.message);
        scrollToBottom();
    } catch (error) {
        console.error('Error sending message', error);
    }
};

const scrollToBottom = async () => {
    await nextTick();
    if (chatContainer.value) {
        chatContainer.value.scrollTop = chatContainer.value.scrollHeight;
    }
};

onMounted(() => {
    fetchTickets();
});
</script>

<template>
    <Head title="Soporte | Admin Inbox" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">BANDEJA DE SOPORTE</h1>
        <p class="text-gray-500 font-mono mt-2">ATENCION HUMANA A USUARIOS</p>
    </div>

    <div class="flex gap-4 h-[600px]">
        <!-- Sidebar: Lista de Tickets -->
        <div class="w-1/3 bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4 overflow-y-auto">
            <h2 class="text-green-500 font-mono mb-4">TICKETS ACTIVOS</h2>
            <div class="space-y-2">
                <button
                    v-for="ticket in tickets"
                    :key="ticket.id"
                    @click="selectTicket(ticket)"
                    :class="['w-full text-left p-3 border-2 font-mono text-sm transition', activeTicketId === ticket.id ? 'border-green-500 bg-green-500/10 text-white' : 'border-gray-700 text-gray-400 hover:border-gray-500']"
                >
                    <div class="font-bold">Ticket #{{ ticket.id }}</div>
                    <div class="text-xs mt-1">Usuario: {{ ticket.user?.name || 'Desconocido' }}</div>
                    <div class="text-xs mt-1">Estado: <span :class="ticket.status === 'open' ? 'text-yellow-500' : 'text-green-500'">{{ ticket.status }}</span></div>
                </button>
            </div>
            <div v-if="tickets.length === 0" class="text-gray-500 text-sm font-mono mt-4">NO HAY TICKETS.</div>
        </div>

        <!-- Panel Principal: Chat del Ticket -->
        <div class="w-2/3 bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6 flex flex-col">
            <div v-if="!activeTicketId" class="flex-1 flex items-center justify-center">
                <p class="text-gray-500 font-mono">SELECCIONA UN TICKET PARA VER EL HISTORIAL</p>
            </div>

            <template v-else>
                <div class="flex justify-between items-center mb-4 border-b border-gray-700 pb-2">
                    <h3 class="text-white font-mono font-bold">Ticket #{{ activeTicketId }}</h3>
                </div>

                <div class="flex-1 overflow-y-auto mb-4 space-y-3 p-4 border border-gray-800" ref="chatContainer">
                    <div v-for="msg in messages" :key="msg.id" :class="['flex', msg.role === 'admin' ? 'justify-end' : 'justify-start']">
                        <div :class="['p-3 max-w-md bg-gray-900/80 border-2 rounded',
                            msg.role === 'admin' ? 'border-green-500 text-green-400' :
                            (msg.role === 'model' ? 'border-gray-500 text-gray-300' : 'border-blue-500 text-blue-400')]">
                            <div class="text-xs opacity-50 mb-1 font-bold uppercase">{{ msg.role }}</div>
                            <p class="text-sm font-mono whitespace-pre-wrap">{{ msg.text }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex gap-2">
                    <input
                        v-model="newMessage"
                        @keyup.enter="sendMessage"
                        type="text"
                        placeholder="ESCRIBE TU RESPUESTA AL USUARIO..."
                        class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500"
                    >
                    <button
                        @click="sendMessage"
                        class="px-6 py-3 bg-green-500 text-black font-black hover:bg-green-400 border-2 border-green-500 transition disabled:opacity-50"
                        :disabled="!newMessage.trim()"
                    >ENVIAR</button>
                </div>
            </template>
        </div>
    </div>
</template>