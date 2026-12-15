<?php

namespace Sysell;

class StockService
{
    private array $inventario = [];

    public function registrarPrenda(string $local, string $sku, float $precio, int $stock, int $minimo = 5): void
    {
        if ($precio <= 0 || $stock < 0 || $minimo < 0) {
            throw new \InvalidArgumentException('Datos de prenda no validos');
        }

        $this->inventario[$local][$sku] = [
            'precio' => $precio,
            'stock' => $stock,
            'minimo' => $minimo,
        ];
    }

    public function consultarStock(string $local, string $sku): int
    {
        if (!isset($this->inventario[$local][$sku])) {
            throw new \RuntimeException('Prenda no encontrada');
        }

        return $this->inventario[$local][$sku]['stock'];
    }

    public function obtenerPrecio(string $local, string $sku): float
    {
        if (!isset($this->inventario[$local][$sku])) {
            throw new \RuntimeException('Prenda no encontrada');
        }

        return $this->inventario[$local][$sku]['precio'];
    }

    public function descontarStock(string $local, string $sku, int $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new \InvalidArgumentException('Cantidad no valida');
        }

        $actual = $this->consultarStock($local, $sku);

        if ($cantidad > $actual) {
            throw new \RuntimeException('Stock insuficiente');
        }

        $this->inventario[$local][$sku]['stock'] = $actual - $cantidad;
    }

    public function tieneAlertaStockBajo(string $local, string $sku): bool
    {
        if (!isset($this->inventario[$local][$sku])) {
            throw new \RuntimeException('Prenda no encontrada');
        }

        $item = $this->inventario[$local][$sku];
        return $item['stock'] <= $item['minimo'];
    }
}
