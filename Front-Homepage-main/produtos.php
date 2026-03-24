<?php
include("db.php");
$select_query = "SELECT*FROM produtos";
$query_produtos = $db->query($select_query);
function exibirProdutos(){
global $query_produtos;
if ($query_produtos->num_rows > 0){
    echo"<table border='1'>";
    echo "<tr><th>Nome</th><th>Descrição</th><th>Preço</th><th>Estoque</th><th>Fabricante</th><th>Data Validade</th><th>Receita</th></tr>";
while ($row = $query_produtos->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row ['nome']."</td>";
        echo "<td>".$row ['descricao']."</td>";
        echo "<td>".$row ["preco"]."</td>";
        echo "<td>".$row ["estoque"]."</td>";
        echo "<td>".$row ["fabricante"]."</td>";
        echo "<td>".$row ["data_validade"]."</td>";
        echo "<td>".$row ["precisa_receita"]."</td>";
        echo "</tr>";   
    }
echo "</table>";
}else{
    echo "produto não encontrado";
}
}
$db->close();