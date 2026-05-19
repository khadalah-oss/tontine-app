<?php

namespace App\Notifications;

use App\Models\Cotisation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CotisationEnregistree extends Notification
{
    use Queueable;

    public function __construct(public Cotisation $cotisation) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('✅ Nouvelle cotisation enregistrée — TontineApp')
            ->greeting('Bonjour '.$this->cotisation->membre->nom.' !')
            ->line('Votre cotisation a été enregistrée avec succès.')
            ->line('**Tontine :** '.$this->cotisation->tontine->nom)
            ->line('**Montant :** '.number_format($this->cotisation->montant, 0, ',', ' ').' FCFA')
            ->line('**Date :** '.$this->cotisation->date_paiement)
            ->line('**Statut :** '.$this->cotisation->statut)
            ->action('Voir mes cotisations', url('/cotisations'))
            ->line('Merci de votre confiance — TontineApp 🏦');
    }
}
