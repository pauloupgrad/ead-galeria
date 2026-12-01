<?php

declare(strict_types=1);

namespace Controllers;

use Models\UsuarioModel;
use Helpers\Flash;

readonly class UsuarioController
{
    public function __construct(
        private UsuarioModel $usuarioModel
    ) {}

    // --- MÉTODOS DE LEITURA (QUE USAM O RENDER) ---

    public function index(): void
    {
        $usuarios = $this->usuarioModel->listarTodos();
        $this->render('usuario_lista', ['usuarios' => $usuarios]);
    }

    public function formulario(?int $id = null): void
    {
        $usuario = $id ? $this->usuarioModel->buscarPorId($id) : null;
        $this->render('usuario_form', ['usuario' => $usuario]);
    }

    // --- MÉTODOS DE ESCRITA (QUE USAM FLASH E REDIRECT) ---

    public function salvar(): void
    {
        $id             = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $nome           = trim((string) ($_POST['nome'] ?? ''));
        $email          = (string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $senha          = (string) ($_POST['senha'] ?? '');
        $confirmarSenha = (string) ($_POST['confirmar_senha'] ?? '');
        $nivelInput     = (string) ($_POST['nivel'] ?? '');
        $nivel          = in_array($nivelInput, ['Administrador','Professor', 'Convidado'], true) ? $nivelInput : 'Convidado';

        if ($nome === '' || $email === '') {
            Flash::set('erro', 'Nome e E-mail são campos obrigatórios.');
            $destino = $id ? "index.php?acao=usuario_editar&id={$id}" : "index.php?acao=usuario_criar";
            header("Location: {$destino}");
            exit;
        }

        if ($id) {
            // Edição: senha é opcional
            $senhaHash = null;
            if ($senha !== '') {
                if ($senha !== $confirmarSenha) {
                    Flash::set('erro', 'As senhas não coincidem.');
                    header("Location: index.php?acao=usuario_editar&id={$id}");
                    exit;
                }
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            }

            $this->usuarioModel->atualizar($id, $nome, $email, $nivel, $senhaHash);
            Flash::set('sucesso', 'Usuário atualizado com sucesso!');
        } else {
            // Cadastro: senha é obrigatória
            if ($senha === '' || $senha !== $confirmarSenha) {
                Flash::set('erro', 'A senha é obrigatória e deve coincidir com a confirmação.');
                header('Location: index.php?acao=usuario_criar');
                exit;
            }

            // Se o banco estiver vazio, o primeiro usuário registrado será Administrador
            if (empty($this->usuarioModel->listarTodos())) {
                $nivel = 'Administrador';
            } elseif (($_SESSION['usuario_nivel'] ?? '') !== 'Administrador') {
                $nivel = 'convidado';
            }

            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            if (!$this->usuarioModel->criar($nome, $email, $senhaHash, $nivel)) {
                Flash::set('erro', 'Erro ao cadastrar. Verifique se o e-mail já está em uso.');
                header('Location: index.php?acao=usuario_criar');
                exit;
            }

            Flash::set('sucesso', 'Cadastro realizado com sucesso! Faça seu login.');

            if (!isset($_SESSION['usuario_id'])) {
                header('Location: index.php?acao=login');
                exit;
            }
        }

        header('Location: index.php?acao=usuarios');
        exit;
    }

    public function excluir(int $id): void
    {
        $this->usuarioModel->excluir($id);
        Flash::set('sucesso', 'Usuário excluído com sucesso!');
        header('Location: index.php?acao=usuarios');
        exit;
    }

    // --- HELPER DE RENDERIZAÇÃO ---

    private function render(string $view, array $dados = []): void
    {
        extract($dados);

        ob_start();
        require __DIR__ . "/../views/{$view}.php";
        $conteudo = ob_get_clean();

        require __DIR__ . "/../views/layout.php";
    }
}
