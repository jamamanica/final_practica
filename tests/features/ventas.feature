Feature: Registro rapido de ventas en mostrador
  Como Vendedor de la tienda Machi's
  Quiero registrar ventas calculando total, descuento y vuelto
  Para atender rapido y mantener actualizado el stock

  Scenario: Venta exitosa en efectivo con descuento y vuelto
    Given existe la prenda "CAM-OXF-M" con precio 100.00, stock 10 y minimo 2 en "Local 1"
    When registro una venta de 2 unidades de "CAM-OXF-M" en "Local 1" con 10 porciento de descuento pagando 200.00 en "EFECTIVO"
    Then el total de la venta es 180.00 y el vuelto es 20.00
    And el stock disponible de "CAM-OXF-M" en "Local 1" es 8

  Scenario: Rechazar venta por pago insuficiente
    Given existe la prenda "POL-BAS-L" con precio 50.00, stock 5 y minimo 2 en "Local 1"
    When intento registrar una venta de 2 unidades de "POL-BAS-L" en "Local 1" con 0 porciento de descuento pagando 80.00 en "EFECTIVO"
    Then la venta falla con mensaje "Monto recibido insuficiente"
    And el stock disponible de "POL-BAS-L" en "Local 1" es 5

  Scenario: Rechazar venta por falta de stock
    Given existe la prenda "JEA-SLI-32" con precio 120.00, stock 1 y minimo 2 en "Local 1"
    When intento registrar una venta de 3 unidades de "JEA-SLI-32" en "Local 1" con 0 porciento de descuento pagando 360.00 en "YAPE"
    Then la venta falla con mensaje "Stock insuficiente"
