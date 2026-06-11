<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro — Controle de Acesso</title>
    <link rel="stylesheet" href="/css/styleCadastro.css">
</head>
<body class="fundo">
    <h2>FLUXE</h2>


<div class="containerCadastro"> <!-- Container principal da área de cadastro -->
    <h1>Criar Conta</h1>
    <h3>Preencha os dados abaixo para começar</h3>

    <?php if (!empty($_SESSION['flash_erro'])): ?> <!-- Verifica se existe uma mensagem de erro salva na sessão -->
        <div class="alerta alerta-erro">
            <?= htmlspecialchars($_SESSION['flash_erro']) ?>
        </div> <!-- Exibe mensagem de erro ao usuário -->
        <?php unset($_SESSION['flash_erro']); ?>  <!-- Remove a mensagem da sessão após exibir -->
    <?php endif; ?>

    <form action="/cadastro" method="POST" class="formCadastro">  <!-- Formulário responsável pelo cadastro -->
        <!-- Campos para cadastro ex:nome,email,senha -->
        <label for="nome">Nome completo</label>
        <input
            type="text"
            id="nome"
            name="nome"
            required
            value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
        ><!-- REQUIRED- Campo obrigatório -->

        <label for="email">E-mail</label>
        <input
            type="email"
            id="email"
            name="email"
            required 
            autocomplete="email"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
        >
        <!-- AUTOCOMPLETE- Ativa preenchimento automático -->
        <label for="senha">Senha <small>(mínimo 6 caracteres)</small></label>
        <input
            type="password"
            id="senha"
            name="senha"
            required
            minlength="6"
            autocomplete="new-password"
        >

        <label for="confirmar_senha">Confirmar senha</label>
        <input
            type="password"
            id="confirmar_senha"
            name="confirmar_senha"
            required
            minlength="6"
            autocomplete="new-password"
        >

        <button type="submit">Cadastrar</button>
    </form>

    <p>Já tem conta? <a href="/login">Entrar</a></p><!-- Link para a página de login -->
</div>



<script src="/js/script.js"></script>
</body>
</html>