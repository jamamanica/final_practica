Feature: Control de stock por local y alertas
  Como Administrador de la tienda Machi's
  Quiero registrar y consultar el stock por local
  Para evitar quedarme sin mercaderia

  Scenario: Registrar prenda con stock inicial en un local
    Given el inventario esta inicializado
    When registro la prenda "CAM-OXF-M" con precio 85.00, stock 15 y minimo 5 en "Local 1"
    Then el stock disponible de "CAM-OXF-M" en "Local 1" es 15

  Scenario: Emitir alerta cuando el stock baja al minimo
    Given existe la prenda "POL-BAS-L" con precio 45.00, stock 6 y minimo 5 en "Local 1"
    When descuento 2 unidades de "POL-BAS-L" en "Local 1"
    Then el stock disponible de "POL-BAS-L" en "Local 1" es 4
    And la prenda "POL-BAS-L" en "Local 1" tiene alerta de stock bajo

  Scenario: No permitir stock negativo
    Given existe la prenda "JEA-SLI-32" con precio 120.00, stock 2 y minimo 3 en "Local 1"
    When intento descontar 5 unidades de "JEA-SLI-32" en "Local 1"
    Then la operacion de stock falla con mensaje "Stock insuficiente"
