<?php 
include("db.php");
$termo = isset($_GET['busca']) ? $_GET['busca'] : '';
if(!$termo == ''){
$sql = "SELECT * FROM produtos WHERE nome LIKE ?";
$stmt = $db->prepare($sql);
$busca = "%" . $termo . "%";
$stmt->bind_param("s", $termo);
$stmt->execute();
$resultado = $stmt->get_result(); // Obtém o resultado da consulta
if ($resultado->num_rows > 0) {
        echo "<h2>Resultados da pesquisa:</h2>";
        while ($row = $resultado->fetch_assoc()) {
            echo "Nome: " . $row["nome"] . "<br>";
            echo "Princípio ativo: " . $row["descricao"] . "<br>";
            echo "Fabricante: " . $row["fabricante"] . "<br>";
            echo "Categoria: " . $row["categoria_id"] . "<br><hr>";
            echo "Valor: ". "R$ ". $row["preco"] . "</td>";
        }
    } else {
        echo "Nenhum medicamento encontrado.";
    }
}


?>