<?php
require 'conexao.php';

/**
 * LISTAR USUÁRIOS
 */
function listarUsuarios() {
    global $conexao;

    $sql = "SELECT * FROM usuarios ORDER BY id DESC";
    $result = mysqli_query($conexao, $sql);

    $usuarios = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $usuarios[] = $row;
        }
    }

    return $usuarios;
}

/**
 * CRIAR USUÁRIO
 */
function criarUsuario($dados) {
    global $conexao;

    $nome  = mysqli_real_escape_string($conexao, $dados['nome']);
    $email = mysqli_real_escape_string($conexao, $dados['email']);
    $telefone = mysqli_real_escape_string($conexao, $dados['telefone']);
    $data_nascimento = mysqli_real_escape_string($conexao, $dados['data_nascimento']);
    $ativo = isset($dados['ativo']) ? 1 : 0;
    $senha = password_hash($dados['senha'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, telefone, data_nascimento, ativo, senha, criado_em)
            VALUES ('$nome', '$email', '$telefone', '$data_nascimento', $ativo, '$senha', NOW())";

    return mysqli_query($conexao, $sql);
}


/**
 * EXCLUIR USUÁRIO
 */
function excluirUsuario($id) {
    global $conexao;
    $id = (int)$id;
    $sql = "DELETE FROM usuarios WHERE id = $id";
    return mysqli_query($conexao, $sql);
}

/**
 * EDITAR USUÁRIO
 */
function editarUsuario($dados) {
    global $conexao;

    $id = intval($dados['id']);
    $nome  = mysqli_real_escape_string($conexao, $dados['nome']);
    $email = mysqli_real_escape_string($conexao, $dados['email']);
    $telefone = mysqli_real_escape_string($conexao, $dados['telefone']);
    $data_nascimento = mysqli_real_escape_string($conexao, $dados['data_nascimento']);
    $ativo = isset($dados['ativo']) ? 1 : 0;

    // Se a senha for enviada, atualiza; caso contrário, mantém a existente
    if (!empty($dados['senha'])) {
        $senha = password_hash($dados['senha'], PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios 
                SET nome='$nome', email='$email', telefone='$telefone', 
                    data_nascimento='$data_nascimento', ativo=$ativo, senha='$senha' 
                WHERE id=$id";
    } else {
        $sql = "UPDATE usuarios 
                SET nome='$nome', email='$email', telefone='$telefone', 
                    data_nascimento='$data_nascimento', ativo=$ativo 
                WHERE id=$id";
    }

    return mysqli_query($conexao, $sql);
}


/**
 * TRATAMENTO DAS AÇÕES VIA POST
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    switch ($acao) {
        case 'criar':
            if (criarUsuario($_POST)) {
                header('Location: index.php?sucesso=1');
            } else {
                header('Location: usuario-create.php?erro=1');
            }
            exit;

        case 'excluir':
            if (!empty($_POST['id']) && excluirUsuario($_POST['id'])) {
                header('Location: index.php?excluido=1');
            } else {
                header('Location: index.php?erro=1');
            }
            exit;

        case 'editar_usuario':
            if (editarUsuario($_POST)) {
                header('Location: usuarios.php?msg=editado');
            } else {
                header('Location: usuarios.php?erro=editar');
            }
        break;
    }
}
