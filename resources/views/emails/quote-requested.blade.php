<x-mail::message>
# Nouvelle Demande de Devis — Soft Solutions Niger

Une nouvelle demande de devis a été soumise depuis la plateforme web.

<x-mail::panel>
**Type de demande :** {{ $data['quote_type'] === 'products' ? 'Produits & Licences Logicielles' : 'Formations Techniques' }}  
**Nom complet :** {{ $data['full_name'] }}  
**Entreprise / Organisation :** {{ $data['company'] ?: 'Non renseignée' }}  
**Email :** {{ $data['email'] }}  
**Téléphone :** {{ $data['phone'] }}
</x-mail::panel>

### Éléments sélectionnés
{{ $data['selected_items'] }}

@if (!empty($data['message']))
### Message / Précisions complémentaires
{{ $data['message'] }}
@endif

<x-mail::button :url="'mailto:' . $data['email']">
Répondre au client ({{ $data['full_name'] }})
</x-mail::button>

Cordialement,  
**{{ config('app.name', 'SOFT SOLUTIONS Tech & Ingénierie') }}**  
Niamey, Niger
</x-mail::message>