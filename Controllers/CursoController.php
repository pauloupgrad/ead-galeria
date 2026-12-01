<?php

declare(strict_types=1);

namespace Controllers;

use Models\CursoModel;
use Helpers\Flash;

readonly class CursoController
{
    public function __construct(
        private CursoModel $cursoModel
    ) {}

    // --- MÉTODOS DE LEITURA (QUE USAM O RENDER) ---

    public function index(): void
    {
        $cursos = $this->cursoModel->listarTodos();
        $this->render('cursos_lista', ['cursos' => $cursos]);
    }

    public function exibir(int $id): void
    {
        $curso = $this->cursoModel->buscarCursoCompleto($id);

        if ($curso === null) {
            Flash::set('erro', 'Curso não encontrado.');
            header('Location: index.php');
            exit;
        }

        $this->render('curso_detalhes', ['curso' => $curso]);
    }

    public function formulario(?int $id = null): void
    {
        $curso = $id ? $this->cursoModel->buscarPorId($id) : null;
        $this->render('curso_form', ['curso' => $curso]);
    }

    // --- MÉTODOS DE ESCRITA (QUE USAM FLASH E REDIRECT) ---

    public function salvar(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $instrutor = trim($_POST['instrutor'] ?? '');
        $ativo = isset($_POST['ativo']);

        if ($titulo === '' || $instrutor === '') {
            Flash::set('erro', 'Título e Instrutor são campos obrigatórios.');
            $destino = $id ? "index.php?acao=editar&id={$id}" : "index.php?acao=criar";
            header("Location: {$destino}");
            exit;
        }

        if ($id) {
            $this->cursoModel->atualizarCurso($id, $titulo, $descricao, $instrutor, $ativo);
            Flash::set('sucesso', 'Curso atualizado com sucesso!');
            $cursoId = $id;
        } else {
            $cursoId = $this->cursoModel->criarCurso($titulo, $descricao, $instrutor, $ativo);
            Flash::set('sucesso', 'Novo curso cadastrado com sucesso!');
        }

        header("Location: index.php?acao=exibir&id={$cursoId}");
        exit;
    }

    public function excluir(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->cursoModel->excluirCurso($id);
            Flash::set('sucesso', 'Curso excluído permanentemente.');
        }

        header('Location: index.php');
        exit;
    }

    public function adicionarModulo(): void
    {
        $cursoId = filter_input(INPUT_POST, 'curso_id', FILTER_VALIDATE_INT);
        $titulo = trim($_POST['titulo'] ?? '');
        $ordem = filter_input(INPUT_POST, 'ordem', FILTER_VALIDATE_INT) ?: 1;

        if ($cursoId && $titulo !== '') {
            $this->cursoModel->criarModulo($cursoId, $titulo, $ordem);
            Flash::set('sucesso', 'Módulo adicionado ao curso.');
        } else {
            Flash::set('erro', 'Informe um título válido para o módulo.');
        }

        header("Location: index.php?acao=exibir&id={$cursoId}");
        exit;
    }

    public function excluirModulo(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $cursoId = filter_input(INPUT_POST, 'curso_id', FILTER_VALIDATE_INT);

        if ($id) {
            $this->cursoModel->excluirModulo($id);
            Flash::set('sucesso', 'Módulo e suas aulas foram removidos.');
        }

        header("Location: index.php?acao=exibir&id={$cursoId}");
        exit;
    }

    public function adicionarVideo(): void
    {
        $cursoId = filter_input(INPUT_POST, 'curso_id', FILTER_VALIDATE_INT);
        $moduloId = filter_input(INPUT_POST, 'modulo_id', FILTER_VALIDATE_INT);
        $titulo = trim($_POST['titulo'] ?? '');
        $url = trim($_POST['url_video'] ?? '');
        $duracao = filter_input(INPUT_POST, 'duracao_segundos', FILTER_VALIDATE_INT) ?: 0;
        $ordem = filter_input(INPUT_POST, 'ordem', FILTER_VALIDATE_INT) ?: 1;

        if ($moduloId && $titulo !== '' && $url !== '') {
            $this->cursoModel->criarVideo($moduloId, $titulo, $url, $duracao, $ordem);
            Flash::set('sucesso', 'Vídeo cadastrado com sucesso!');
        } else {
            Flash::set('erro', 'Preencha o título e uma URL válida para o vídeo.');
        }

        // Redireciona diretamente para a âncora do módulo onde o vídeo foi adicionado
        header("Location: index.php?acao=exibir&id={$cursoId}#modulo-{$moduloId}");
        exit;
    }

    public function excluirVideo(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $cursoId = filter_input(INPUT_POST, 'curso_id', FILTER_VALIDATE_INT);
        $moduloId = filter_input(INPUT_POST, 'modulo_id', FILTER_VALIDATE_INT);

        if ($id) {
            $this->cursoModel->excluirVideo($id);
            Flash::set('sucesso', 'Aula removida do módulo.');
        }

        // Mantém a tela posicionada no mesmo módulo após remover a aula
        $ancora = $moduloId ? "#modulo-{$moduloId}" : '';
        header("Location: index.php?acao=exibir&id={$cursoId}{$ancora}");
        exit;
    }

    // --- HELPER DE RENDERIZAÇÃO ---

    private function render(string $view, array $dados = []): void
    {
        extract($dados);

        // Inicia o buffer de saída para capturar o HTML da view específica
        ob_start();
        require __DIR__ . "/../views/{$view}.php";
        $conteudo = ob_get_clean();

        // Carrega o layout mestre que envolve o $conteudo
        require __DIR__ . "/../views/layout.php";
    }

    public function assistir(int $cursoId, ?int $videoId = null): void
    {
        $curso = $this->cursoModel->buscarCursoCompleto($cursoId);

        if ($curso === null) {
            Flash::set('erro', 'Curso não encontrado.');
            header('Location: index.php');
            exit;
        }

        // Organiza todos os vídeos de todos os módulos em uma lista sequencial única
        $todosVideos = [];
        foreach ($curso['modulos'] as $modulo) {
            foreach ($modulo['videos'] as $video) {
                $todosVideos[] = $video;
            }
        }

        $totalVideos     = count($todosVideos);
        $videoAtual      = null;
        $anteriorVideoId = null;
        $proximoVideoId  = null;

        // Localiza o vídeo atual e captura os IDs do anterior e do próximo na sequência
        foreach ($todosVideos as $indice => $video) {
            if ($videoId === null || (int)$video['id'] === $videoId) {
                $videoAtual      = $video;
                $anteriorVideoId = isset($todosVideos[$indice - 1])
                    ? (int)$todosVideos[$indice - 1]['id']
                    : null;
                $proximoVideoId  = isset($todosVideos[$indice + 1])
                    ? (int)$todosVideos[$indice + 1]['id']
                    : null;
                break;
            }
        }

        $concluidos = $this->cursoModel->listarVideosConcluidos(session_id(), $cursoId);
        $progresso  = $totalVideos > 0 ? (int)round((count($concluidos) / $totalVideos) * 100) : 0;

        $this->render('curso_assistir', [
            'curso'           => $curso,
            'videoAtual'      => $videoAtual,
            'anteriorVideoId' => $anteriorVideoId,
            'proximoVideoId'  => $proximoVideoId,
            'concluidos'      => $concluidos,
            'progresso'       => $progresso
        ]);
    }

    public function concluirAula(): void
    {
        $cursoId = filter_input(INPUT_POST, 'curso_id', FILTER_VALIDATE_INT);
        $videoId = filter_input(INPUT_POST, 'video_id', FILTER_VALIDATE_INT);

        if ($cursoId && $videoId) {
            $marcado = $this->cursoModel->alternarConclusaoVideo(session_id(), $videoId);
            $msg = $marcado ? 'Aula marcada como concluída!' : 'Aula desmarcada.';
            Flash::set('sucesso', $msg);
        }

        header("Location: index.php?acao=assistir&id={$cursoId}&video_id={$videoId}");
        exit;
    }
}
