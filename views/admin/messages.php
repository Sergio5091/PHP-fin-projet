<?php require_once __DIR__ . '/../layout/defaultLayout.php'; ?>

<div class="admin-messages-container">
    <div class="admin-messages-header">
        <h1>Messages des utilisateurs</h1>
        <div>
            <a href="/admin" class="btn">Retour au tableau de bord</a>
        </div>
    </div>

    <?php if (empty($messages)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Aucun message pour le moment.
        </div>
    <?php else: ?>
        <?php foreach ($messages as $message): ?>
            <div class="message-card <?= !$message['is_read'] ? 'unread' : '' ?>" id="message-<?= $message['id'] ?>">
                <div class="message-card-header">
                    <h3>
                        <?= htmlspecialchars($message['username'] ?? 'Anonyme') ?>
                        <?php if (isset($message['email'])): ?>
                            <small class="text-muted">(<?= htmlspecialchars($message['email']) ?>)</small>
                        <?php endif; ?>
                    </h3>
                    <div class="message-meta">
                        <span class="message-time">
                            <?= date('d/m/Y H:i', strtotime($message['created_at'])) ?>
                        </span>
                        <?php if (!$message['is_read']): ?>
                            <span class="badge">Nouveau</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="message-card-body">
                    <p><?= nl2br(htmlspecialchars($message['message'])) ?></p>
                </div>
                <div class="message-card-actions">
                    <a href="/admin/message/view?id=<?= $message['id'] ?>" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Voir détails
                    </a>
                    <?php if (!$message['is_read']): ?>
                        <button class="btn mark-as-read" data-message-id="<?= $message['id'] ?>">
                            Marquer comme lu
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Marquer un message comme lu
    document.querySelectorAll('.mark-as-read').forEach(button => {
        button.addEventListener('click', function() {
            const messageId = this.dataset.messageId;
            fetch('/admin/messages/read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: messageId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const messageCard = document.getElementById(`message-${messageId}`);
                    messageCard.classList.remove('unread');
                    this.remove();
                    // Supprimer le badge "Nouveau"
                    const badge = messageCard.querySelector('.badge');
                    if (badge) {
                        badge.remove();
                    }
                } else {
                    console.error('Erreur:', data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
        });
    });
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout/defaultLayout.php';
?>
