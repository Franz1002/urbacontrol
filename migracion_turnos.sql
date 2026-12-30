-- Tabla de entregas de turno entre guardias.
-- Ejecutar UNA vez en phpMyAdmin (base urbacontrol -> pestaña SQL).
-- Solo crea una tabla nueva: no toca los registros existentes.

CREATE TABLE IF NOT EXISTS turnos (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  entregado_por   INT NULL,
  entrega_nombre  VARCHAR(100) NOT NULL,
  desde           DATETIME NOT NULL,
  entregado_en    DATETIME NOT NULL,
  novedades       TEXT NOT NULL,
  resumen         MEDIUMTEXT NOT NULL,
  recibido_por    INT NULL,
  recibe_nombre   VARCHAR(100) NULL,
  recibido_en     DATETIME NULL,
  FOREIGN KEY (entregado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
  FOREIGN KEY (recibido_por)  REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
