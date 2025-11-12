<?php require 'conexao.php'; ?>

<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Novo Usuário - CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>
  <body>
    <?php include('navbar.php'); ?>

    <div class="container mt-4">
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <div class="card shadow-sm">
            <div class="card-header">
              <h4>
                <i class="bi bi-person-plus"></i> Adicionar Usuário
                <a href="index.php" class="btn btn-secondary float-end">
                  <i class="bi bi-arrow-left"></i> Voltar
                </a>
              </h4>
            </div>

            <div class="card-body">
              <form action="acoes.php" method="POST">
                <input type="hidden" name="acao" value="criar">

                <div class="mb-3">
                  <label class="form-label">Nome</label>
                  <input type="text" name="nome" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Telefone</label>
                  <input type="text" name="telefone" class="form-control" placeholder="(99) 99999-9999" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Data de Nascimento</label>
                  <input type="date" name="data_nascimento" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" name="senha" id="senha" class="form-control" required>
                </div>

                <div class="form-check mb-3">
                  <input type="checkbox" name="ativo" class="form-check-input" id="ativo" checked>
                  <label class="form-check-label" for="ativo">Ativo</label>
                </div>

                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save"></i> Adicionar
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
