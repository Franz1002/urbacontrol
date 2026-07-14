-- Migración completa de UrbaControl para la PC de producción
-- Combina en un solo archivo las 3 migraciones que hicimos en la laptop:
--   1) Campo "empresa" (radio móvil) para taxis
--   2) Ampliación de "motivo" con las opciones de delivery
--   3) Campos secundarios opcionales para el registro rápido
--
-- Es seguro correrla sobre una base con datos reales: solo agrega una columna
-- y cambia qué valores acepta cada campo. NO borra ni modifica ningún registro
-- ya existente.
--
-- Ejecutar UNA sola vez en phpMyAdmin (pestaña SQL) o consola MySQL,
-- antes de subir el código nuevo a esa PC.

ALTER TABLE `ingresos_taxi`
  ADD COLUMN `empresa` VARCHAR(60) NULL AFTER `placa`,
  MODIFY COLUMN `placa` VARCHAR(20) NULL,
  MODIFY COLUMN `color` VARCHAR(40) NULL,
  MODIFY COLUMN `nombre_conductor` VARCHAR(100) NULL,
  MODIFY COLUMN `cedula` VARCHAR(20) NULL,
  MODIFY COLUMN `motivo` ENUM(
    'dejar_pasajero',
    'recoger_pasajero',
    'moto_delivery',
    'auto_delivery',
    'repartidor_pedido',
    'entrega_encomienda'
  ) NULL;
