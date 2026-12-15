<?php

namespace Sysell;

class VentaService
{
    private StockService $stockService;
    private array $ventas = [];

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function registrarVenta(
        string $local,
        string $sku,
        int $cantidad,
        float $descuentoPorcentaje,
        string $medioPago,
        float $montoRecibido
    ): array {
        $medioPago = strtoupper($medioPago);

        if (!in_array($medioPago, ['EFECTIVO', 'YAPE', 'PLIN', 'TARJETA'], true)) {
            throw new \InvalidArgumentException('Medio de pago no valido');
        }

        if ($cantidad <= 0 || $descuentoPorcentaje < 0 || $descuentoPorcentaje > 100) {
            throw new \InvalidArgumentException('Datos de venta no validos');
        }

        if ($cantidad > $this->stockService->consultarStock($local, $sku)) {
            throw new \RuntimeException('Stock insuficiente');
        }

        $precio = $this->stockService->obtenerPrecio($local, $sku);
        $subtotal = round($precio * $cantidad, 2);
        $descuento = round($subtotal * ($descuentoPorcentaje / 100), 2);
        $total = round($subtotal - $descuento, 2);

        if ($montoRecibido < $total) {
            throw new \RuntimeException('Monto recibido insuficiente');
        }

        $vuelto = $medioPago === 'EFECTIVO' ? round($montoRecibido - $total, 2) : 0.0;

        $this->stockService->descontarStock($local, $sku, $cantidad);

        $venta = [
            'id' => count($this->ventas) + 1,
            'local' => $local,
            'sku' => $sku,
            'cantidad' => $cantidad,
            'subtotal' => $subtotal,
            'descuento' => $descuento,
            'total' => $total,
            'medio_pago' => $medioPago,
            'monto_recibido' => $montoRecibido,
            'vuelto' => $vuelto,
            'estado' => 'COMPLETADA',
        ];

        $this->ventas[] = $venta;

        return $venta;
    }

    public function listarVentas(): array
    {
        return $this->ventas;
    }
}
