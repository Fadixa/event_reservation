<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { background: #fff; max-width: 600px; margin: auto; padding: 30px; border-radius: 8px; }
        .header { background: #4f46e5; color: white; padding: 20px; border-radius: 6px 6px 0 0; text-align: center; }
        .content { padding: 20px 0; }
        .info-box { background: #f0f0ff; border-left: 4px solid #4f46e5; padding: 15px; margin: 15px 0; border-radius: 4px; }
        .footer { text-align: center; color: #888; font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>✅ Réservation confirmée</h2>
    </div>
    <div class="content">
        <p>Bonjour <strong>{{ $user->nom }}</strong>,</p>
        <p>Votre réservation a bien été enregistrée. Voici le récapitulatif :</p>
        <div class="info-box">
            <p><strong>Événement :</strong> {{ $evenement->titre }}</p>
            <p><strong>Date de l'événement :</strong> {{ \Carbon\Carbon::parse($evenement->date)->format('d/m/Y à H:i') }}</p>
            <p><strong>Lieu :</strong> {{ $evenement->lieu }}</p>
            <p><strong>Date de réservation :</strong> {{ \Carbon\Carbon::parse($reservation->date_reservation)->format('d/m/Y à H:i') }}</p>
            <p><strong>Statut :</strong> <span style="color:#f59e0b">En attente de confirmation</span></p>
        </div>
        <p>Vous recevrez une notification dès que votre réservation sera confirmée par l'organisateur.</p>
        <p>Merci de votre confiance !</p>
    </div>
    <div class="footer">
        <p>EventReservation — Ne pas répondre à cet e-mail</p>
    </div>
</div>
</body>
</html>
