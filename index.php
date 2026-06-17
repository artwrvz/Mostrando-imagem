<?php 
  $imagem = "";
if(

    $_SERVER[
        "REQUEST_METHOD"
    ]=="POST"
){
$imagem = $_POST ["botao"];
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<section class="container">
    <div class="url">
        <form method="POST">
        <input type="text" name="botao" placeholder="endereço da imagem.">
        <button type="submit">exibir imagem</button>
    </form>
    </div>
    <div class="imagem">
        <?php if(
         $imagem == ""
        ): ?>
        <h2>Sua imagem ficará aqui</h2>
    <?php else: ?>
        <img src="<?php echo $imagem?>" alt="">
        <?php endif ?>
     </div>
</section>
</body>
</html>