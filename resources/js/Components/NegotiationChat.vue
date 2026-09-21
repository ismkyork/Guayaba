<template>
  <div class="chat-container">
    <div class="chat-header">
      <h3>Negotiation Chat</h3>
    </div>

    <div class="chat-messages" ref="messagesContainer">
      <div v-if="loading" class="loading">Loading messages...</div>
      <div v-else-if="messages.length === 0" class="no-messages">No messages yet. Start the conversation!</div>
      <div
        v-else
        v-for="message in messages"
        :key="message.id"
        :class="['message-wrapper', message.sender_id === currentUser.id ? 'message-sent' : 'message-received']"
      >
        <div class="message-bubble">
          <div class="message-sender" v-if="message.sender_id !== currentUser.id">
            {{ message.sender?.name || (message.sender_type === 'client' ? 'Client' : 'Developer') }}
          </div>
          <div class="message-text">{{ message.text }}</div>
          <div class="message-time">{{ formatTime(message.created_at) }}</div>
        </div>
      </div>
    </div>

    <div class="chat-input-area">
      <form @submit.prevent="sendMessage" class="chat-form">
        <input
          type="text"
          v-model="newMessage"
          placeholder="Type your message..."
          class="chat-input"
          :disabled="sending"
        />
        <button type="submit" class="chat-send-btn" :disabled="!newMessage.trim() || sending">
          Send
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
  matchId: {
    type: [Number, String],
    required: true
  }
});

const page = usePage();
const currentUser = computed(() => page.props.auth.user);

const messages = ref([]);
const newMessage = ref('');
const messagesContainer = ref(null);
const loading = ref(true);
const sending = ref(false);

const fetchMessages = async () => {
  try {
    const response = await axios.get(`/api/matches/${props.matchId}/messages`);
    messages.value = response.data;
    scrollToBottom();
  } catch (error) {
    console.error('Error fetching messages:', error);
  } finally {
    loading.value = false;
  }
};

const sendMessage = async () => {
  if (!newMessage.value.trim() || sending.value) return;

  const tempMessage = {
    id: Date.now(), // Temporary ID
    sender_id: currentUser.value.id,
    sender_type: null, // Will be resolved by backend
    text: newMessage.value,
    created_at: new Date().toISOString(),
    sender: currentUser.value
  };

  messages.value.push(tempMessage);
  const messageText = newMessage.value;
  newMessage.value = '';
  sending.value = true;
  scrollToBottom();

  try {
    const response = await axios.post(`/api/matches/${props.matchId}/messages`, {
      text: messageText
    });

    // Replace temp message with real message
    const index = messages.value.findIndex(m => m.id === tempMessage.id);
    if (index !== -1) {
      messages.value[index] = response.data;
    }
  } catch (error) {
    console.error('Error sending message:', error);
    // Remove temp message if failed
    messages.value = messages.value.filter(m => m.id !== tempMessage.id);
  } finally {
    sending.value = false;
  }
};

const scrollToBottom = () => {
  nextTick(() => {
    if (messagesContainer.value) {
      messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
    }
  });
};

const formatTime = (dateString) => {
  if (!dateString) return '';
  const date = new Date(dateString);
  return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

onMounted(() => {
  fetchMessages();

  if (window.Echo) {
    window.Echo.private(`project-match.${props.matchId}`)
      .listen('MatchMessageSent', (e) => {
        if (e.message.sender_id !== currentUser.value.id) {
          messages.value.push(e.message);
          scrollToBottom();
        }
      });
  } else {
    console.warn('Echo is not defined. Real-time updates will not work.');
  }
});
</script>

<style scoped>
.chat-container {
  display: flex;
  flex-direction: column;
  height: 500px;
  max-width: 800px;
  margin: 0 auto;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  background-color: #f9f9f9;
  font-family: sans-serif;
}

.chat-header {
  padding: 15px;
  background-color: #ffffff;
  border-bottom: 1px solid #e0e0e0;
  border-top-left-radius: 8px;
  border-top-right-radius: 8px;
}

.chat-header h3 {
  margin: 0;
  color: #333;
  font-size: 1.2rem;
}

.chat-messages {
  flex: 1;
  overflow-y: auto;
  padding: 15px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.loading, .no-messages {
  text-align: center;
  color: #888;
  margin-top: 20px;
}

.message-wrapper {
  display: flex;
  width: 100%;
}

.message-sent {
  justify-content: flex-end;
}

.message-received {
  justify-content: flex-start;
}

.message-bubble {
  max-width: 70%;
  padding: 10px 15px;
  border-radius: 18px;
  position: relative;
  word-wrap: break-word;
}

.message-sent .message-bubble {
  background-color: #007bff;
  color: white;
  border-bottom-right-radius: 4px;
}

.message-received .message-bubble {
  background-color: #e9ecef;
  color: #333;
  border-bottom-left-radius: 4px;
}

.message-sender {
  font-size: 0.75rem;
  font-weight: bold;
  margin-bottom: 4px;
  color: #555;
}

.message-sent .message-sender {
  display: none; /* Hide sender name for own messages */
}

.message-text {
  font-size: 0.95rem;
  line-height: 1.4;
}

.message-time {
  font-size: 0.7rem;
  margin-top: 5px;
  text-align: right;
  opacity: 0.7;
}

.chat-input-area {
  padding: 15px;
  background-color: #ffffff;
  border-top: 1px solid #e0e0e0;
  border-bottom-left-radius: 8px;
  border-bottom-right-radius: 8px;
}

.chat-form {
  display: flex;
  gap: 10px;
}

.chat-input {
  flex: 1;
  padding: 10px 15px;
  border: 1px solid #ccc;
  border-radius: 20px;
  outline: none;
  font-size: 0.95rem;
}

.chat-input:focus {
  border-color: #007bff;
}

.chat-send-btn {
  padding: 10px 20px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 20px;
  cursor: pointer;
  font-size: 0.95rem;
  transition: background-color 0.2s;
}

.chat-send-btn:hover:not(:disabled) {
  background-color: #0056b3;
}

.chat-send-btn:disabled {
  background-color: #a0cbf5;
  cursor: not-allowed;
}
</style>
