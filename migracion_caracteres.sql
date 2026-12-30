-- Limpia los textos que se guardaron con codigos HTML (ej. D&#039;Angelo -> D'Angelo).
-- Ejecutar en phpMyAdmin (pestaña SQL) DESPUES de actualizar el codigo.
-- Haz antes un respaldo: phpMyAdmin -> urbacontrol -> Exportar.
-- No borra registros ni cambia fechas.

UPDATE `ingresos_taxi` SET
  `numero_casa` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`numero_casa`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `placa` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`placa`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `empresa` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`empresa`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `color` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`color`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `nombre_conductor` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`nombre_conductor`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `cedula` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`cedula`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `observaciones` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`observaciones`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&');

UPDATE `ingresos_pie` SET
  `numero_casa` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`numero_casa`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `nombre_visitante` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`nombre_visitante`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `cedula` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`cedula`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `motivo_visita` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`motivo_visita`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `autorizado_por` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`autorizado_por`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `observaciones` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`observaciones`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&');

UPDATE `viviendas` SET
  `numero` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`numero`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `propietario` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`propietario`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `telefono` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`telefono`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&');

UPDATE `usuarios` SET
  `nombre` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`nombre`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&'),
  `usuario` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`usuario`,'&#039;',''''),'&quot;','"'),'&lt;','<'),'&gt;','>'),'&amp;','&');
