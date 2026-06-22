<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import axios from 'axios';

defineOptions({ layout: DashboardLayout });

const tickets = ref([]);
const selectedTicket = ref(null);
const messages = ref([]);
const newMessage = ref('');
const chatBody = ref(null);

const fetchTickets = async () => {
    try {
        const response = await axios.get('/api/support-tickets');
        tickets.value = response.data;
    } catch (error) {
        console.error('Error fetching tickets:', error);
    }
};

const selectTicket = async (ticket) => {
    selectedTicket.value = ticket;
    try {
        const response = await axios.get(`/support-tickets/${ticket.id}`);
        messages.value = response.data;
        scrollToBottom();

        // Suscribirse al canal del ticket para mensajes en tiempo real
        if (window.Echo) {
            window.Echo.leaveAll(); // Leave previous channels
            window.Echo.private(`support.ticket.${ticket.id}`)
                .listen('TicketMessageCreated', (e) => {
                    messages.value.push(e.message);
                    scrollToBottom();
                });
        }
    } catch (error) {
        console.error('Error fetching messages:', error);
    }
};

const scrollToBottom = async () => {
    await nextTick();
    if (chatBody.value) {
        chatBody.value.scrollTop = chatBody.value.scrollHeight;
    }
};

const sendMessage = async () => {
    const text = newMessage.value.trim();
    if (!text || !selectedTicket.value) return;

    try {
        const response = await axios.post(`/support-tickets/${selectedTicket.value.id}/messages`, {
            text: text
        });

        messages.value.push(response.data);
        newMessage.value = '';
        scrollToBottom();
    } catch (error) {
        console.error('Error sending message:', error);
    }
};

onMounted(() => {
    fetchTickets();
});
</script>

<template>
    <Head title="Soporte | Admin" />

    <div class="mb-8 border-l-4 border-green-500 pl-4">
        <h1 class="text-white font-black text-4xl tracking-tighter">SOPORTE HUMANO</h1>
        <p class="text-gray-500 font-mono mt-2">ATENCIÓN EN TIEMPO REAL</p>
    </div>

    <div class="flex flex-col md:flex-row gap-6 h-[600px]">
        <!-- Sidebar - Tickets List -->
        <div class="w-full md:w-1/3 bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-4 flex flex-col overflow-y-auto">
            <h2 class="text-green-500 font-mono font-bold mb-4 border-b border-gray-700 pb-2">TICKETS ACTIVOS</h2>
            <div v-if="tickets.length === 0" class="text-gray-500 font-mono text-sm">NO HAY TICKETS.</div>
            <ul class="space-y-2">
                <li v-for="ticket in tickets" :key="ticket.id">
                    <button
                        @click="selectTicket(ticket)"
                        :class="['w-full text-left p-3 border font-mono text-sm transition',
                            selectedTicket && selectedTicket.id === ticket.id
                            ? 'border-green-500 bg-gray-800 text-white'
                            : 'border-gray-700 text-gray-400 hover:border-green-500 hover:text-white']"
                    >
                        <div class="flex justify-between">
                            <span>Ticket #{{ ticket.id }}</span>
                            <span :class="ticket.status === 'open' ? 'text-green-500' : 'text-gray-500'">{{ ticket.status }}</span>
                        </div>
                        <div class="text-xs text-gray-500 mt-1 truncate">
                            Usuario: {{ ticket.user?.name || 'Anon' }}
                        </div>
                    </button>
                </li>
            </ul>
        </div>

        <!-- Main Panel - Chat Interface -->
        <div class="w-full md:w-2/3 bg-gray-900/60 backdrop-blur-sm border-2 border-gray-700 p-6 flex flex-col relative">
            <div v-if="!selectedTicket" class="absolute inset-0 flex items-center justify-center bg-gray-900/80 z-10">
                <p class="text-green-500 font-mono">SELECCIONA UN TICKET PARA INICIAR EL CHAT</p>
            </div>

            <div class="flex-1 overflow-y-auto mb-4 space-y-3 border border-gray-800 p-4" ref="chatBody">
                <div v-for="(msg, index) in messages" :key="index" :class="['flex', msg.role === 'support' ? 'justify-end' : 'justify-start']">
                    <div :class="['border-2 p-3 max-w-lg bg-gray-900/80', msg.role === 'support' ? 'border-green-500' : 'border-gray-500']">
                        <p :class="['text-sm', msg.role === 'support' ? 'text-green-500' : 'text-gray-300']">{{ msg.text }}</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-2">
                <input
                    v-model="newMessage"
                    @keyup.enter="sendMessage"
                    type="text"
                    placeholder="ESCRIBE TU MENSAJE..."
                    class="flex-1 px-4 py-3 bg-gray-900 border-2 border-gray-700 text-white placeholder-gray-600 font-mono focus:outline-none focus:border-green-500"
                    :disabled="!selectedTicket"
                >
                <button
                    @click="sendMessage"
                    class="px-6 py-3 bg-green-500 text-black font-black hover:bg-red-500 border-2 border-green-500 hover:border-red-500 transition disabled:opacity-50"
                    :disabled="!selectedTicket || !newMessage.trim()"
                >
                    ENVIAR
                </button>
            </div>
        </div>
    </div>
</template>