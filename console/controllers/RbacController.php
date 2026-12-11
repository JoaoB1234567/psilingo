
<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\helpers\Console;
use yii\rbac\Permission;
use yii\rbac\Role;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        // ==========================================
        // 1. CRIAR OU ATUALIZAR PERMISSÕES
        // ==========================================

        $permissions = [
            // Acesso ao Back-Office
            'accessBackend' => 'Acesso ao painel de administração (Back-Office)',

            // Utilizadores
            'createUser' => 'Criar utilizadores no Back-Office',
            'viewUsers' => 'Listar e pesquisar utilizadores',
            'updateUser' => 'Editar utilizadores e atribuir papéis',
            'deleteUser' => 'Desativar ou ativar utilizadores',

            // Línguas
            'createLanguage' => 'Criar línguas',
            'viewLanguage' => 'Visualizar línguas',
            'updateLanguage' => 'Editar línguas',
            'deleteLanguage' => 'Remover línguas',

            // Temas e níveis
            'createTheme' => 'Criar temas e níveis',
            'viewThemes' => 'Visualizar temas e níveis',
            'updateTheme' => 'Editar temas e níveis',
            'deleteTheme' => 'Remover temas e níveis',

            // Perguntas e respostas
            'createExercise' => 'Adicionar perguntas e respostas',
            'viewExercises' => 'Visualizar perguntas e respostas',
            'updateExercise' => 'Editar perguntas e respostas',
            'deleteExercise' => 'Eliminar perguntas e respostas',

            // Histórico global
            'reviewContent' => 'Consultar histórico global de exercícios realizados e rever conteúdos',

            // Cliente autenticado
            'enrollCourse' => 'Inscrever-se numa língua',
            'solveExercises' => 'Resolver exercícios das línguas inscritas',
            'viewOwnProgress' => 'Consultar o próprio progresso e histórico',
            'manageOwnProfile' => 'Visualizar e editar o próprio perfil',

            // Gestão de inscrições (Sys Admin)
            'viewEnrollments' => 'Consultar inscrições nas línguas',
            'createEnrollment' => 'Criar inscrições nas línguas',
            'updateEnrollment' => 'Editar inscrições nas línguas',
            'deleteEnrollment' => 'Eliminar inscrições nas línguas',
        ];

        foreach ($permissions as $name => $description) {
            $this->ensurePermission($auth, $name, $description);
        }

        // ==========================================
        // 2. CRIAR OU ATUALIZAR PAPÉIS
        // ==========================================

        $roles = [
            'clienteAutenticado' => 'Cliente autenticado (Front-Office e aplicação mobile)',
            'gestorCursos' => 'Gestor de línguas e conteúdos (Back-Office)',
            'sysAdmin' => 'Administrador do sistema (Gestão total do Back-Office)',
        ];

        foreach ($roles as $name => $description) {
            $this->ensureRole($auth, $name, $description);
        }

        // ==========================================
        // 3. RECONSTRUIR HIERARQUIAS
        // ==========================================

        // Remover as relações anteriores destes três papéis.
        // Não remove as atribuições dos utilizadores.
        $this->clearRoleChildren($auth, 'clienteAutenticado');
        $this->clearRoleChildren($auth, 'gestorCursos');
        $this->clearRoleChildren($auth, 'sysAdmin');

        // ------------------------------------------
        // CLIENTE AUTENTICADO
        // ------------------------------------------

        $clientPermissions = [
            'viewLanguage',
            'viewThemes',
            'enrollCourse',
            'solveExercises',
            'viewOwnProgress',
            'manageOwnProfile',
        ];

        foreach ($clientPermissions as $permission) {
            $auth->addChild(
                $auth->getRole('clienteAutenticado'),
                $auth->getPermission($permission)
            );
        }

        // ------------------------------------------
        // GESTOR DE CURSOS
        // ------------------------------------------

        $managerPermissions = [
            'accessBackend',

            // Línguas
            'createLanguage',
            'viewLanguage',
            'updateLanguage',
            'deleteLanguage',

            // Temas e níveis
            'createTheme',
            'viewThemes',
            'updateTheme',
            'deleteTheme',

            // Perguntas e respostas
            'createExercise',
            'viewExercises',
            'updateExercise',
            'deleteExercise',
        ];

        foreach ($managerPermissions as $permission) {
            $auth->addChild(
                $auth->getRole('gestorCursos'),
                $auth->getPermission($permission)
            );
        }

        // IMPORTANTE:
        // O gestorCursos NÃO recebe:
        // - reviewContent
        // - viewUsers
        // - createUser
        // - updateUser
        // - deleteUser
        // - permissões de gestão de inscrições

        // ------------------------------------------
        // SYS ADMIN
        // ------------------------------------------

        // O administrador herda todas as permissões
        // do gestor de cursos.
        $auth->addChild(
            $auth->getRole('sysAdmin'),
            $auth->getRole('gestorCursos')
        );

        // Gestão de utilizadores
        $adminPermissions = [
            'createUser',
            'viewUsers',
            'updateUser',
            'deleteUser',

            // Histórico global
            'reviewContent',

            // Gestão de inscrições
            'viewEnrollments',
            'createEnrollment',
            'updateEnrollment',
            'deleteEnrollment',
        ];

        foreach ($adminPermissions as $permission) {
            $auth->addChild(
                $auth->getRole('sysAdmin'),
                $auth->getPermission($permission)
            );
        }

        // ==========================================
        // 4. CONFIRMAÇÃO
        // ==========================================

        Console::output('');
        Console::output('RBAC inicializado com sucesso.');
        Console::output('As atribuições dos utilizadores foram preservadas.');
        Console::output('');
        Console::output('clienteAutenticado: permissões de Front-Office.');
        Console::output('gestorCursos: gestão de conteúdos pedagógicos.');
        Console::output('sysAdmin: gestão total do Back-Office.');
        Console::output('');
        Console::output('O histórico global e as inscrições são exclusivos do Sys Admin.');

        return self::EXIT_CODE_NORMAL;
    }

    /**
     * Cria uma permissão caso não exista.
     * Se já existir, atualiza a descrição.
     */
    private function ensurePermission($auth, $name, $description)
    {
        $permission = $auth->getPermission($name);

        if ($permission === null) {
            $permission = $auth->createPermission($name);
            $permission->description = $description;

            $auth->add($permission);
        } else {
            $permission->description = $description;

            $auth->update($name, $permission);
        }

        return $permission;
    }

    /**
     * Cria um papel caso não exista.
     * Se já existir, atualiza a descrição.
     */
    private function ensureRole($auth, $name, $description)
    {
        $role = $auth->getRole($name);

        if ($role === null) {
            $role = $auth->createRole($name);
            $role->description = $description;

            $auth->add($role);
        } else {
            $role->description = $description;

            $auth->update($name, $role);
        }

        return $role;
    }

    /**
     * Remove as relações de um papel sem apagar
     * as atribuições dos utilizadores.
     */
    private function clearRoleChildren($auth, $roleName)
    {
        $role = $auth->getRole($roleName);

        if ($role === null) {
            return;
        }

        $children = $auth->getChildren($roleName);

        foreach ($children as $child) {
            $auth->removeChild($role, $child);
        }
    }
}
