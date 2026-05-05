<?php
session_start();
include "db.php";
if(isset($_POST['id_produto']) && isset($_POST['quantidade'])) {
    
$id = $_POST['id_produto'];
$quantidade =(int)$_POST['quantidade'];
    


    // Verificar se o produto existe no carrinho
    if(isset($_SESSION['carrinho'][$id])) {
        // Atualizar a quantidade do produto
        $_SESSION['carrinho'][$id]['quantidade'] += $quantidade;
    
if($_SESSION['carrinho'][$id]['quantidade'] < 1) {
   $_SESSION['carrinho'][$id]['quantidade'] = 1; // Garante que a quantidade não seja menor que 1
        }
        $item_total = $_SESSION['carrinho'][$id];
        $subtotal_item = $item_total['preco'] * $item_total['quantidade'];



        $total_geral = 0;
        foreach ($_SESSION['carrinho'] as $item) {
            $total_geral += $item['preco'] * $item['quantidade'];
        }
        echo json_encode(['success' => true,
        'nova_quantidade' => $_SESSION['carrinho'][$id]['quantidade'],
        'valor_da_linha' => number_format($subtotal_item, 2, ',', '.'),
        'novo_subtotal' => number_format($total_geral, 2, ',', '.')]);
exit;



    }
}
echo json_encode(['success' => false]);
exit;
