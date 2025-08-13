# Sistema de Sala de Leitura - PHP

Sistema completo para gerenciamento de uma sala de leitura, permitindo cadastro de livros, alunos e controle de empréstimos.

## Funcionalidades

- **Cadastro de Livros**: Registro completo com título, autor, ISBN, categoria e quantidade
- **Cadastro de Alunos**: Informações pessoais com matrícula única
- **Empréstimos**: Controle de livros emprestados com data de devolução
- **Devoluções**: Registro automático de devoluções
- **Relatórios**: Visualização de empréstimos ativos e histórico

## Instalação

1. **Requisitos**:
   - PHP 7.4+
   - MySQL 5.7+
   - Servidor web (Apache/Nginx)

2. **Configuração do Banco**:
   - Crie um banco de dados chamado `sala_leitura`
   - O sistema criará automaticamente as tabelas na primeira execução

3. **Configuração do PHP**:
   - Edite `config/database.php` com suas credenciais do MySQL

## Estrutura do Sistema

```
/
├── index.php                 # Página inicial
├── config/
│   └── database.php          # Configuração do banco
├── includes/
│   ├── header.php            # Cabeçalho HTML
│   └── footer.php            # Rodapé HTML
├── livros/                   # Gerenciamento de livros
│   ├── index.php
│   ├── cadastrar.php
│   └── editar.php
├── alunos/                   # Gerenciamento de alunos
│   ├── index.php
│   ├── cadastrar.php
│   └── editar.php
└── emprestimos/              # Controle de empréstimos
    ├── index.php
    └── novo.php
```

## Uso

1. **Acesse o sistema**: Abra `index.php` no navegador
2. **Cadastre livros**: Acesse "Livros" → "Novo Livro"
3. **Cadastre alunos**: Acesse "Alunos" → "Novo Aluno"
4. **Faça empréstimos**: Acesse "Empréstimos" → "Novo Empréstimo"
5. **Registre devoluções**: Na lista de empréstimos ativos, clique em "Devolver"

## Segurança

- Validação de dados no servidor
- Proteção contra SQL injection com prepared statements
- Sanitização de saída HTML
- Confirmação antes de exclusões

## Personalização

O sistema pode ser facilmente personalizado:
- Adicionar novos campos nas tabelas
- Modificar o layout via CSS
- Adicionar novos relatórios
- Implementar sistema de login

