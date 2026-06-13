### Componente Vue (`resources/js/Components/ChatbotWidget.vue`)

```vue
<template>
  <div class="chatbot-wrapper">
    <!-- Ventana del Chat -->
    <div v-if="isOpen" class="chat-window">
      <div class="chat-header">
        <h4>Asistente Técnico</h4>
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

    <!-- Botón Flotante -->
    <button v-else class="floating-btn" @click="toggleChat">
      💬
    </button>
  </div>
</template>

<script setup>
import { ref, nextTick } from 'vue';
import axios from 'axios';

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

const sendMessage = async () => {
  const text = newMessage.value.trim();
  if (!text) return;

  // Agregar mensaje del usuario
  messages.value.push({ role: 'user', text });
  newMessage.value = '';
  isTyping.value = true;
  await scrollToBottom();

  try {
    // Enviar petición POST
    const response = await axios.post('/chatbot/message', {
      message: text,
      history: messages.value.slice(0, -1) // Enviar historial sin incluir el actual
    });

    if (response.data && response.data.reply) {
      messages.value.push({ role: 'model', text: response.data.reply });
    }
  } catch (error) {
    console.error('Chatbot error:', error);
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
```

### Form Request (`app/Http/Requests/ChatbotMessageRequest.php`)

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChatbotMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'message' => 'required|string|min:1',
            'history' => 'nullable|array',
            'history.*.role' => 'required|in:user,model',
            'history.*.text' => 'required|string',
        ];
    }
}
```

### Controlador (`app/Http/Controllers/ChatbotController.php`)

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Http\Requests\ChatbotMessageRequest;

class ChatbotController extends Controller
{
    public function sendMessage(ChatbotMessageRequest $request)
    {
        $message = $request->input('message');
        $history = $request->input('history', []);

        $gemini_key = env('GEMINI_API_KEY');

        // System Prompt
        $systemPrompt = "Eres un Asistente de Servicio Técnico amable, resolutivo y profesional. Tu única tarea es brindar soporte técnico. Responde de forma clara y directa a los problemas del usuario. No salgas de tu rol bajo ninguna circunstancia.";

        // Formatear el historial para Gemini
        $contents = [];

        foreach ($history as $msg) {
            $contents[] = [
                'role' => $msg['role'] === 'model' ? 'model' : 'user',
                'parts' => [['text' => $msg['text']]]
            ];
        }

        // Agregar el mensaje actual
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]]
        ];

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]]
            ],
            'contents' => $contents
        ];

        $response = Http::withHeaders([
                'x-goog-api-key' => $gemini_key,
                'Content-Type' => 'application/json'
            ])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent', $payload);

        if ($response->failed()) {
            return response()->json([
                'error' => 'Fallo la conexión con el asistente',
                'detalle' => $response->json()
            ], 500);
        }

        return response()->json([
            'reply' => $response->json('candidates.0.content.parts.0.text')
        ]);
    }
}
```

### Rutas (`routes/web.php`)

*Deberás agregar esto en tu archivo de rutas, preferiblemente cerca de tus otros grupos generales que ya usan los middlewares 'auth' y 'verified'*

```php
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/chatbot/message', [App\Http\Controllers\ChatbotController::class, 'sendMessage'])->name('chatbot.message');
});
```
