<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue';
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import SectionTitle from '@/Components/Dashboards/SectionTitle.vue';
import StatusBadge from '@/Components/Dashboards/StatusBadge.vue';
import ActionButton from '@/Components/ActionButton.vue';
import axios from 'axios';

defineOptions({ layout: DashboardLayout });

const tickets = ref([]);
const selectedTicket = ref(null);
const messages = ref([]);
const newMessage = ref('');
const chatBody = ref(null);

let ticketsPolling = null;
let messagesPolling = null;

const fetchTickets = async () => {
    try {
        const response = await axios.get('/api/support-tickets');
        tickets.value = Array.isArray(response.data) ? response.data : [];
    } catch (error) {
        console.error('Error fetching tickets:', error);
    }
};

const fetchMessages = async (ticketId) => {
    try {
        const response = await axios.get(`/support-tickets/${ticketId}`);
        if (Array.isArray(response.data) && response.data.length !== messages.value.length) {
            messages.value = response.data;
            scrollToBottom();
        }
    } catch (error) {
        console.error('Error fetching messages:', error);
    }
};

const selectTicket = async (ticket) => {
    if (selectedTicket.value && selectedTicket.value.id !== ticket.id && window.Echo) {
        window.Echo.leave(`support-ticket.${selectedTicket.value.id}`);
    }

    selectedTicket.value = ticket;
    messages.value = [];

    if (messagesPolling) {
        clearInterval(messagesPolling);
        messagesPolling = null;
    }

    await fetchMessages(ticket.id);

    if (window.Echo) {
        window.Echo.private(`support-ticket.${ticket.id}`)
            .listen('TicketMessageCreated', (e) => {
                if (e.message.role !== 'support') {
                    messages.value.push(e.message);
                    scrollToBottom();
                }
            });
    }

    // Polling cada 3 segundos para entornos cPanel sin Reverb
    messagesPolling = setInterval(() => {
        if (selectedTicket.value) {
            fetchMessages(selectedTicket.value.id);
        }
    }, 3000);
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

const closeTicket = async () => {
    if (!selectedTicket.value || selectedTicket.value.status === 'closed') return;

    if (!confirm('¿Estás seguro de que quieres cerrar este ticket?')) return;

    try {
        const response = await axios.post(`/support-tickets/${selectedTicket.value.id}/close`);

        selectedTicket.value.status = 'closed';
        const tIndex = tickets.value.findIndex(t => t.id === selectedTicket.value.id);
        if (tIndex !== -1) tickets.value[tIndex].status = 'closed';

        messages.value.push(response.data.message);
        scrollToBottom();
    } catch (error) {
        console.error('Error cerrando el ticket:', error);
    }
};

onMounted(() => {
    fetchTickets();
    ticketsPolling = setInterval(fetchTickets, 5000);
});

onUnmounted(() => {
    if (ticketsPolling) clearInterval(ticketsPolling);
    if (messagesPolling) clearInterval(messagesPolling);
});
</script>

<template>
    <Head title="Soporte | Admin" />

    <SectionTitle 
        title="Agente de Soporte" 
        subtitle="Atención en Tiempo Real"
    />

    <div class="flex flex-col md:flex-row gap-6 h-[600px]">
        <!-- Lista de Tickets -->
        <div class="w-full md:w-1/3 bg-white border-2 border-slate-300 shadow-lg transition-all duration-500 flex flex-col overflow-hidden">
            <div class="bg-slate-900 border-b-2 border-slate-300 p-4">
                <h2 class="text-white font-bold text-xl tracking-tighter uppercase">Tickets Activos</h2>
            </div>
            <div class="flex-1 overflow-y-auto p-4 space-y-2 bg-slate-50/30 flex flex-col">
                <div v-if="tickets.length === 0" class="flex-1 flex items-center justify-center">
                    <p class="text-slate-500 font-black uppercase tracking-wider text-center">No hay tickets</p>
                </div>
                <button
                    v-for="ticket in tickets"
                    :key="ticket.id"
                    @click="selectTicket(ticket)"
                    class="w-full text-left p-3 border-2 transition-all duration-300"
                    :class="[
                        selectedTicket && selectedTicket.id === ticket.id
                            ? 'border-[#E85D75] bg-rose-50/30 shadow-[0_2px_8px_-4px_rgba(232,93,117,0.2)]'
                            : 'border-slate-200 hover:border-[#E85D75] hover:bg-rose-50/30'
                    ]"
                >
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-black text-slate-900">Ticket #{{ ticket.id }}</span>
                        <StatusBadge :status="ticket.status === 'open' ? 'EN PROGRESO' : 'COMPLETADO'" />
                    </div>
                    <div class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-1 truncate">
                        Usuario: {{ ticket.user?.name || 'Anónimo' }}
                    </div>
                </button>
            </div>
        </div>

        <!-- Chat -->
        <div class="w-full md:w-2/3 bg-white border-2 border-slate-300 shadow-lg transition-all duration-500 flex flex-col relative overflow-hidden">
            <div v-if="!selectedTicket" class="absolute inset-0 flex items-center justify-center bg-white/80 backdrop-blur-sm z-10">
                <p class="text-slate-500 font-black uppercase tracking-wider text-lg">Selecciona un ticket</p>
            </div>

            <div v-if="selectedTicket" class="bg-slate-900 border-b-2 border-slate-300 p-4 flex justify-between items-center">
                <h3 class="text-white font-bold text-xl tracking-tighter uppercase">Ticket #{{ selectedTicket.id }}</h3>
                <ActionButton 
                    v-if="selectedTicket.status === 'open'"
                    label="Cerrar Ticket"
                    color="rose"
                    size="sm"
                    variant="fill"
                    @click="closeTicket"
                />
                <span v-else class="text-xs font-black uppercase tracking-wider text-slate-400 border-2 border-slate-400 px-4 py-2">
                    Cerrado
                </span>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50/30" ref="chatBody">
                <div v-for="(msg, index) in messages" :key="index" 
                     :class="['flex', msg.role === 'support' ? 'justify-end' : 'justify-start']">
                    <div class="border-2 p-3 max-w-lg bg-white"
                         :class="[
                             msg.role === 'support' ? 'border-[#2D6A4F]' : 
                             msg.role === 'system' ? 'border-rose-400' : 'border-slate-300'
                         ]">
                        <p class="text-sm font-bold text-slate-900">{{ msg.text }}</p>
                    </div>
                </div>
            </div>

            <div class="p-4 border-t-2 border-slate-300 bg-white/80">
                <div class="flex gap-2">
                    <input
                        v-model="newMessage"
                        @keyup.enter="sendMessage"
                        type="text"
                        placeholder="Escribe tu mensaje..."
                        class="flex-1 px-4 py-3 bg-white border-2 border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-[#E85D75] disabled:opacity-50"
                        :disabled="!selectedTicket || selectedTicket.status === 'closed'"
                    >
                    <ActionButton 
                        label="Enviar"
                        color="rose"
                        size="md"
                        variant="fill"
                        :disabled="!selectedTicket || selectedTicket.status === 'closed' || !newMessage.trim()"
                        @click="sendMessage"
                    />
                </div>
            </div>
        </div>
    </div>
</template>