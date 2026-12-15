<?php

namespace Sysell\Tests;

use PHPUnit\Framework\TestCase;
use Sysell\AuthService;

class AuthServiceTest extends TestCase
{
    public function testLoginExitoso(): void
    {
        $auth = new AuthService();
        $auth->registrarUsuario('admin', '123456', 'ADMINISTRADOR');

        $res = $auth->iniciarSesion('admin', '123456');

        $this->assertTrue($res['ok']);
        $this->assertSame('ADMINISTRADOR', $res['rol']);
    }

    public function testBloqueoAlTercerFallo(): void
    {
        $auth = new AuthService();
        $auth->registrarUsuario('vendedor1', 'clave123', 'VENDEDOR');

        $auth->iniciarSesion('vendedor1', 'mal1');
        $auth->iniciarSesion('vendedor1', 'mal2');
        $res = $auth->iniciarSesion('vendedor1', 'mal3');

        $this->assertFalse($res['ok']);
        $this->assertTrue($auth->estaBloqueado('vendedor1'));
        $this->assertFalse($auth->iniciarSesion('vendedor1', 'clave123')['ok']);
    }

    public function testPermisosPorRol(): void
    {
        $auth = new AuthService();
        $auth->registrarUsuario('admin', '123456', 'ADMINISTRADOR');
        $auth->registrarUsuario('vendedor1', '123456', 'VENDEDOR');

        $this->assertTrue($auth->tienePermiso('admin', 'gestion_usuarios'));
        $this->assertTrue($auth->tienePermiso('vendedor1', 'pos'));
        $this->assertFalse($auth->tienePermiso('vendedor1', 'gestion_usuarios'));
    }
}
