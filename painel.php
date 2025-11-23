<?php

include('protect.php');
include('conexao.php');
$sql = "SELECT * FROM usuarios WHERE id = 1";
$name = $mysqli->query($sql)->fetch_assoc();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Painel</title>
</head>
<body>
    <header>
        <div class="logo">
            <img src="images\logotipo.png" alt="" width="100" height="100">
        </div>
    <nav>
        <ul>
            <li><a href="painel.php">Página Inicial</a></li>
            <li><a href="clientes.php">Clientes</a></li>
            <li><a href="">Prazos</a></li>
            <li><a href="">Financeiro</a></li>
            <li><a href="">Usuário</a></li>
            <li><a href="logout.php">Sair</a></li>
        </ul>
    </nav>
    </header>
    
    <hr>

    <main> 
        <!--- Bem vindo ao painel, <?php echo $_SESSION["nome"]; ?> --->
        <section class="vertical-box">
            <div class="boxes">
                <h2>Encomendas</h2>
                <button class="add-packet">Adicionar encomenda</button>
                <div class="box">
                    <p>
                    12 de set. às 15h11
                    <h2>Quadro de Lourdes</h2>
                    <p>Prazo: 25 dias</p>
                    <button id="access-1">Acessar link</button>
                    </p>
                </div>

                <div>
                    <p>
                    12 de set. às 15h11
                    <h2>Quadro de Lourdes</h2>
                    <p>Prazo: 25 dias</p>
                    <button id="access-2">Acessar link</button>
                    </p>
                </div>
            </div>
        </section>

        <hr class="divisor">

        <section class="horizontal-box">
            <h2>Nada a apresentar...</h2>
            <div id="content">
                <div id="info-1">
                </div>
                <div id="info-2">

                </div>
            </div>
        </section>
    </main>
    

    <script src="./scripts.js"> </script>
</body>
</html>