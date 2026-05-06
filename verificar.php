<?php
require 'conn.php';

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

$select = "select usuario, senha from tb_usuario where usuario = '".$usuario."' and senha = '".$senha."' ";
$execucao = mysqli_query($conn, $select);
$linhas = mysqli_num_rows($execucao);

if($linhas == 1){
    echo "<script>
            alert('Logado com sucesso com sucesso!');
            window.location.href = 'principal.php';
          </script>";
}
else{
   "<script>
            alert('Erro ao logar!');
            window.location.href = 'index.php';
          </script>";
}

?>