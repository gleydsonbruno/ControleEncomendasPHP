<?php

include('protect.php');
include('conexao.php');
$dados = null;


if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
    $sql_item = "SELECT * FROM encomendas WHERE id = $id";
    $result_item = $mysqli->query($sql_item);

    if ($result_item->num_rows > 0) {
        $dados = $result_item->fetch_assoc();
    }
}

if (isset($_POST["add"])){
    if(isset($_POST["nome_cliente"]) && isset($_POST["data_pedido"])) {

        if(strlen($_POST["nome_cliente"]) == 0) {
            echo "Campo de nome obrigatório";
        } else if(strlen($_POST["data_pedido"]) == 0) {
            echo "Campo de pedido obrigatório";
        } else {
            
            $nome_cliente = $mysqli->real_escape_string($_POST["nome_cliente"]);
            $telefone = $mysqli->real_escape_string($_POST["telefone"]);
            $orcamento = $mysqli->real_escape_string($_POST["orcamento"]);
            $data_pedido = $mysqli->real_escape_string($_POST["data_pedido"]);
            $data_entrega = $mysqli->real_escape_string($_POST["data_entrega"]);


            $sql_code = "
            INSERT INTO encomendas (nome_cliente, telefone,  orcamento, data_pedido, data_entrega) 
            VALUES ('$nome_cliente', '$telefone','$orcamento', '$data_pedido', '$data_entrega')
            ";
            $sql_query = $mysqli->query($sql_code) or die("Falha na execução do código SQL: " . $mysqli->error);

            header("Location: painel.php");
            exit;
        }
    }
}
$sql = "SELECT * FROM encomendas";
$result = $mysqli->query($sql);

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
                <button id="add-packet">Adicionar encomenda</button>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="box">
                        <p>
                        <?= $row["data_pedido"] ?>
                        <h2>Encomenda de <?= $row["nome_cliente"] ?></h2>
                        <p>Data de entrega: <?= $row["data_entrega"] ?></p>
                        <button class="access-packet-btn" data-id="<?= $row["id"] ?>">Acessar link</button>
                        </p>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

        <hr class="divisor">

        <section class="horizontal-box">      
            <div id="content">
                <?php if (!$dados): ?>
                <h2 id="nothing">Nada a apresentar...</h2>
                <?php endif ?>

                <div id="add-packet-form">
                    <form action="" method="POST">
                        <h3>Dados de encomenda</h2>
                        <p>
                            <label>Nome do Cliente</label>
                            <input type="text" name="nome_cliente">
                        </p>
                        <p>
                            <label>Telefone</label>
                            <input type="fone" name="telefone">
                        </p>
                        <p>
                            <label>Orçamento</label>
                            <input type="text" name="orcamento">
                        </p>
                        <p>
                            <label>Data do pedido</label>
                            <input type="date" name="data_pedido">
                        </p>
                        <p>
                            <label>Data da entrega</label>
                            <input type="date" name="data_entrega">
                        </p>

                        <p>
                            <button type="submit" name="add">Salvar</button>
                        </p>
                    </form>
                    
                    
                </div>
                <div id="access-packet-info" style="display: <?= $dados ? 'block' : 'none'  ?>;">
                    <?php if ($dados): ?>
                    <h3>Encomenda #<?= $dados["id"] ?></h3>
                    <p><b>Cliente:</b> <?= $dados["nome_cliente"] ?></p>
                    <p><b>Telefone:</b> <?= $dados["telefone"] ?></p>
                    <p><b>Orçamento:</b> R$ <?= $dados["orcamento"] ?></p>
                    <p><b>Data do Pedido:</b> <?= $dados["data_pedido"] ?></p>
                    <p><b>Data de Entrega:</b> <?= $dados["data_entrega"] ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
    
    <form id="showPacketForm" method="GET">
        <input type="hidden" id="packetIdInput" name="id">
    </form>                    
    <script src="./scripts.js"> </script>
</body>
</html>