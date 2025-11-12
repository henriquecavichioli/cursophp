<?php
require 'acoes.php';
$usuarios = listarUsuarios();
?>

<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuários - CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>
  <body>
    <?php include('navbar.php'); ?> 

    <div class="container mt-4">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h4 class="mb-0">Lista de Usuários</h4>
              <a href="usuario-create.php" class="btn btn-primary btn-sm">
                <i class="bi bi-person-plus"></i> Novo Usuário
              </a>
            </div>
            <div class="card-body">

              <?php if (count($usuarios) > 0): ?>
                <div class="table-responsive">
                  <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                      <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Data Nascimento</th>
                        <th>Status</th>
                        <th>Cadastrado em</th>
                        <th class="text-center">Ações</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                          <td><?= $usuario['id'] ?></td>
                          <td><?= htmlspecialchars($usuario['nome']) ?></td>
                          <td><?= htmlspecialchars($usuario['email']) ?></td>
                          <td><?= htmlspecialchars($usuario['telefone']) ?></td>
                          <td><?= date('d/m/Y', strtotime($usuario['data_nascimento'])) ?></td>
                          <td>
                            <?php if ($usuario['ativo']): ?>
                              <span class="badge bg-success">Ativo</span>
                            <?php else: ?>
                              <span class="badge bg-danger">Inativo</span>
                            <?php endif; ?>
                          </td>
                          <td><?= date('d/m/Y H:i', strtotime($usuario['criado_em'])) ?></td>
                          <td class="text-center">
                            <a href="usuario-view.php?id=<?= $usuario['id'] ?>" class="btn btn-info btn-sm" title="Visualizar">
                              <i class="bi bi-eye"></i>
                            </a>
                            <a href="usuario-edit.php?id=<?= $usuario['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                              <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="acoes.php" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este usuário?')">
                              <input type="hidden" name="acao" value="excluir">
                              <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
                              <button type="submit" class="btn btn-danger btn-sm" title="Excluir">
                                <i class="bi bi-trash"></i>
                              </button>
                            </form>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php else: ?>
                <div class="alert alert-warning" role="alert">
                  <i class="bi bi-exclamation-triangle"></i> Nenhum usuário encontrado no sistema.
                </div>
              <?php endif; ?>

            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
