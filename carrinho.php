<?php
session_start();
include "db.php";


?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/stylecarrinho.css">
    <title>Document</title>
</head>

<body>
 <?php 
     if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
        echo "<div class='carrinho-vazio-container'>";
                        echo "<img class='carrinho-vazio' src='img/carrinho.png' alt='Carrinho Vazio'>";
                        echo "<h2 class='titulo-carrinho-vazio'>Seu carrinho está vazio</h2>";
                        echo "<a href='inicio.php'><button class=' btn--primario'>Voltar ao catálogo</button></a>";
     echo "</div>";
      } else {
    ?>
<main>
  <section>
    <div class="conteiner"> <!-- serve para agrupar os elementos dentro do conteiner -->
      <h1 class="titulo-principal">Meu carrinho</h1> <!-- titulo do carrinho -->
      <div class="carrinho-lista"> 

        <div class="legenda">
            <span>Produto</span>
            <span>Preço</span>
            <span>Quantidade</span>
        </div>
<?php
                    $total_carrinho = 0;
                   
                        
                        foreach ($_SESSION['carrinho'] as $item) {
                            $subtotal = $item['preco'] * $item['quantidade'];
                            $total_carrinho += $subtotal;
                    ?>




                <div class="produto">
                                <div class="info-produto">
                                    <div class="img">
                                        <img class="img-produto" src="img/produtos/<?php echo $item['imagem']; ?>" alt="<?php echo $item['nome']; ?>">
                                    </div>
                                    <div class="desc">
                                        <h2 class="titulo-produto"><?php echo $item['nome']; ?></h2>
                                        <p class="produto-descricao"><?php echo $item['descricao']; ?></p>
                                    </div>
                                </div>

                    <span class="produto-preco" id="subtotal-item-<?php echo $item['id_produto']; ?>">R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></span>

                                <div class="produto-acoes">
                           <!-- adicionamos aqui o id do produto para sabe qual a quantidade que vai ser alterada  -->
                                    <div class="produto-quantidade">
                                        <button class="quantidade-btn" onclick="alterarQuantidade(<?php echo $item['id_produto']; ?>, -1)" aria-label="Diminuir">−</button>
                                        <span class="quantidade-valor" id="qtd_<?php echo $item['id_produto']; ?>"><?php echo $item['quantidade']; ?></span>

                                        <button class="quantidade-btn" onclick="alterarQuantidade(<?php echo $item['id_produto']; ?>, 1)" aria-label="Aumentar">+</button>
                                    </div>

                                 <a href="remover.php?id=<?php echo $item['id_produto']; ?>"><button class = "btn-excluir">Excluir</button></a>   


                                </div>
                            </div>
                            <?php 
                        } 
                    
                    ?>

                    <div class="carrinho-resumo">
                        <div class="resumo-total">
                            <span>Total</span>
                            <strong>R$ <?php echo number_format($total_carrinho, 2, ',', '.'); ?></strong>
                        </div>
                        <div class="botao-resumo">
                       <a href="formularioDeCompra.php"><button class="btn btn--primario">Finalizar compra</button></a>
                        <a href="limparsessaocarrinho.php"><button class="btn btn--secundario">Limpar carrinho</button></a>
                        <a href="inicio.php"><button class="btn btn--secundario">Voltar ao catálogo</button></a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php 
    }?>
<script>
    function alterarQuantidade(id_produto, quantidade) {
        const formData = new FormData();
        
        formData.append('id_produto', id_produto);
        formData.append('quantidade', quantidade);


        fetch('atualizar_carrinho.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {            
            if (data.success) {
               document.getElementById(`qtd_${id_produto}`).innerText = data.nova_quantidade;
            const subtotalElement = document.getElementById(`subtotal-item-${id_produto}`);
            if(subtotalElement) {
                subtotalElement.innerText = `R$ ${data.valor_da_linha}`;
            }
            const totalElement = document.querySelector('.resumo-total strong');
            if(totalElement) {
                totalElement.innerText = `R$ ${data.novo_subtotal}`;
            }
}
        })
        .catch(error => console.error('Erro:', error));
    }
</script>


           



</body>
</html>