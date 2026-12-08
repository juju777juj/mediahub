<?php

namespace App\Notifications;

use App\Models\Commentaire;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NouveauCommentaire extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Commentaire $commentaire)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouveau commentaire sur MediaHub')
            ->line('Un nouveau commentaire a ete publie sur :')
            ->line($this->commentaire->contenu->titre)
            ->line($this->commentaire->texte);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            // 'contenu_id' => $this->commentaire->contenu_id,
            // 'texte' => $this->commentaire->texte,
        ];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'contenu_id' => $this->commentaire->contenu_id,
            'texte' => $this->commentaire->texte,
        ];
    }

    public function toBroadcast($notifiable): \Illuminate\Notifications\Messages\BroadcastMessage
    {
        return new \Illuminate\Notifications\Messages\BroadcastMessage([
            'contenu_id' => $this->commentaire->contenu_id,
            'texte' => $this->commentaire->texte,
        ]);
    }
}
