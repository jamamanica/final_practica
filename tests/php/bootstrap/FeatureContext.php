<?php

use Behat\Behat\Context\Context;
use Sysell\AuthService;
use Sysell\StockService;
use Sysell\VentaService;

class FeatureContext implements Context
{
    private AuthService $authService;
    private StockService $stockService;
    private VentaService $ventaService;
    private array $resultadoLogin = [];
    private ?bool $resultadoPermiso = null;
    private array $resultadoVenta = [];
    private ?string $ultimoError = null;

    public function __construct()
    {
        $this->authService = new AuthService();
        $this->stockService = new StockService();
        $this->ventaService = new VentaService($this->stockService);
    }

    /**
     * @Given /^existe un usuario activo "([^"]*)" con clave "([^"]*)" y rol "([^"]*)"$/
     */
    public function existeUnUsuarioActivo(string $username, string $clave, string $rol): void
    {
        $this->authService->registrarUsuario($username, $clave, $rol);
    }

    /**
     * @When /^intenta iniciar sesion con usuario "([^"]*)" y clave "([^"]*)"$/
     */
    public function intentaIniciarSesion(string $username, string $clave): void
    {
        $this->resultadoLogin = $this->authService->iniciarSesion($username, $clave);
    }

    /**
     * @Then /^el acceso es concedido con el rol "([^"]*)"$/
     */
    public function elAccesoEsConcedidoConElRol(string $rolEsperado): void
    {
        if (($this->resultadoLogin['ok'] ?? false) !== true || ($this->resultadoLogin['rol'] ?? null) !== $rolEsperado) {
            throw new \RuntimeException('Fallo el inicio de sesion esperado.');
        }
    }

    /**
     * @When /^ingresa una clave incorrecta (\d+) veces seguidas para "([^"]*)"$/
     */
    public function ingresaClaveIncorrecta(string $veces, string $username): void
    {
        for ($i = 0; $i < (int) $veces; $i++) {
            $this->resultadoLogin = $this->authService->iniciarSesion($username, 'incorrecta');
        }
    }

    /**
     * @Then /^la cuenta "([^"]*)" queda bloqueada$/
     */
    public function laCuentaQuedaBloqueada(string $username): void
    {
        if (!$this->authService->estaBloqueado($username)) {
            throw new \RuntimeException('La cuenta deberia estar bloqueada.');
        }
    }

    /**
     * @When /^verifico si "([^"]*)" tiene permiso para "([^"]*)"$/
     */
    public function verificoPermiso(string $username, string $modulo): void
    {
        $this->resultadoPermiso = $this->authService->tienePermiso($username, $modulo);
    }

    /**
     * @Then /^el permiso es denegado$/
     */
    public function elPermisoEsDenegado(): void
    {
        if ($this->resultadoPermiso !== false) {
            throw new \RuntimeException('El permiso debia ser denegado.');
        }
    }

    /**
     * @Given /^el inventario esta inicializado$/
     */
    public function inventarioInicializado(): void
    {
        $this->stockService = new StockService();
        $this->ventaService = new VentaService($this->stockService);
    }

    /**
     * @Given /^existe la prenda "([^"]*)" con precio ([\d.]+), stock (\d+) y minimo (\d+) en "([^"]*)"$/
     * @When /^registro la prenda "([^"]*)" con precio ([\d.]+), stock (\d+) y minimo (\d+) en "([^"]*)"$/
     */
    public function registrarPrenda(string $sku, string $precio, string $stock, string $minimo, string $local): void
    {
        $this->stockService->registrarPrenda($local, $sku, (float) $precio, (int) $stock, (int) $minimo);
    }

    /**
     * @When /^descuento (\d+) unidades de "([^"]*)" en "([^"]*)"$/
     */
    public function descuentoUnidades(string $cantidad, string $sku, string $local): void
    {
        $this->stockService->descontarStock($local, $sku, (int) $cantidad);
    }

    /**
     * @When /^intento descontar (\d+) unidades de "([^"]*)" en "([^"]*)"$/
     */
    public function intentoDescontar(string $cantidad, string $sku, string $local): void
    {
        $this->ultimoError = null;
        try {
            $this->stockService->descontarStock($local, $sku, (int) $cantidad);
        } catch (\RuntimeException $e) {
            $this->ultimoError = $e->getMessage();
        }
    }

    /**
     * @Then /^el stock disponible de "([^"]*)" en "([^"]*)" es (\d+)$/
     */
    public function stockDisponibleEs(string $sku, string $local, string $esperado): void
    {
        $actual = $this->stockService->consultarStock($local, $sku);
        if ($actual !== (int) $esperado) {
            throw new \RuntimeException("Stock esperado {$esperado}, actual {$actual}.");
        }
    }

    /**
     * @Then /^la prenda "([^"]*)" en "([^"]*)" tiene alerta de stock bajo$/
     */
    public function tieneAlertaStockBajo(string $sku, string $local): void
    {
        if (!$this->stockService->tieneAlertaStockBajo($local, $sku)) {
            throw new \RuntimeException('Deberia tener alerta de stock bajo.');
        }
    }

    /**
     * @Then /^la operacion de stock falla con mensaje "([^"]*)"$/
     * @Then /^la venta falla con mensaje "([^"]*)"$/
     */
    public function operacionFallaConMensaje(string $mensaje): void
    {
        if ($this->ultimoError !== $mensaje) {
            throw new \RuntimeException("Error esperado '{$mensaje}', obtenido '{$this->ultimoError}'.");
        }
    }

    /**
     * @When /^registro una venta de (\d+) unidades de "([^"]*)" en "([^"]*)" con ([\d.]+) porciento de descuento pagando ([\d.]+) en "([^"]*)"$/
     */
    public function registroVenta(string $cantidad, string $sku, string $local, string $descuento, string $monto, string $medio): void
    {
        $this->resultadoVenta = $this->ventaService->registrarVenta(
            $local,
            $sku,
            (int) $cantidad,
            (float) $descuento,
            $medio,
            (float) $monto
        );
    }

    /**
     * @When /^intento registrar una venta de (\d+) unidades de "([^"]*)" en "([^"]*)" con ([\d.]+) porciento de descuento pagando ([\d.]+) en "([^"]*)"$/
     */
    public function intentoRegistrarVenta(string $cantidad, string $sku, string $local, string $descuento, string $monto, string $medio): void
    {
        $this->ultimoError = null;
        try {
            $this->resultadoVenta = $this->ventaService->registrarVenta(
                $local,
                $sku,
                (int) $cantidad,
                (float) $descuento,
                $medio,
                (float) $monto
            );
        } catch (\RuntimeException $e) {
            $this->ultimoError = $e->getMessage();
        }
    }

    /**
     * @Then /^el total de la venta es ([\d.]+) y el vuelto es ([\d.]+)$/
     */
    public function totalYVueltoSon(string $total, string $vuelto): void
    {
        if ((float) ($this->resultadoVenta['total'] ?? -1) !== (float) $total || (float) ($this->resultadoVenta['vuelto'] ?? -1) !== (float) $vuelto) {
            throw new \RuntimeException('Total o vuelto incorrecto.');
        }
    }
}
