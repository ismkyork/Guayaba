<template>
  <div class="chatbot-wrapper">
    <!-- Chat Window -->
    <div v-if="isOpen" class="chat-window">
      <div class="chat-header">
        <h4 v-if="!modoHumano">Asistente Técnico</h4>
        <h4 v-else>Soporte Real</h4>
        <button class="close-btn" @click="toggleChat">×</button>
      </div>

      <div class="chat-body" ref="chatBody">
        <div
          v-for="(msg, index) in messages"
          :key="index"
          :class="['message-bubble', msg.role]"
        >
          {{ msg.text }}
        </div>

        <div v-if="isTyping" class="message-bubble model typing-indicator">
          Escribiendo...
        </div>

        <div v-if="showHandoffButton && !modoHumano" class="handoff-container">
          <button class="handoff-btn" @click="requestHumanSupport">
            Contactar Soporte Real
          </button>
        </div>
      </div>

      <div class="chat-footer">
        <input
          v-model="newMessage"
          @keyup.enter="sendMessage"
          type="text"
          placeholder="Escribe tu mensaje..."
          :disabled="isTyping"
        />
        <button class="send-btn" @click="sendMessage" :disabled="isTyping || !newMessage.trim()">
          Enviar
        </button>
      </div>
    </div>

    <!-- Floating Button -->
    <button v-else class="floating-btn" @click="toggleChat">
      💬
    </button>
  </div>
</template>

<script setup>
import { ref, nextTick, computed } from 'vue';
import axios from 'axios';

const isOpen = ref(false);
const messages = ref([]);
const newMessage = ref('');
const isTyping = ref(false);
const chatBody = ref(null);

const modoHumano = ref(false);
const currentTicketId = ref(null);

const toggleChat = () => {
  isOpen.value = !isOpen.value;
};

const scrollToBottom = async () => {
  await nextTick();
  if (chatBody.value) {
    chatBody.value.scrollTop = chatBody.value.scrollHeight;
  }
};

// Computado para detectar si debe mostrarse el botón
const showHandoffButton = computed(() => {
  const hasKeywords = messages.value.some(msg => {
    if (msg.role === 'user') {
      const lower = msg.text.toLowerCase();
      return lower.includes('humano') || lower.includes('asesor') || lower.includes('soporte');
    }
    return false;
  });
  const hasManyMessages = messages.value.length > 6;
  return hasKeywords || hasManyMessages;
});

const requestHumanSupport = async () => {
  try {
    const response = await axios.post('/support/tickets', {
      history: messages.value
    });

    currentTicketId.value = response.data.ticket_id;
    modoHumano.value = true;

    // Connect to WebSockets
    if (window.Echo) {
      window.Echo.private(`support.ticket.${currentTicketId.value}`)
        .listen('TicketMessageCreated', (e) => {
          // If the message is from admin, add it to chat
          if (e.message && e.message.role === 'admin') {
            messages.value.push({ role: 'admin', text: e.message.text });
            scrollToBottom();
          }
        });
    }

    messages.value.push({ role: 'model', text: 'Has sido transferido. Un asesor humano te atenderá en breve.' });
    await scrollToBottom();
  } catch (error) {
    console.error('Handoff error:', error);
    alert('Error al contactar soporte.');
  }
};

const sendMessage = async () => {
  const text = newMessage.value.trim();
  if (!text) return;

  // Add user message
  messages.value.push({ role: 'user', text });
  newMessage.value = '';
  isTyping.value = true;
  await scrollToBottom();

  try {
    if (modoHumano.value && currentTicketId.value) {
      // Send to human endpoint
      await axios.post(`/support/tickets/${currentTicketId.value}/messages`, {
        text: text
      });
      // The message is already in the array, no need to push a reply until the admin sends one via WS
    } else {
      // Send to Gemini
      const response = await axios.post('/chatbot/message', {
        message: text,
        history: messages.value.slice(0, -1) // Send history excluding current message
      });

      if (response.data && response.data.reply) {
        messages.value.push({ role: 'model', text: response.data.reply });
      }
    }
  } catch (error) {
    console.error('Chat error:', error);
    messages.value.push({ role: 'model', text: 'Ocurrió un error. Por favor intenta nuevamente.' });
  } finally {
    isTyping.value = false;
    await scrollToBottom();
  }
};
</script>

<style scoped>
.chatbot-wrapper {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 9999;
  font-family: sans-serif;
}

.floating-btn {
  background-color: #2563eb;
  color: white;
  border: none;
  border-radius: 50%;
  width: 60px;
  height: 60px;
  font-size: 24px;
  cursor: pointer;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s;
}

.floating-btn:hover {
  transform: scale(1.05);
}

.chat-window {
  width: 350px;
  height: 500px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
  display: flex;
  flex-direction: column;
  overflow: hidden;
  border: 1px solid #e5e7eb;
}

.chat-header {
  background-color: #2563eb;
  color: white;
  padding: 15px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.chat-header h4 {
  margin: 0;
  font-size: 16px;
  font-weight: 600;
}

.close-btn {
  background: none;
  border: none;
  color: white;
  font-size: 24px;
  cursor: pointer;
  line-height: 1;
}

.chat-body {
  flex: 1;
  padding: 15px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 10px;
  background-color: #f9fafb;
}

.message-bubble {
  max-width: 80%;
  padding: 10px 14px;
  border-radius: 15px;
  font-size: 14px;
  line-height: 1.4;
  word-wrap: break-word;
}

.message-bubble.user {
  background-color: #2563eb;
  color: white;
  align-self: flex-end;
  border-bottom-right-radius: 4px;
}

.message-bubble.model {
  background-color: #e5e7eb;
  color: #1f2937;
  align-self: flex-start;
  border-bottom-left-radius: 4px;
}

.message-bubble.admin {
  background-color: #10b981;
  color: white;
  align-self: flex-start;
  border-bottom-left-radius: 4px;
}

.handoff-container {
  display: flex;
  justify-content: center;
  margin-top: 10px;
}

.handoff-btn {
  background-color: #ef4444;
  color: white;
  border: none;
  border-radius: 6px;
  padding: 8px 16px;
  font-size: 14px;
  cursor: pointer;
  font-weight: bold;
}

.handoff-btn:hover {
  background-color: #dc2626;
}

.typing-indicator {
  font-style: italic;
  color: #6b7280;
  background-color: transparent !important;
}

.chat-footer {
  padding: 15px;
  background: white;
  border-top: 1px solid #e5e7eb;
  display: flex;
  gap: 10px;
}

.chat-footer input {
  flex: 1;
  padding: 10px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  outline: none;
  font-size: 14px;
}

.chat-footer input:focus {
  border-color: #2563eb;
}

.send-btn {
  background-color: #2563eb;
  color: white;
  border: none;
  border-radius: 6px;
  padding: 0 15px;
  cursor: pointer;
  font-weight: 500;
  font-size: 14px;
}

.send-btn:disabled {
  background-color: #9ca3af;
  cursor: not-allowed;
}
</style>
