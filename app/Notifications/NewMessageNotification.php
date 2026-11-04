<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public User $sender,
        public string $content,
        public string $chatUrl,
        public ?string $contextName = null
    )
    { }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $titulo = $this->contextName
            ? __('messages.chat.new_message_in', ['context' => $this->contextName])
            : __('messages.chat.new_message_from', ['sender' => $this->sender->name]);

        return [
            'type' => 'new_message',
            'title' => $titulo,
            'message' => "{$this->sender->name}: " . Str::limit($this->content, 80),
            'action_required' => false,
            'payload' => [
                'sender_id' => $this->sender->id,
            ],
            'actions' => [
                'chat_url' => $this->chatUrl,
            ],
        ];
    }
}
