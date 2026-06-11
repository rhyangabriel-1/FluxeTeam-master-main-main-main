<?php

class Usuario {
    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    /**
     * Busca um usuário pelo e-mail.
     */
    public function buscarPorEmail(string $email): array|false {
        $stmt = $this->db->prepare(
            'SELECT id, nome, email, senha, perfil FROM usuarios WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /**
     * Busca um usuário pelo ID.
     */
    public function buscarPorId(int $id): array|false {
        $stmt = $this->db->prepare(
            'SELECT id, nome, email, perfil FROM usuarios WHERE id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Cria um novo usuário. Retorna o ID inserido ou lança exceção.
     */
    public function criar(string $nome, string $email, string $senha, string $perfil = 'usuario'): int {
        $hash = password_hash($senha, PASSWORD_BCRYPT);

        $stmt = $this->db->prepare(
            'INSERT INTO usuarios (nome, email, senha, perfil, criado_em)
             VALUES (?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$nome, $email, $hash, $perfil]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Verifica se o e-mail já está cadastrado.
     */
    public function emailExiste(string $email): bool {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM usuarios WHERE email = ?'
        );
        $stmt->execute([$email]);
        return (int) $stmt->fetchColumn() > 0;
    }
}