<?php
header("Content-Type: application/json; charset=UTF-8");

$tipo = $_POST["tipo"] ?? "";

function responder($sucesso, $mensagem) {
    echo json_encode(["sucesso" => $sucesso, "mensagem" => $mensagem]);
    exit;
}

function somenteNumeros($valor) {
    return preg_replace("/\D/", "", $valor);
}

// Verifica os campos obrigatórios. A observação é opcional.
foreach ($_POST as $campo => $valor) {
    if ($campo !== "observacao" && trim((string)$valor) === "") {
        responder(false, "Preencha todos os campos obrigatórios.");
    }
}

// PRODUTOS: calcula o valor total do estoque.
if ($tipo === "produto") {
    $preco = (float) ($_POST["preco"] ?? 0);
    $quantidade = (int) ($_POST["quantidade"] ?? 0);

    if ($preco < 0 || $quantidade < 0) {
        responder(false, "Preço e quantidade não podem ser negativos.");
    }

    $total = $preco * $quantidade;
    responder(true, "Produto validado. Valor total em estoque: R$ " .
        number_format($total, 2, ",", "."));
}

// CATEGORIAS: monta uma identificação com as iniciais do nome
// e informa se a categoria está ativa ou inativa.
if ($tipo === "categoria") {
    $nome = trim($_POST["nome"] ?? "");
    $palavras = preg_split("/\s+/", $nome);
    $identificacao = "";

    foreach ($palavras as $palavra) {
        if ($palavra !== "") {
            $identificacao .= strtoupper(substr($palavra, 0, 1));
        }
    }

    $status = $_POST["status"] ?? "";
    $situacao = ($status === "Ativo") ? "disponível" : "inativa";

    responder(true, "Categoria validada. Identificação: " .
        $identificacao . ". Situação: " . $situacao . ".");
}

// FORNECEDORES: valida e-mail e quantidade de números do CNPJ.
if ($tipo === "fornecedor") {
    $email = $_POST["email"] ?? "";
    $cnpj = somenteNumeros($_POST["cnpj"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        responder(false, "Digite um e-mail válido.");
    }
    if (strlen($cnpj) !== 14) {
        responder(false, "O CNPJ deve conter 14 números.");
    }

    responder(true, "Fornecedor validado. CNPJ com 14 números.");
}

// CLIENTES: valida e-mail e quantidade de números do CPF.
if ($tipo === "cliente") {
    $email = $_POST["email"] ?? "";
    $cpf = somenteNumeros($_POST["cpf"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        responder(false, "Digite um e-mail válido.");
    }
    if (strlen($cpf) !== 11) {
        responder(false, "O CPF deve conter 11 números.");
    }

    responder(true, "Cliente validado. CPF com 11 números.");
}

// MOVIMENTAÇÕES: valida a quantidade e identifica a operação.
// O estoque não é alterado de verdade porque ainda não há banco de dados.
if ($tipo === "movimentacao") {
    $quantidade = (int) ($_POST["quantidade"] ?? 0);
    $operacao = $_POST["operacao"] ?? "";

    if ($quantidade <= 0) {
        responder(false, "A quantidade deve ser maior que zero.");
    }
    if ($operacao === "Entrada") {
        responder(true, "Movimentação validada: entrada de " . $quantidade . " unidade(s).");
    }
    if ($operacao === "Saída") {
        responder(true, "Movimentação validada: saída de " . $quantidade . " unidade(s).");
    }

    responder(false, "Selecione Entrada ou Saída.");
}

responder(false, "Tipo de formulário não reconhecido.");
?>
