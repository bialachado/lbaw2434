document.addEventListener('DOMContentLoaded', function () {
    // Marcar uma notificação específica como lida
    document.querySelectorAll('.notification-mark-read').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const notificationId = this.dataset.id; // Obtém o ID da notificação
            const listItem = this.closest('li'); // Seleciona o item da lista

            fetch(`/notifications/read/${notificationId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Estiliza como lida
                    listItem.style.opacity = '0.5';
                    listItem.classList.add('text-muted');

                    // Atualiza o contador
                    const badge = document.querySelector('.badge.badge-danger');
                    if (badge) {
                        let count = parseInt(badge.textContent, 10);
                        count = Math.max(0, count - 1);
                        badge.textContent = count;

                        if (count === 0) {
                            badge.style.display = 'none';
                        }
                    }
                }
            })
            .catch(error => console.error('Erro ao marcar notificação como lida:', error));
        });
    });

    // Marcar todas as notificações como lidas
    const markAllReadButton = document.querySelector('#mark-all-read');
    if (markAllReadButton) {
        markAllReadButton.addEventListener('click', function (e) {
            e.preventDefault();

            fetch('/notifications/read-all', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Estiliza todas as notificações como lidas
                    document.querySelectorAll('.list-group-item').forEach(item => {
                        item.style.opacity = '0.5';
                        item.classList.add('text-muted');
                    });

                    // Atualiza ou remove o contador
                    const badge = document.querySelector('.badge.badge-danger');
                    if (badge) {
                        badge.textContent = '0';
                        badge.style.display = 'none';
                    }
                }
            })
            .catch(error => console.error('Erro ao marcar todas as notificações como lidas:', error));
        });
    }
});
