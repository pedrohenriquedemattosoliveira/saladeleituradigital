<?php
require_once '../config/database.php';
require_once '../includes/header.php';

if ($_POST) {
    // Verificar disponibilidade
    $stmt = $pdo->prepare("SELECT quantidade_disponivel FROM livros WHERE id = ?");
    $stmt->execute([$_POST['livro_id']]);
    $livro = $stmt->fetch();
    
    if ($livro['quantidade_disponivel'] > 0) {
        // Registrar empréstimo
        $stmt = $pdo->prepare("INSERT INTO emprestimos (aluno_id, livro_id, data_emprestimo, data_devolucao_prevista) 
                              VALUES (?, ?, CURDATE(), ?)");
        $stmt->execute([
            $_POST['aluno_id'],
            $_POST['livro_id'],
            $_POST['data_devolucao_prevista']
        ]);
        
        // Atualizar quantidade disponível
        $stmt = $pdo->prepare("UPDATE livros SET quantidade_disponivel = quantidade_disponivel - 1 WHERE id = ?");
        $stmt->execute([$_POST['livro_id']]);
        
        header('Location: index.php');
        exit;
    } else {
        $erro = "Este livro não está disponível para empréstimo.";
    }
}

// Buscar alunos e livros disponíveis
$alunos = $pdo->query("SELECT * FROM alunos ORDER BY nome")->fetchAll();
$livros = $pdo->query("SELECT * FROM livros WHERE quantidade_disponivel > 0 ORDER BY titulo")->fetchAll();
?>

<div class="container mt-4">
    <h2>Novo Empréstimo</h2>
    
    <?php if (isset($erro)): ?>
    <div class="alert alert-danger"><?= $erro ?></div>
    <?php endif; ?>
    
    <form method="POST" class="mt-4">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="aluno_id" class="form-label">Aluno *</label>
                    <select class="form-select" id="aluno_id" name="aluno_id" required>
                        <option value="">Selecione um aluno</option>
                        <?php foreach ($alunos as $aluno): ?>
                        <option value="<?= $aluno['id'] ?>"><?= htmlspecialchars($aluno['nome']) ?> - <?= $aluno['matricula'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="livro_id" class="form-label">Livro *</label>
                    <select class="form-select" id="livro_id" name="livro_id" required>
                        <option value="">Selecione um livro</option>
                        <?php foreach ($livros as $livro): ?>
                        <option value="<?= $livro['id'] ?>"><?= htmlspecialchars($livro['titulo']) ?> - <?= $livro['autor'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="data_devolucao_prevista" class="form-label">Data de Devolução *</label>
                    <input type="date" class="form-control" id="data_devolucao_prevista" 
                           name="data_devolucao_prevista" required>
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">Registrar Empréstimo</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script>
// Definir data mínima como amanhã
document.getElementById('data_devolucao_prevista').min = new Date(Date.now() + 86400000).toISOString().split('T')[0];
</script>

<?php require_once '../includes/footer.php'; ?>
