document.addEventListener('DOMContentLoaded', function() {
    // Éléments du DOM
    const toggleBtn = document.getElementById('messageToggleBtn');
    const messageBox = document.getElementById('messageBox');
    const closeBtn = document.getElementById('closeMessageBox');
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    const charCount = document.getElementById('charCount');

    // Vérifier si les éléments existent
    if (!toggleBtn || !messageBox) {
        console.error('Éléments de messagerie non trouvés');
        return;
    }

    // Afficher/masquer la boîte de message
    function toggleMessageBox() {
        messageBox.classList.toggle('active');
    }

    // Gestionnaires d'événements
    toggleBtn.addEventListener('click', toggleMessageBox);

    if (closeBtn) {
        closeBtn.addEventListener('click', toggleMessageBox);
    }

    // Compteur de caractères
    if (messageInput && charCount) {
        messageInput.addEventListener('input', function() {
            const currentLength = this.value.length;
            charCount.textContent = `${currentLength}/1000 caractères`;

            // Changer la couleur si approche de la limite
            if (currentLength > 900) {
                charCount.style.color = '#dc3545';
            } else {
                charCount.style.color = '#6c757d';
            }
        });
    }

    // Envoyer le message
    if (messageForm) {
        messageForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const message = messageInput ? messageInput.value.trim() : '';
            if (!message) return;

            const sendBtn = document.getElementById('sendMessageBtn');
            const originalBtnText = sendBtn ? sendBtn.innerHTML : 'Envoyer';

            // Désactiver le bouton pendant l'envoi
            if (sendBtn) {
                sendBtn.disabled = true;
                sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...';
            }

            // Envoyer le message via AJAX
            fetch('/message/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ message: message })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Réinitialiser le formulaire
                    if (messageInput) {
                        messageInput.value = '';
                        if (charCount) charCount.textContent = '0/1000 caractères';
                    }

                    // Afficher un message de succès
                    const successMessage = document.createElement('div');
                    successMessage.className = 'alert alert-success';
                    successMessage.textContent = 'Message envoyé avec succès !';
                    messageBox.querySelector('.message-box-content').appendChild(successMessage);

                    // Supprimer le message après 3 secondes
                    setTimeout(() => {
                        if (successMessage.parentNode) {
                            successMessage.remove();
                        }
                    }, 3000);
                } else {
                    throw new Error(data.message || 'Erreur lors de l\'envoi du message');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                // Afficher un message d'erreur
                const errorMessage = document.createElement('div');
                errorMessage.className = 'alert alert-danger';
                errorMessage.textContent = error.message;
                messageBox.querySelector('.message-box-content').appendChild(errorMessage);

                // Supprimer le message après 5 secondes
                setTimeout(() => {
                    if (errorMessage.parentNode) {
                        errorMessage.remove();
                    }
                }, 5000);
            })
            .finally(() => {
                // Réactiver le bouton
                if (sendBtn) {
                    sendBtn.disabled = false;
                    sendBtn.innerHTML = originalBtnText;
                }
            });
        });
    }
});
