<?php
$conn = mysqli_connect("localhost","root","");

/* if($conn){
    echo 'Conectado!';
}
else{
    echo 'Erro!';
} */
$base = mysqli_select_db($conn, "db_funec2a");
/* if($base){
    echo 'Conectado!';
}
else{
    echo 'Erro!';
} */

?>