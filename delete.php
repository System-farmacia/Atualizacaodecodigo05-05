<?php 
session_start();
include  "db.php"; 
$usuario_id = $_SESSION["usuario_id"];
if(!isset($_SESSION["usuario_id"]))
    {
        //em outrtas palavras, se o id do usuario não estiver definido na sessão, redireciona para a página de login ou outra página apropriada
        header("Location: inicio.php"); // Redireciona para a página de login ou outra página se o id do usuario não estiver definido
        
        exit();
    }


// Apaga os usuarios do banco de dados 
$dados=$db->prepare("DELETE FROM usuarios WHERE usuario_id = ?");
$dados->bind_param("i", $usuario_id);
if($dados->execute()){
session_destroy(); // Destrói a sessão do usuário

echo "<script>alert('Conta Excluída com Sucesso!');
                    window.location.href = 'inicio.php';
</script>";
}else{
echo "<script>alert('Erro ao Excluir a Conta!');
                    window.location.href = 'perfil.php';
</script>";
}
$dados->close(); // Fecha a declaração preparada
$db -> close (); 
?>