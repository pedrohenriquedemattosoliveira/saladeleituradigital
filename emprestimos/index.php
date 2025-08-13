<?php
require_once '../config/database.php';
require_once '../includes/header.php';

// Processar devolução
if (isset($_GET['devolver'])) {
    $emprestimo_id = $_GET['devolver'];
    
    // Atualizar empréstimo
    $stmt = $pdo->prepare("UPDATE emprestimos SET 
                          data_devolucao_real = CURDATE(), 
                          status = 'devolvido' 
                          WHERE id = ?");
    $stmt->execute([$emprestimo_id]);
    
    // Atualizar quantidade disponível do livro
    $stmt = $pdo->prepare("UPDATE livros SET 
                          quantidade_disponivel = quantidade_disponivel + 1 
                          WHERE id = (SELECT livro_id FROM emprestimos WHERE id = ?)");
    $stmt->execute([$emprestimo_id]);
    
    header('Location: index.php');
    exit;
}

// Buscar empréstimos ativos
$sql = "SELECT e.*, a.nome as aluno_nome, l.titulo as livro_titulo 
        FROM emprestimos e 
        JOIN alunos a ON e.aluno_id = a.id 
        JOIN livros l ON e.livro_id = l.id 
        WHERE e.status = 'ativo' 
        ORDER BY e.data_emprestimo DESC";
$emprestimos = $pdo->query($sql)->fetchAll();

// Buscar histórico
$sql = "SELECT e.*, a.nome as aluno_nome, l.titulo as livro_titulo 
        FROM emprestimos e 
        JOIN alunos a ON e.aluno_id = a.id 
        JOIN livros l ON e.livro_id = l.id 
        WHERE e.status != 'ativo' 
        ORDER BY e.data_devolucao_real DESC 
        LIMIT 20";
$historico = $pdo->query($sql)->fetchAll();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gerenciar Empréstimos</h2>
        <a href="novo.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Novo Empréstimo
        </a>
    </div>

    <h3>Empréstimos Ativos</h3>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Livro</th>
                    <th>Data Empréstimo</th>
                    <th>Data Devolução</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emprestimos as $emprestimo): ?>
                <tr>
                    <td><?= htmlspecialchars($emprestimo['aluno_nome']) ?></td>
                    <td><?= htmlspecialchars($emprestimo['livro_titulo']) ?></td>
                    <td><?= date('d/m/Y', strtotime($emprestimo['data_emprestimo'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($emprestimo['data_devolucao_prevista'])) ?></td>
                    <td>
                        <?php
                        $hoje = new DateTime();
                        $devolucao = new DateTime($emprestimo['data_devolucao_prevista']);
                        if ($hoje > $devolucao) {
                            echo '<span class="badge bg-danger">Atrasado</span>';
                        } else {
                            echo '<span class="badge bg-success">Ativo</span>';
                        }
                        ?>
                    </td>
                    <td>
                        <a href="index.php?devolver=<?= $emprestimo['id'] ?>" 
                           class="btn btn-sm btn-success"
                           onclick="return confirm('Confirmar devolução?')">
                            <i class="fas fa-check"></i> Devolver
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h3 class="mt-5">Histórico de Empréstimos</h3>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Livro</th>
                    <th>Data Empréstimo</th>
                    <th>Data Devolução</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historico as $emprestimo): ?>
                <tr>
                    <td><?= htmlspecialchars($emprestimo['aluno_nome']) ?></td>
                    <td><?= htmlspecialchars($emprestimo['livro_titulo']) ?></td>
                    <td><?= date('d/m/Y', strtotime($emprestimo['data_emprestimo'])) ?></td>
                    <td><?= $emprestimo['data_devolucao_real'] ? date('d/m/Y', strtotime($emprestimo['data_devolucao_real'])) : '-' ?></td>
                    <td>
                        <span class="badge bg-<?= $emprestimo['status'] == 'devolvido' ? 'success' : 'warning' ?>">
                            <?= ucfirst($emprestimo['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
