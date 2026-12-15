<?php

namespace Sysell\Tests;

use PHPUnit\Framework\TestCase;
use Sysell\StockService;

class StockServiceTest extends TestCase
{
    public function testRegistrarYConsultarStock(): void
    {
        $stock = new StockService();
        $stock->registrarPrenda('Local 1', 'CAM-OXF-M', 85.00, 15, 5);

        $this->assertSame(15, $stock->consultarStock('Local 1', 'CAM-OXF-M'));
        $this->assertFalse($stock->tieneAlertaStockBajo('Local 1', 'CAM-OXF-M'));
    }

    public function testAlertaStockBajo(): void
    {
        $stock = new StockService();
        $stock->registrarPrenda('Local 1', 'POL-BAS-L', 45.00, 6, 5);

        $stock->descontarStock('Local 1', 'POL-BAS-L', 2);

        $this->assertSame(4, $stock->consultarStock('Local 1', 'POL-BAS-L'));
        $this->assertTrue($stock->tieneAlertaStockBajo('Local 1', 'POL-BAS-L'));
    }

    public function testNoPermiteStockNegativo(): void
    {
        $stock = new StockService();
        $stock->registrarPrenda('Local 1', 'JEA-SLI-32', 120.00, 2, 3);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Stock insuficiente');

        $stock->descontarStock('Local 1', 'JEA-SLI-32', 5);
    }
}
