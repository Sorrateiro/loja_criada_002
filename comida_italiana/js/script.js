document.addEventListener('DOMContentLoaded', () => {
    const cartButtons = document.querySelectorAll('.add-to-cart');

    cartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;

            fetch(`processa_acao.php?action=add_to_cart&product_id=${encodeURIComponent(productId)}`, {
                method: 'GET'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Produto adicionado ao carrinho com sucesso!');
                    updateCartCounter(data.new_count);
                } else {
                    alert('Erro ao adicionar item: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erro na comunicação AJAX:', error);
                alert('Não foi possível completar a ação no momento.');
            });
        });
    });

    const favoriteButtons = document.querySelectorAll('.favorite-item');
    favoriteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;

            fetch(`processa_acao.php?action=add_to_favorites&product_id=${encodeURIComponent(productId)}`, {
                method: 'GET'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Produto favoritado!');
                    updateFavoriteCounter(data.new_count);
                } else {
                    alert('Não foi possível adicionar aos favoritos.');
                }
            })
            .catch(error => {
                console.error('Erro na comunicação AJAX:', error);
                alert('Não foi possível completar a ação no momento.');
            });
        });
    });

    function updateCartCounter(count) {
        const cartBtn = document.querySelector('.cart-btn');
        if (cartBtn) {
            cartBtn.textContent = `🛒 Carrinho (${count})`;
        }
    }

    function updateFavoriteCounter(count) {
        const favBtn = document.querySelector('.fav-btn');
        if (favBtn) {
            favBtn.textContent = `❤️ Favoritos (${count})`;
        }
    }
});
