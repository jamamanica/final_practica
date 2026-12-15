<?php

namespace Sysell;

class AuthService
{
    private array $usuarios = [];

    public function registrarUsuario(string $username, string $password, string $rol): void
    {
        $rol = strtoupper($rol);
        if (!in_array($rol, ['ADMINISTRADOR', 'VENDEDOR'], true)) {
            throw new \InvalidArgumentException('Rol no valido');
        }

        $this->usuarios[$username] = [
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'rol' => $rol,
            'intentos' => 0,
            'bloqueado' => false,
        ];
    }

    public function iniciarSesion(string $username, string $password): array
    {
        if (!isset($this->usuarios[$username])) {
            return ['ok' => false, 'mensaje' => 'Credenciales invalidas', 'rol' => null];
        }

        $usuario = &$this->usuarios[$username];

        if ($usuario['bloqueado']) {
            return ['ok' => false, 'mensaje' => 'Cuenta bloqueada', 'rol' => null];
        }

        if (password_verify($password, $usuario['password_hash'])) {
            $usuario['intentos'] = 0;
            return ['ok' => true, 'mensaje' => 'Acceso concedido', 'rol' => $usuario['rol']];
        }

        $usuario['intentos']++;

        if ($usuario['intentos'] >= 3) {
            $usuario['bloqueado'] = true;
            return ['ok' => false, 'mensaje' => 'Cuenta bloqueada', 'rol' => null];
        }

        return ['ok' => false, 'mensaje' => 'Credenciales invalidas', 'rol' => null];
    }

    public function estaBloqueado(string $username): bool
    {
        return isset($this->usuarios[$username]) && $this->usuarios[$username]['bloqueado'];
    }

    public function tienePermiso(string $username, string $modulo): bool
    {
        if (!isset($this->usuarios[$username])) {
            return false;
        }

        if ($this->usuarios[$username]['rol'] === 'ADMINISTRADOR') {
            return true;
        }

        return in_array($modulo, ['pos', 'consultar_stock', 'historial_ventas'], true);
    }
}
