<?php
require_once '../config/database.php';
require_once '../includes/header.php';

if ($_POST) {
    try {
        $stmt = $pdo->prepare("INSERT INTO alunos (nome, matricula, turma, email, telefone) 
                              VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['nome'],
            $_POST['matricula'],
            $_POST['turma'],
            $_POST['email'],
            $_POST['telefone']
        ]);
        header('Location: index.php');
        exit;
    } catch(PDOException $e) {
        $erro = "Erro ao cadastrar: " . $e->getMessage();
    }
}
?>

<div class="container mt-4">
    <h2>Cadastrar Novo Aluno</h2>
    
    <?php if (isset($erro)): ?>
    <div class="alert alert-danger"><?= $erro ?></div>
    <?php endif; ?>
    
    <form method="POST" class="mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome *</label>
                    <input type="text" class="form-control" id="nome" name="nome" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="matricula" class="form-label">Matrícula *</label>
                    <input type="text" class="form-control" id="matricula" name="matricula" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="turma" class="form-label">Turma</label>
                    <input type="text" class="form-control" id="turma" name="turma">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="telefone" class="form-label">Telefone</label>
                    <input type="text" class="form-control" id="telefone" name="telefone">
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">Cadastrar Aluno</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
