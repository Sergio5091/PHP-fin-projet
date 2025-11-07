<?php require_once __DIR__ . '/../layout/defaultLayout.php'; ?>

<div class="admin-messages-container">
    <div class="admin-messages-header">
        <h1>Détails du message</h1>
        <div>
            <a href="/admin/messages" class="btn">← Retour aux messages</a>
        </div>
    </div>

    <!-- Message principal -->
    <div class="message-detail-card">
        <div class="message-detail-header">
            <h2>
                Message de <?= htmlspecialchars($message['username'] ?? 'Anonyme') ?>
                <?php if (isset($message['email'])): ?>
                    <small class="text-muted">(<?= htmlspecialchars($message['email']) ?>)</small>
                <?php endif; ?>
            </h2>
            <div class="message-detail-meta">
                <span class="message-time">
                    <?= date('d/m/Y à H:i', strtotime($message['created_at'])) ?>
                </span>
                <?php if (!$message['is_read']): ?>
                    <span class="badge">Nouveau</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="message-detail-body">
            <p><?= nl2br(htmlspecialchars($message['message'])) ?></p>
        </div>
    </div>

    <!-- Section des réponses -->
    <div class="replies-section">
        <h3>Réponses de l'administration</h3>

        <?php if (empty($message['replies'])): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Aucune réponse pour le moment.
            </div>
        <?php else: ?>
            <div class="replies-list">
                <?php foreach ($message['replies'] as $reply): ?>
                    <div class="reply-card">
                        <div class="reply-header">
                            <strong>
                                <?= htmlspecialchars($reply['admin_username'] ?? 'Admin') ?>
                                <?php if (isset($reply['admin_email'])): ?>
                                    <small class="text-muted">(<?= htmlspecialchars($reply['admin_email']) ?>)</small>
                                <?php endif; ?>
                            </strong>
                            <span class="reply-time">
                                <?= date('d/m/Y à H:i', strtotime($reply['created_at'])) ?>
                            </span>
                        </div>
                        <div class="reply-body">
                            <p><?= nl2br(htmlspecialchars($reply['reply'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire pour répondre -->
        <div class="reply-form-section">
            <h4>Répondre à ce message</h4>
            <form id="replyForm" class="reply-form">
                <input type="hidden" id="messageId" value="<?= $message['id'] ?>">
                <div class="form-group">
                    <label for="replyContent">Votre réponse :</label>
                    <textarea
                        id="replyContent"
                        rows="5"
                        placeholder="Tapez votre réponse ici..."
                        maxlength="2000"
                        required
                    ></textarea>
                    <small id="replyCharCount">0/2000 caractères</small>
                </div>
                <button type="submit" id="sendReplyBtn" class="btn">
                    <i class="fas fa-paper-plane"></i> Envoyer la réponse
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const replyForm = document.getElementById('replyForm');
    const replyContent = document.getElementById('replyContent');
    const replyCharCount = document.getElementById('replyCharCount');
    const messageId = document.getElementById('messageId');

    // Compteur de caractères pour la réponse
    if (replyContent && replyCharCount) {
        replyContent.addEventListener('input', function() {
            const currentLength = this.value.length;
            replyCharCount.textContent = `${currentLength}/2000 caractères`;

            // Changer la couleur si approche de la limite
            if (currentLength > 1800) {
                replyCharCount.style.color = '#dc3545';
            } else {
                replyCharCount.style.color = '#6c757d';
            }
        });
    }

    // Envoyer la réponse
    if (replyForm) {
        replyForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const reply = replyContent.value.trim();
            if (!reply) return;

            const sendBtn = document.getElementById('sendReplyBtn');
            const originalBtnText = sendBtn.innerHTML;

            // Désactiver le bouton pendant l'envoi
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...';

            // Envoyer la réponse via AJAX
            fetch('/admin/message/reply', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    message_id: messageId.value,
                    reply: reply
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Réinitialiser le formulaire
                    replyContent.value = '';
                    replyCharCount.textContent = '0/2000 caractères';

                    // Afficher un message de succès
                    const successMsg = document.createElement('div');
                    successMsg.className = 'alert alert-success';
                    successMsg.textContent = 'Réponse envoyée avec succès !';
                    replyForm.appendChild(successMsg);

                    // Supprimer le message après 3 secondes
                    setTimeout(() => {
                        if (successMsg.parentNode) {
                            successMsg.remove();
                        }
                        // Recharger la page pour afficher la nouvelle réponse
                        window.location.reload();
                    }, 3000);
                } else {
                    throw new Error(data.message || 'Erreur lors de l\'envoi de la réponse');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                // Afficher un message d'erreur
                const errorMsg = document.createElement('div');
                errorMsg.className = 'alert alert-danger';
                errorMsg.textContent = error.message;
                replyForm.appendChild(errorMsg);

                // Supprimer le message après 5 secondes
                setTimeout(() => {
                    if (errorMsg.parentNode) {
                        errorMsg.remove();
                    }
                }, 5000);
            })
            .finally(() => {
                // Réactiver le bouton
                sendBtn.disabled = false;
                sendBtn.innerHTML = originalBtnText;
            });
        });
    }
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout/defaultLayout.php';
?>
