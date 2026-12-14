-- Give the Races screen its own page ID instead of sharing Configuración (pg=25).
INSERT IGNORE INTO pagina (idpag, titpag, nompag, mostpag, icopag, rutpag, idmod, ordpag, descpag)
SELECT 32, 'Razas de mascotas', 'Razas de mascotas', '1', 'fa-solid fa-paw', 'home.php?pg=32', m.idmod, 280, 'Vista vcofraz.php'
FROM modulo m
WHERE m.nommod = 'Configuración';

UPDATE pagina
SET nompag = 'Razas de mascotas'
WHERE idpag = 32 AND titpag = 'Razas de mascotas';

INSERT IGNORE INTO pagxper (idpag, idperf)
SELECT 32, idperf
FROM perfil
WHERE nomperf = 'Admin'
  AND EXISTS (SELECT 1 FROM pagina WHERE idpag = 32 AND nompag = 'Razas de mascotas');
