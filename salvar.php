<?php
require 'conn.php';

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

$insert = "insert into tb_usuario(usuario, senha) values('$usuario', '$senha')";
$executar = mysqli_query($conn, $insert);
if($executar){
    echo "<script>
            alert('Usuario cadastrado com sucesso!');
            window.location.href = 'index.php';
          </script>";
}
else{
   "<script>
            alert('Erro ao cadastrar !');
            window.location.href = 'cadastro.php';
          </script>";
}
?>