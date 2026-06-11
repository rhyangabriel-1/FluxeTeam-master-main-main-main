<?php

class AcessoController {
    private Usuario $usuario;

    public function __construct() {
        $this->usuario = new Usuario();
    }

    // ─── LOGIN ────────────────────────────────────────────────────────────────

    /**
     * Exibe a página de login.
     */
    public function exibirLogin(): void {
        // Se já estiver logado, redireciona para o painel
        if (!empty($_SESSION['usuario_id'])) {
            $this->redirecionar('/painel');
        }

        require_once __DIR__ . '/../../app/views/login.php';
    }

    /**
     * Processa o formulário de login.
     */
    public function processarLogin(): void {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        // Validação básica
        if (empty($email) || empty($senha)) {
            $this->voltarComErro('login', 'Preencha todos os campos.');
            return;
        }

        $usuario = $this->usuario->buscarPorEmail($email);

        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            $this->voltarComErro('login', 'E-mail ou senha inválidos.');
            return;
        }

        // Regenera o ID de sessão para evitar fixação
        session_regenerate_id(true);

        $_SESSION['usuario_id']   = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_perfil'] = $usuario['perfil'];

        $this->redirecionar('/painel');
    }

    // ─── CADASTRO ─────────────────────────────────────────────────────────────

    /**
     * Exibe a página de cadastro.
     */
    public function exibirCadastro(): void {
        if (!empty($_SESSION['usuario_id'])) {
            $this->redirecionar('/painel');
        }

        require_once __DIR__ . '/../../app/views/cadastro.php';
    }

    /**
     * Processa o formulário de cadastro.
     */
    public function processarCadastro(): void {
        $nome           = trim($_POST['nome'] ?? '');
        $email          = trim($_POST['email'] ?? '');
        $senha          = $_POST['senha'] ?? '';
        $confirmarSenha = $_POST['confirmar_senha'] ?? '';

        // Validações
        if (empty($nome) || empty($email) || empty($senha) || empty($confirmarSenha)) {
            $this->voltarComErro('cadastro', 'Preencha todos os campos.');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->voltarComErro('cadastro', 'E-mail inválido.');
            return;
        }

        if (strlen($senha) < 6) {
            $this->voltarComErro('cadastro', 'A senha deve ter pelo menos 6 caracteres.');
            return;
        }

        if ($senha !== $confirmarSenha) {
            $this->voltarComErro('cadastro', 'As senhas não conferem.');
            return;
        }

        if ($this->usuario->emailExiste($email)) {
            $this->voltarComErro('cadastro', 'Este e-mail já está cadastrado.');
            return;
        }

        try {
            $this->usuario->criar($nome, $email, $senha);
        } catch (Exception $e) {
            $this->voltarComErro('cadastro', 'Erro ao cadastrar. Tente novamente.');
            return;
        }

        $_SESSION['flash_sucesso'] = 'Cadastro realizado! Faça login para continuar.';
        $this->redirecionar('/login');
    }

    // ─── LOGOUT ───────────────────────────────────────────────────────────────

    public function logout(): void {
        session_unset();
        session_destroy();
        $this->redirecionar('/login');
    }

    // ─── HELPERS ──────────────────────────────────────────────────────────────

    private function redirecionar(string $rota): void {
        header('Location: ' . $rota);
        exit;
    }

    private function voltarComErro(string $pagina, string $mensagem): void {
        $_SESSION['flash_erro'] = $mensagem;
        $this->redirecionar('/' . $pagina);
    }
}