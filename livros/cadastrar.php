<?php
require_once '../config/database.php';
require_once '../includes/header.php';

if ($_POST) {
    try {
        $stmt = $pdo->prepare("INSERT INTO livros (titulo, autor, isbn, ano_publicacao, categoria, quantidade_total, quantidade_disponivel) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['titulo'],
            $_POST['autor'],
            $_POST['isbn'],
            $_POST['ano_publicacao'],
            $_POST['categoria'],
            $_POST['quantidade_total'],
            $_POST['quantidade_total']
        ]);
        header('Location: index.php');
        exit;
    } catch(PDOException $e) {
        $erro = "Erro ao cadastrar livro: " . $e->getMessage();
    }
}
?>

<div class="container mt-4">
    <h2>Cadastrar Novo Livro</h2>
    
    <?php if (isset($erro)): ?>
        <div class="alert alert-danger"><?= $erro ?></div>
    <?php endif; ?>
    
    <form method="POST" class="mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título *</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" maxlength="255" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="isbn" class="form-label">ISBN</label>
                    <input type="text" class="form-control" id="isbn" name="isbn" maxlength="20">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="autor" class="form-label">Autor *</label>
                    <input type="text" class="form-control" id="autor" name="autor" maxlength="255" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label for="ano_publicacao" class="form-label">Ano de Publicação</label>
                    <input type="number" class="form-control" id="ano_publicacao" name="ano_publicacao" min="1000" max="2025">
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoria</label>
                    <input type="text" class="form-control" id="categoria" name="categoria" maxlength="100">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="quantidade_total" class="form-label">Quantidade Total *</label>
                    <input type="number" class="form-control" id="quantidade_total" name="quantidade_total" min="1" required>
                </div>
            </div>
        </div>
        
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Cadastrar Livro</button>
            <a href="index.php" class="btn btn-secondary ms-2">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>