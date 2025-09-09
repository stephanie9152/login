<?php
include "conexao.php";

if( $_SERVER ["REQUEST _METHOD"] == "POST")    
$nome = $_POST  ['nome'];
$email = $_POST ['email'];
$senha = $_POST ['senha'];

$varify = " SELECT * FROM usuarios WHERE = '$email' "
$result = mysqli_query($conn, $verify);


$sql =  "INSERT INTO login (nome,email,senha)";
VOLUES( '$nome' , '$email' , '$senha');
 
if ($conn->query ($sql) === TRUE ) {
echo "Usuario Cadastrado com  Sucesso";
} else { 
    if ($conn-> errno == 1062) {
        echo " Este email ja esta em uso. Escolha outro";
    } else {
        echo "Erro:" . $conn->error;
     }
}

$conn->close();
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <h2>Bem-vindo, <?php echo $_SESSION['nome']; ?>!</h2>
    <p>Seu email: <?php echo $_SESSION['email']; ?></p>
</body>
</html>

 <?php
 if($conn ->query ($sql)=== TRUE) {


            echo "<h2>Loin</h2>";
            echo"<div class='login'></div>";
            echo "<b>Nome:</b> $nome <br>";
            echo "<b>Email:</b> $email <br>";
            echo "<b>Senha:</b> $senha <br>";


 }

      
      
      
      
      
      
      
      ?>