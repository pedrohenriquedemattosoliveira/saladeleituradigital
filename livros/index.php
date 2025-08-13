<?php
require_once '../config/database.php';
require_once '../includes/header.php';

// Processar exclusão
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM livros WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: index.php');
    exit;
}

// Buscar livros
$stmt = $pdo->query("SELECT * FROM livros ORDER BY titulo");
$livros = $stmt->fetchAll();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gerenciar Livros</h2>
        <a href="cadastrar.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Novo Livro
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Categoria</th>
                    <th>Disponíveis</th>
                    <th>Total</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livros as $livro): ?>
                <tr>
                    <td><?= htmlspecialchars($livro['titulo']) ?></td>
                    <td><?= htmlspecialchars($livro['autor']) ?></td>
                    <td><?= htmlspecialchars($livro['categoria']) ?></td>
                    <td><?= $livro['quantidade_disponivel'] ?></td>
                    <td><?= $livro['quantidade_total'] ?></td>
                    <td>
                        <a href="editar.php?id=<?= $livro['id'] ?>" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="index.php?delete=<?= $livro['id'] ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('Tem certeza que deseja excluir?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
