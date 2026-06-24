<template>
  <div class="chatbot-wrapper">
    <div v-if="isOpen" class="chat-window">
      <div class="chat-header">
        <h4>Asistente T茅cnico IA</h4>
        <button class="close-btn" @click="toggleChat">脳</button>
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

    <button v-else class="floating-btn" @click="toggleChat">
      馃挰
    </button>
  </div>
</template>

<script setup>
import { ref, nextTick } from 'vue';
import axios from 'axios';
import { router } from '@inertiajs/vue3';

const isOpen = ref(false);
const messages = ref([]);
const newMessage = ref('');
const isTyping = ref(false);
const chatBody = ref(null);

const toggleChat = () => {
  isOpen.value = !isOpen.value;
};

const scrollToBottom = async () => {
  await nextTick();
  if (chatBody.value) {
    chatBody.value.scrollTop = chatBody.value.scrollHeight;
  }
};

const checkHandoffTriggers = (text) => {
  const textLower = text.toLowerCase();
  const triggers = ['humano', 'asesor', 'soporte', 'admin'];

  // Si se activa la palabra clave o superan los 6 mensajes
  if (messages.value.length > 6 || triggers.some(trigger => textLower.includes(trigger))) {
    messages.value.push({ 
      role: 'model', 
      text: 'Entendido. Te estoy redirigiendo a la sala de soporte humano con un administrador...' 
    });
    
    // --- LoGICA DE REDIRECCIoN DINAMICA ---
    // Detectamos si el usuario esto en el area de cliente o desarrollador por la URL
    const isClient = window.location.pathname.startsWith('/client');
    const targetUrl = isClient ? '/client/support' : '/developer/support';

    // Esperamos 1.5 segundos y redirigimos a la p谩gina correcta
    setTimeout(() => {
        router.visit(targetUrl); 
    }, 1500);
    
    return true;
  }
  return false;
};

const sendMessage = async () => {
  const text = newMessage.value.trim();
  if (!text) return;

  // Agregar mensaje del usuario a la burbuja
  messages.value.push({ role: 'user', text });
  newMessage.value = '';
  isTyping.value = true;
  await scrollToBottom();

  // Verificar redirecci贸n
  if (checkHandoffTriggers(text)) {
      isTyping.value = false;
      await scrollToBottom();
      return; 
  }

  // Petici贸n a la IA (Gemini)
  try {
      const response = await axios.post('/chatbot/message', {
        message: text,
        history: messages.value.slice(0, -1)
      });

      if (response.data && response.data.reply) {
        messages.value.push({ role: 'model', text: response.data.reply });
      }
  } catch (error) {
    console.error('Chat error:', error);
    messages.value.push({ role: 'model', text: 'Ocurrio un error de conexion.' });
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
  left: 20px;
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
  transform-origin: bottom left; 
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