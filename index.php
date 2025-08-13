<?php
require_once 'config/database.php';
require_once 'include/header.php';
?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Sistema de Sala de Leitura</h1>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Livros</h5>
                    <p class="card-text">Gerencie o acervo de livros da sala de leitura.</p>
                    <a href="livros/index.php" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Alunos</h5>
                    <p class="card-text">Cadastre e gerencie os alunos da sala de leitura.</p>
                    <a href="alunos/index.php" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Empréstimos</h5>
                    <p class="card-text">Registre e acompanhe os empréstimos de livros.</p>
                    <a href="emprestimos/index.php" class="btn btn-primary">Acessar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
