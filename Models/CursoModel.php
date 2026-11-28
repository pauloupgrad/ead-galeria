<?php
declare(strict_types=1);

namespace Models;

use PDO;

readonly class CursoModel
{
    public function __construct(
        private PDO $db
    ) {}

    // --- LEITURA (READ) ---

    public function listarTodos(): array
    {
        $sql = "SELECT id, titulo, instrutor, ativo FROM cursos ORDER BY id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM cursos WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $curso = $stmt->fetch();

        return $curso ?: null;
    }

    public function buscarCursoCompleto(int $cursoId): ?array
    {
        $sql = "
            SELECT 
                c.id AS curso_id, c.titulo AS curso_titulo, c.descricao AS curso_descricao, c.instrutor,
                m.id AS modulo_id, m.titulo AS modulo_titulo, m.ordem AS modulo_ordem,
                v.id AS video_id, v.titulo AS video_titulo, v.url_video, v.duracao_segundos, v.ordem AS video_ordem
            FROM cursos c
            LEFT JOIN modulos m ON m.curso_id = c.id
            LEFT JOIN videos v ON v.modulo_id = m.id
            WHERE c.id = :curso_id
            ORDER BY m.ordem ASC, v.ordem ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['curso_id' => $cursoId]);
        $linhas = $stmt->fetchAll();

        if (empty($linhas)) {
            return null;
        }

        return $this->estruturarHierarquia($linhas);
    }

     private function estruturarHierarquia(array $linhas): array
    {
        $primeiraLinha = $linhas[0];

        $curso = [
            'id' => $primeiraLinha['curso_id'],
            'titulo' => $primeiraLinha['curso_titulo'],
            'descricao' => $primeiraLinha['curso_descricao'],
            'instrutor' => $primeiraLinha['instrutor'],
            'modulos' => []
        ];

        foreach ($linhas as $linha) {
            $moduloId = $linha['modulo_id'];
            if ($moduloId === null) {
                continue;
            }

            if (!isset($curso['modulos'][$moduloId])) {
                $curso['modulos'][$moduloId] = [
                    'id' => $moduloId,
                    'titulo' => $linha['modulo_titulo'],
                    'ordem' => $linha['modulo_ordem'],
                    'videos' => []
                ];
            }

            if ($linha['video_id'] !== null) {
                $curso['modulos'][$moduloId]['videos'][] = [
                    'id' => $linha['video_id'],
                    'titulo' => $linha['video_titulo'],
                    'url' => $linha['url_video'],
                    'duracao' => $linha['duracao_segundos'],
                    'ordem' => $linha['video_ordem']
                ];
            }
        }

        return $curso;
    }

    // --- CRIAÇÃO (CREATE) ---

    public function criarCurso(string $titulo, string $descricao, string $instrutor, bool $ativo): int
    {
        $sql = "INSERT INTO cursos (titulo, descricao, instrutor, ativo) VALUES (:titulo, :descricao, :instrutor, :ativo)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'titulo' => $titulo,
            'descricao' => $descricao,
            'instrutor' => $instrutor,
            'ativo' => (int)$ativo
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function criarModulo(int $cursoId, string $titulo, int $ordem): bool
    {
        $sql = "INSERT INTO modulos (curso_id, titulo, ordem) VALUES (:curso_id, :titulo, :ordem)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'curso_id' => $cursoId,
            'titulo' => $titulo,
            'ordem' => $ordem
        ]);
    }

    public function criarVideo(int $moduloId, string $titulo, string $url, int $duracao, int $ordem): bool
    {
        $sql = "INSERT INTO videos (modulo_id, titulo, url_video, duracao_segundos, ordem) 
                VALUES (:modulo_id, :titulo, :url, :duracao, :ordem)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'modulo_id' => $moduloId,
            'titulo' => $titulo,
            'url' => $url,
            'duracao' => $duracao,
            'ordem' => $ordem
        ]);
    }

    // --- ATUALIZAÇÃO (UPDATE) ---

    public function atualizarCurso(int $id, string $titulo, string $descricao, string $instrutor, bool $ativo): bool
    {
        $sql = "UPDATE cursos SET titulo = :titulo, descricao = :descricao, instrutor = :instrutor, ativo = :ativo WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'titulo' => $titulo,
            'descricao' => $descricao,
            'instrutor' => $instrutor,
            'ativo' => (int)$ativo
        ]);
    }

    // --- EXCLUSÃO (DELETE) ---

    public function excluirCurso(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM cursos WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function excluirModulo(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM modulos WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function excluirVideo(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM videos WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

        // Adicione estes métodos no CursoModel.php

    public function listarVideosConcluidos(string $sessaoId, int $cursoId): array
    {
        $sql = "
            SELECT ac.video_id 
            FROM aulas_concluidas ac
            INNER JOIN videos v ON v.id = ac.video_id
            INNER JOIN modulos m ON m.id = v.modulo_id
            WHERE ac.sessao_id = :sessao_id AND m.curso_id = :curso_id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'sessao_id' => $sessaoId,
            'curso_id' => $cursoId
        ]);

        // Retorna um array simples só com os IDs dos vídeos concluídos (ex:)
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function alternarConclusaoVideo(string $sessaoId, int $videoId): bool
    {
        // Verifica se já está concluído
        $stmt = $this->db->prepare("SELECT id FROM aulas_concluidas WHERE sessao_id = :sessao_id AND video_id = :video_id");
        $stmt->execute(['sessao_id' => $sessaoId, 'video_id' => $videoId]);
        $existe = $stmt->fetch();

        if ($existe) {
            // Se já existe, desmarca (remove)
            $del = $this->db->prepare("DELETE FROM aulas_concluidas WHERE id = :id");
            $del->execute(['id' => $existe['id']]);
            return false; // Retorna false indicando que foi desmarcado
        }

        // Se não existe, marca como concluído
        $ins = $this->db->prepare("INSERT INTO aulas_concluidas (sessao_id, video_id) VALUES (:sessao_id, :video_id)");
        $ins->execute(['sessao_id' => $sessaoId, 'video_id' => $videoId]);
        return true; // Retorna true indicando que foi concluído
    }

}

