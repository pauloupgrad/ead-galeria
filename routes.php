<?php

use Config\Database;
use Models\CursoModel;
use Models\UsuarioModel;
use Controllers\CursoController;
use Controllers\UsuarioController;
use Controllers\AuthController;
use Helpers\Flash;

include 'Config/config.php';

$db = Database::getConnection();

// Models
$cursoModel   = new CursoModel($db);
$usuarioModel = new UsuarioModel($db);

// Controllers
$cursoController   = new CursoController($cursoModel);
$usuarioController = new UsuarioController($usuarioModel);
$authController    = new AuthController($usuarioModel);

$acao    = $_GET['acao'] ?? 'index';
$id      = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$videoId = filter_input(INPUT_GET, 'video_id', FILTER_VALIDATE_INT) ?: null;

// --- 1. PROTEÇÃO DE AUTENTICAÇÃO (PÚBLICO VS PRIVADO) ---
$rotasPublicas = ['login', 'autenticar', 'usuario_criar', 'usuario_salvar', 'alternar_tema'];

if (!isset($_SESSION['usuario_id']) && !in_array($acao, $rotasPublicas, true)) {
    header('Location: index.php?acao=login');
    exit;
}

// --- 2. PROTEÇÃO DE NÍVEL (APENAS ADMINISTRADOR) ---
$rotasAdmin = [
    // Gestão de Usuários
    'usuarios',
    'usuario_editar',
    'usuario_excluir',

    // Gestão de Cursos, Módulos e Aulas
    'exibir',
    'criar',
    'editar',
    'salvar',
    'excluir',
    'adicionar_modulo',
    'excluir_modulo',
    'adicionar_video',
    'excluir_video'
];

// --- 2. PROTEÇÃO DE NÍVEL (APENAS PROFESSOR) ---
$rotasProfessor = [
    // Gestão de Cursos, Módulos e Aulas
    'exibir',
    'criar',
    'editar',
    'salvar',
    'adicionar_modulo',
    'adicionar_video'
];

if (
    in_array($acao, $rotasAdmin, true) && ($_SESSION['usuario_nivel'] ?? '') !== 'Administrador' &&
    in_array($acao, $rotasProfessor, true) && ($_SESSION['usuario_nivel'] ?? '') !== 'Professor'
) {
    Flash::set('erro', 'Acesso restrito. Apenas administradores podem gerenciar cursos, aulas e usuários.');
    header('Location: index.php?acao=index');
    exit;
}

// --- 3. ROTEAMENTO ---
match ($acao) {
    // Autenticação
    'login'            => $authController->formLogin(),
    'autenticar'       => $authController->login(),
    'logout'           => $authController->logout(),
    'alternar_tema'    => $authController->alternarTema(),
    // CRUD de Usuários
    'usuarios'         => $usuarioController->index(),
    'usuario_criar'    => $usuarioController->formulario(),
    'usuario_editar'   => $usuarioController->formulario($id),
    'usuario_salvar'   => $usuarioController->salvar(),
    'usuario_excluir'  => $usuarioController->excluir($id),

    // CRUD de Cursos (Admin) e Visualização de Aulas (Todos)
    'index'            => $cursoController->index(),
    'exibir'           => $cursoController->exibir($id),
    'assistir'         => $cursoController->assistir($id, $videoId),
    'concluir_aula'    => $cursoController->concluirAula(),
    'criar'            => $cursoController->formulario(),
    'editar'           => $cursoController->formulario($id),
    'salvar'           => $cursoController->salvar(),
    'excluir'          => $cursoController->excluir($id),
    'adicionar_modulo' => $cursoController->adicionarModulo(),
    'excluir_modulo'   => $cursoController->excluirModulo(),
    'adicionar_video'  => $cursoController->adicionarVideo(),
    'excluir_video'    => $cursoController->excluirVideo(),
    default            => $cursoController->index(),
};
