<?php
require_once '../config/database.php';
require_once '../includes/header.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

if ($_POST) {
    $stmt = $pdo->prepare("UPDATE livros SET 
                          titulo = ?, autor = ?, isbn = ?, ano_publicacao = ?, 
                          categoria = ?, quantidade_total = ?, quantidade_disponivel = ?
                          WHERE id = ?");
    $stmt->execute([
        $_POST['titulo'],
        $_POST['autor'],
        $_POST['isbn'],
        $_POST['ano_publicacao'],
        $_POST['categoria'],
        $_POST['quantidade_total'],
        $_POST['quantidade_disponivel'],
        $id
    ]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$stmt->execute([$id]);
$livro = $stmt->fetch();
?>

<div class="container mt-4">
    <h2>Editar Livro</h2>
    
    <form method="POST" class="mt-4">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título *</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" 
                           value="<?= htmlspecialchars($livro['titulo']) ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="autor" class="form-label">Autor *</label>
                    <input type="text" class="form-control" id="autor" name="autor" 
                           value="<?= htmlspecialchars($livro['autor']) ?>" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="isbn" class="form-label">ISBN</label>
                    <input type="text" class="form-control" id="isbn" name="isbn" 
                           value="<?= htmlspecialchars($livro['isbn']) ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="ano_publicacao" class="form-label">Ano de Publicação</label>
                    <input type="number" class="form-control" id="ano_publicacao" name="ano_publicacao" 
                           value="<?= $livro['ano_publicacao'] ?>" min="1900" max="<?= date('Y') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoria</label>
                    <input type="text" class="form-control" id="categoria" name="categoria" 
                           value="<?= htmlspecialchars($livro['categoria']) ?>">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="quantidade_total" class="form-label">Quantidade Total *</label>
                    <input type="number" class="form-control" id="quantidade_total" name="quantidade_total" 
                           value="<?= $livro['quantidade_total'] ?>" min="1" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="quantidade_disponivel" class="form-label">Quantidade Disponível *</label>
                    <input type="number" class="form-control" id="quantidade_disponivel" name="quantidade_disponivel" 
                           value="<?= $livro['quantidade_disponivel'] ?>" min="0" required>
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">Atualizar Livro</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
