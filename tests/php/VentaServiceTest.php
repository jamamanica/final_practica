<?php

namespace Sysell\Tests;

use PHPUnit\Framework\TestCase;
use Sysell\StockService;
use Sysell\VentaService;

class VentaServiceTest extends TestCase
{
    public function testVentaConDescuentoYVuelto(): void
    {
        $stock = new StockService();
        $stock->registrarPrenda('Local 1', 'CAM-OXF-M', 100.00, 10, 2);

        $ventas = new VentaService($stock);
        $venta = $ventas->registrarVenta('Local 1', 'CAM-OXF-M', 2, 10, 'EFECTIVO', 200.00);

        $this->assertSame(180.0, $venta['total']);
        $this->assertSame(20.0, $venta['vuelto']);
        $this->assertSame(8, $stock->consultarStock('Local 1', 'CAM-OXF-M'));
    }

    public function testRechazarPagoInsuficiente(): void
    {
        $stock = new StockService();
        $stock->registrarPrenda('Local 1', 'POL-BAS-L', 50.00, 5, 2);
        $ventas = new VentaService($stock);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Monto recibido insuficiente');

        $ventas->registrarVenta('Local 1', 'POL-BAS-L', 2, 0, 'EFECTIVO', 80.00);
    }

    public function testRechazarFaltaDeStock(): void
    {
        $stock = new StockService();
        $stock->registrarPrenda('Local 1', 'JEA-SLI-32', 120.00, 1, 2);
        $ventas = new VentaService($stock);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Stock insuficiente');

        $ventas->registrarVenta('Local 1', 'JEA-SLI-32', 3, 0, 'YAPE', 360.00);
    }

    public function testListarVentasRegistradas(): void
    {
        $stock = new StockService();
        $stock->registrarPrenda('Local 1', 'CAM-OXF-M', 100.00, 10, 2);
        $ventas = new VentaService($stock);

        $ventas->registrarVenta('Local 1', 'CAM-OXF-M', 1, 0, 'YAPE', 100.00);

        $this->assertCount(1, $ventas->listarVentas());
    }
}
