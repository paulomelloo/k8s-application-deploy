<?
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");

include 'conexao.php'; // Sua conexão com $link

$id = rand(1, 999);
$nome = $_POST["nome"] ?? ''; // Usando operador null coalesce para evitar erro se a chave não existir
$email = $_POST["email"] ?? '';
$comentario = $_POST["comentario"] ?? '';

// 1. A query usa '?' como placeholder para os valores
$query = "INSERT INTO mensagens (id, nome, email, comentario) VALUES (?, ?, ?, ?)";

// 2. Prepara a query
$stmt = $link->prepare($query);

// Verifica se a preparação falhou (pode ser erro de sintaxe da query)
if ($stmt === false) {
    echo "Error preparing statement: " . $link->error;
    exit();
}

// 3. Associa os parâmetros ('i' para int, 's' para string)
// "isss" significa: (i)nt, (s)tring, (s)tring, (s)tring
$stmt->bind_param("isss", $id, $nome, $email, $comentario);

// 4. Executa a query
if ($stmt->execute()) {
    echo "New record created successfully";
} else {
    // Agora este bloco DEVE capturar o erro SQL do banco
    echo "Error executing query: " . $stmt->error; 
}

// 5. Fecha o statement
$stmt->close();

?>