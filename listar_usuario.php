<?php
require 'conn.php';


?>


<!DOCTYPE html>
<html lang="pt">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Lista dos Usuários</title>
 <link rel="stylesheet" href="style.css">
</head>
<body>
<center>Lista de usuários cadastrados</center>

<?php
 $select = "select usuario, senha from tb_usuario";
 $exec = mysqli_query($conn, $select);

 while ($registros = mysqli_fetch_array($exec)){
     echo "Usuário: " . $registros['usuario'] . "<br>";
     echo "Senha: " . $registros['senha'] . "<br>";
     echo "<hr>";


 }

?>

</body>


</html>