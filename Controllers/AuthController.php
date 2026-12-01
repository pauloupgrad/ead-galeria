<?php

declare(strict_types=1);

namespace Controllers;

use Models\UsuarioModel;
use Helpers\Flash;

readonly class AuthController
{
    public function __construct(
        private UsuarioModel $usuarioModel
    ) {}

    public function formLogin(): void
    {
        $this->render('login');
    }

    public function login(): void
    {
        $email = (string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $senha = (string) ($_POST['senha'] ?? '');

        $usuario = $this->usuarioModel->buscarPorEmail($email);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id']    = $usuario['id'];
            $_SESSION['usuario_nome']  = $usuario['nome'];
            $_SESSION['usuario_nivel'] = $usuario['nivel'];

            Flash::set('sucesso', 'Bem-vindo, ' . $usuario['nome'] . '!');
            header('Location: index.php?acao=index');
            exit;
        }

        Flash::set('erro', 'E-mail ou senha inválidos.');
        header('Location: index.php?acao=login');
        exit;
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?acao=login');
        exit;
    }

    private function render(string $view, array $dados = []): void
    {
        extract($dados);

        ob_start();
        require __DIR__ . "/../views/{$view}.php";
        $conteudo = ob_get_clean();

        require __DIR__ . "/../views/layout.php";
    }

    public function alternarTema(): void
    {
        // Se ainda não existe na sessão, assume true (padrão atual do seu layout) e inverte
        $temaAtual = $_SESSION['tema_escuro'] ?? true;
        $_SESSION['tema_escuro'] = !$temaAtual;

        // Volta exatamente para a página onde o usuário estava
        $paginaAnterior = $_SERVER['HTTP_REFERER'] ?? 'index.php?acao=index';
        header("Location: {$paginaAnterior}");
        exit;
    }
}
