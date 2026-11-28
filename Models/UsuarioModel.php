<?php
declare(strict_types=1);

namespace Models;

use PDO;

readonly class UsuarioModel
{
    public function __construct(
        private PDO $db
    ) {}

    public function listarTodos(): array
    {
        $stmt = $this->db->query("SELECT id, nome, email, nivel, criado_em FROM usuarios ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT id, nome, email, nivel FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function buscarPorEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function criar(string $nome, string $email, string $senhaHash, string $nivel): bool
    {
        $sql = "INSERT INTO usuarios (nome, email, senha, nivel) VALUES (:nome, :email, :senha, :nivel)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nome'  => $nome,
            ':email' => $email,
            ':senha' => $senhaHash,
            ':nivel' => $nivel
        ]);
    }

    public function atualizar(int $id, string $nome, string $email, string $nivel, ?string $senhaHash = null): bool
    {
        if ($senhaHash) {
            $sql = "UPDATE usuarios SET nome = :nome, email = :email, nivel = :nivel, senha = :senha WHERE id = :id";
            $params = [':id' => $id, ':nome' => $nome, ':email' => $email, ':nivel' => $nivel, ':senha' => $senhaHash];
        } else {
            $sql = "UPDATE usuarios SET nome = :nome, email = :email, nivel = :nivel WHERE id = :id";
            $params = [':id' => $id, ':nome' => $nome, ':email' => $email, ':nivel' => $nivel];
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
