document.addEventListener('DOMContentLoaded', () => {
    const cartButtons = document.querySelectorAll('.add-to-cart');

    // 1. Lógica para Adicionar ao Carrinho (AJAX)
    cartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            
            // Envia requisição assíncrona (AJAX) para o PHP processar o carrinho
            fetch('processa_acao.php?action=add_to_cart', {
                method: 'GET' // Usamos GET aqui apenas para exemplo simples de parâmetro, POST seria mais seguro
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Produto adicionado ao carrinho com sucesso!');
                    // Atualiza o contador do cabeçalho sem recarregar a página
                    updateCartCounter(data.new_count); 
                } else {
                    alert('Erro ao adicionar item: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erro na comunicação AJAX:', error);
            });
        });
    });

    // 2. Lógica para Favoritar (AJAX)
    const favoriteButtons = document.querySelectorAll('.favorite-item');
    favoriteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            
            fetch('processa_acao.php?action=add_to_favorites', {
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
            });
        });
    });

    // Função que simula a atualização dos contadores no DOM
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
