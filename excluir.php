<?php
// Exclusão com risco de SQL Injection e sem confirmação
include("conexao.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
$id = $_GET["id"];
$sql = "DELETE FROM usuarios WHERE id = $id";
$resultado = mysqli_query($conn, $sql);


    if ($resultado){
        header("Location: index.php");
    } else {
        echo "Erro ao excluir o usuário" . msqli_error($conn)
    } else {
        echo "ID inválido ou não especificado.";
    }
}


?>