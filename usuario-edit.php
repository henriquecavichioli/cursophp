<?php
require 'conexao.php';

// Verifica se veio o ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: usuarios.php?erro=id_invalido');
    exit;
}

$id = intval($_GET['id']);

// Busca o usuário no banco
$sql = "SELECT * FROM usuarios WHERE id = $id LIMIT 1";
$result = mysqli_query($conexao, $sql);

if (mysqli_num_rows($result) === 0) {
    header('Location: usuarios.php?erro=nao_encontrado');
    exit;
}

$usuario = mysqli_fetch_assoc($result);
?>

<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Usuário - CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <?php include('navbar.php'); ?> 

    <div class="container mt-4">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h4 class="mb-0">Editar Usuário</h4>
              <a href="usuarios.php" class="btn btn-secondary btn-sm">Voltar</a>
            </div>
            <div class="card-body">

              <form action="acoes.php" method="POST">
                <input type="hidden" name="acao" value="editar_usuario">
                <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

                <div class="mb-3">
                  <label for="nome" class="form-label">Nome</label>
                  <input type="text" class="form-control" id="nome" name="nome" 
                         value="<?= htmlspecialchars($usuario['nome']) ?>" required>
                </div>

                <div class="mb-3">
                  <label for="email" class="form-label">E-mail</label>
                  <input type="email" class="form-control" id="email" name="email" 
                         value="<?= htmlspecialchars($usuario['email']) ?>" required>
                </div>

                <div class="mb-3">
                  <label for="telefone" class="form-label">Telefone</label>
                  <input type="text" class="form-control" id="telefone" name="telefone" 
                         value="<?= htmlspecialchars($usuario['telefone']) ?>">
                </div>

                <div class="mb-3">
                  <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                  <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" 
                         value="<?= $usuario['data_nascimento'] ?>">
                </div>

                <div class="mb-3">
                  <label for="senha" class="form-label">Senha (deixe em branco para manter)</label>
                  <input type="password" class="form-control" id="senha" name="senha">
                </div>

                <div class="form-check mb-3">
                  <input type="checkbox" class="form-check-input" id="ativo" name="ativo" 
                         <?= $usuario['ativo'] ? 'checked' : '' ?>>
                  <label class="form-check-label" for="ativo">Usuário ativo</label>
                </div>

                <button type="submit" class="btn btn-success">Salvar Alterações</button>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
