<?php
require 'conn.php';

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

$sel = "select usuario, senha from tb_usuario where usuario='".$usuario."' and senha='".$senha."' ";
$exec = mysqli_query($conn, $sel);
$linhas = mysqli_num_rows($exec);


if($linhas == 1){
    echo "<script>
            alert('Usuario logado com sucesso!');
            window.location.href = 'principal.php';
          </script>";
}
else{
   "<script>
            alert('Erro ao cadastrar !');
            window.location.href = 'index.php';
          </script>";
}