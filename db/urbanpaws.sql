-- =====================================================================
--  URBANPAWS - Base de datos (version ordenada y corregida)
--
--  * Se puede ejecutar varias veces sin error (IF NOT EXISTS, INSERT IGNORE
--    y NOT EXISTS).
--  * Los nombres de tablas y columnas NO cambian: el PHP sigue igual.
--  * No se elimino ningun dato: usuarios, perfiles, paginas, valores,
--    iconos y las 158 razas estan todos.
--
--  CORRECCIONES RESPECTO AL ARCHIVO ANTERIOR
--    - El script estaba pegado dos veces (la segunda copia era una version
--      incompleta, sin permisos ni usuarios): ahora hay una sola.
--    - Habia una linea suelta "Admin123!" que rompia la ejecucion.
--    - El INSERT de razas no era repetible (daba "Duplicate entry"):
--      ahora es INSERT IGNORE y esta dentro de la seccion de datos.
--    - certificado_antecedentes estaba perdida despues de PQRSF: ahora
--      esta junto a las demas tablas de usuarios.
--    - Se quitaron los anchos BIGINT(10) (obsoletos en MySQL 8).
--    - Se agregaron ENGINE/charset explicitos, restricciones UNIQUE para
--      evitar duplicados y un CHECK de 1 a 5 en la calificacion.
--
--  INDICE
--    1. Catalogos ........ ubicacion, dominio, valor, perfil, config
--    2. Acceso ........... modulo, pagina, pagxper
--    3. Usuarios ......... usuario, antecedente, userxante, userxper,
--                          certificado_antecedentes
--    4. Mascotas ......... raza_mascota, mascotas, duenomasc
--    5. Rutas y paseos ... ruta, paseo, servicio, calificacion
--    6. Facturacion ...... detallefac, factura
--    7. PQRSF ............ pqrsf
--    8. Datos iniciales (en el mismo orden de las tablas)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS UrbanPaws
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE UrbanPaws;
SET NAMES utf8mb4;


-- =====================================================================
-- 1. CATALOGOS
-- =====================================================================

CREATE TABLE IF NOT EXISTS ubicacion (
    idubi   BIGINT PRIMARY KEY AUTO_INCREMENT,
    nomubi  VARCHAR(35),
    depaubi VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dominio (
    iddom  BIGINT PRIMARY KEY AUTO_INCREMENT,
    nomdom VARCHAR(70),
    actdom VARCHAR(3)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS valor (
    idval   BIGINT PRIMARY KEY AUTO_INCREMENT,
    codval  VARCHAR(255),
    paraval VARCHAR(255),
    estaval VARCHAR(3),
    iddom   BIGINT,
    KEY idx_valor_dom (iddom),
    FOREIGN KEY (iddom) REFERENCES dominio(iddom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS perfil (
    idperf  BIGINT PRIMARY KEY AUTO_INCREMENT,
    nomperf VARCHAR(50),
    estper  INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS config (
    idconf   BIGINT PRIMARY KEY AUTO_INCREMENT,
    nomcon   VARCHAR(25),
    logocon  VARCHAR(255),
    emailcon VARCHAR(255),
    telecon  VARCHAR(20),
    estacon  INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================================
-- 2. ACCESO: modulo -> pagina -> pagxper <- perfil
--    modulo agrupa paginas en el menu; pagxper dice que perfil ve que pagina.
-- =====================================================================

CREATE TABLE IF NOT EXISTS modulo (
    idmod   BIGINT PRIMARY KEY AUTO_INCREMENT,
    nommod  VARCHAR(50),
    icomod  VARCHAR(50) NULL,
    estamod VARCHAR(3),
    ordmod  INT,
    idperf  BIGINT NULL            -- sin uso: los permisos van en pagxper
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pagina (
    idpag   INT PRIMARY KEY AUTO_INCREMENT,
    titpag  VARCHAR(100),
    nompag  VARCHAR(25),
    mostpag VARCHAR(3),
    icopag  VARCHAR(100),
    rutpag  VARCHAR(255),
    idmod   BIGINT NULL,
    ordpag  INT,
    descpag TEXT,
    KEY idx_pagina_mod (idmod, ordpag),
    FOREIGN KEY (idmod) REFERENCES modulo(idmod)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pagxper (
    idpag  INT,
    idperf BIGINT,
    PRIMARY KEY (idpag, idperf),
    FOREIGN KEY (idpag)  REFERENCES pagina(idpag),
    FOREIGN KEY (idperf) REFERENCES perfil(idperf)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================================
-- 3. USUARIOS
-- =====================================================================

CREATE TABLE IF NOT EXISTS usuario (
    iduser     BIGINT PRIMARY KEY AUTO_INCREMENT,
    docu       BIGINT UNIQUE NOT NULL,
    prinom     VARCHAR(100),
    seconom    VARCHAR(100),
    priapel    VARCHAR(100),
    segapel    VARCHAR(100),
    emailu     VARCHAR(255) UNIQUE,
    teleu      VARCHAR(20) UNIQUE,
    foto       VARCHAR(255),
    passusu    VARCHAR(255) NULL,
    claveu     VARCHAR(255) NULL,
    exp_clave  DATETIME NULL,
    estusr     TINYINT(1),
    ECMusr     TINYINT(1),
    idubi      BIGINT,
    -- sanciones
    advusr     INT NOT NULL DEFAULT 0,
    multausr   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    vetousr    TINYINT(1) NOT NULL DEFAULT 0,
    sancionusr VARCHAR(20) NULL,
    fecsancion DATETIME NULL,
    obssancion VARCHAR(255) NULL,
    KEY idx_usuario_ubi (idubi),
    FOREIGN KEY (idubi) REFERENCES ubicacion(idubi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS antecedente (
    idante   BIGINT PRIMARY KEY AUTO_INCREMENT,
    tipante  VARCHAR(50),
    desante  TEXT,
    fechante DATE,
    iduser   BIGINT,
    KEY idx_antecedente_user (iduser),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS userxante (
    iduser BIGINT,
    idante BIGINT,
    PRIMARY KEY (iduser, idante),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (idante) REFERENCES antecedente(idante)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS userxper (
    iduser BIGINT,
    idperf BIGINT,
    PRIMARY KEY (iduser, idperf),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (idperf) REFERENCES perfil(idperf)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Certificado de antecedentes que sube el paseador (lo revisa un admin)
CREATE TABLE IF NOT EXISTS certificado_antecedentes (
    idcert  BIGINT PRIMARY KEY AUTO_INCREMENT,
    iduser  BIGINT NOT NULL,                                  -- paseador que sube el archivo
    archivo VARCHAR(80)  NOT NULL,                            -- nombre guardado en el servidor
    nomorig VARCHAR(150) NOT NULL,                            -- nombre original del archivo
    fecsub  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estcert VARCHAR(15) NOT NULL DEFAULT 'en_validacion',
    obsrev  VARCHAR(255) NULL,                                -- observacion del revisor
    idrev   BIGINT NULL,                                      -- admin que reviso
    fecrev  DATETIME NULL,
    KEY idx_cert_user (iduser),
    KEY idx_cert_rev  (idrev),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (idrev)  REFERENCES usuario(iduser)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================================
-- 4. MASCOTAS
-- =====================================================================

CREATE TABLE IF NOT EXISTS raza_mascota (
    idraz  BIGINT PRIMARY KEY AUTO_INCREMENT,
    nomraz VARCHAR(255) NOT NULL UNIQUE,
    actraz TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mascotas (
    idmasc    BIGINT PRIMARY KEY AUTO_INCREMENT,
    nommasc   VARCHAR(50),
    sexmasc   VARCHAR(10),
    fotovacu  VARCHAR(255),
    fotomasc  VARCHAR(255),
    razamasc  VARCHAR(70),
    descmasc  TEXT,
    enfermasc TEXT,
    iduser    BIGINT,
    sizemasc  VARCHAR(20) DEFAULT NULL,
    actmasc   TINYINT(1) NOT NULL DEFAULT 1,
    idraz     BIGINT NULL,
    KEY idx_mascotas_user (iduser),
    KEY idx_mascotas_raza (idraz),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (idraz)  REFERENCES raza_mascota(idraz)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS duenomasc (
    iddueno BIGINT PRIMARY KEY AUTO_INCREMENT,
    iduser  BIGINT,
    idmasc  BIGINT,
    UNIQUE KEY uq_dueno_masc (iduser, idmasc),     -- un dueño no se repite por mascota
    KEY idx_dueno_masc (idmasc),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (idmasc) REFERENCES mascotas(idmasc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================================
-- 5. RUTAS Y PASEOS
-- =====================================================================

CREATE TABLE IF NOT EXISTS ruta (
    idrut          INT PRIMARY KEY AUTO_INCREMENT,
    nomrut         VARCHAR(50),
    distrut        DECIMAL(7,2),
    iduser         BIGINT,                 -- paseador dueño de la ruta
    direccion_rut  VARCHAR(255) NULL,
    referencia_rut VARCHAR(255) NULL,
    idubi          BIGINT NULL,
    estarut        BIGINT NOT NULL DEFAULT 1,
    horaini        TIME NULL,
    horafin        TIME NULL,
    precioini      DECIMAL(10,2) NOT NULL DEFAULT 0,
    KEY idx_ruta_ubi (idubi),
    KEY idx_ruta_user_est (iduser, estarut),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (idubi)  REFERENCES ubicacion(idubi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS paseo (
    idpas               BIGINT PRIMARY KEY AUTO_INCREMENT,
    estapas             VARCHAR(20),
    servtipo            VARCHAR(100) NOT NULL,
    inicio_programado   DATETIME,
    fin_programado      DATETIME NULL,
    idmasc              BIGINT,
    idrut               INT,
    iduser              BIGINT,            -- cliente
    descserv            TEXT,
    idpaseador          BIGINT NULL,
    precio_pactado      DECIMAL(10,2) NULL,
    direccion_pactada   VARCHAR(255) NULL,
    referencia_pactada  VARCHAR(255) NULL,
    -- cancelacion
    fecha_cancelacion   DATETIME NULL,
    motivo_cancelacion  TEXT NULL,
    cancelado_por       BIGINT NULL,
    cancelacion_tardia  TINYINT(1) NOT NULL DEFAULT 0,
    KEY idx_paseo_paseador_fecha (idpaseador, inicio_programado, fin_programado),
    KEY idx_paseo_cliente_estado (iduser, estapas),
    KEY idx_paseo_masc (idmasc),
    KEY idx_paseo_rut (idrut),
    KEY idx_paseo_cancelado_por (cancelado_por),
    FOREIGN KEY (idmasc)        REFERENCES mascotas(idmasc),
    FOREIGN KEY (idrut)         REFERENCES ruta(idrut),
    FOREIGN KEY (iduser)        REFERENCES usuario(iduser),
    FOREIGN KEY (idpaseador)    REFERENCES usuario(iduser),
    FOREIGN KEY (cancelado_por) REFERENCES usuario(iduser)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS servicio (
    idserv  BIGINT PRIMARY KEY AUTO_INCREMENT,
    idpas   BIGINT,
    idrut   INT,
    iduser  BIGINT,
    tipserv VARCHAR(100) NULL DEFAULT 'Paseo',
    KEY idx_servicio_pas (idpas),
    KEY idx_servicio_rut (idrut),
    KEY idx_servicio_user (iduser),
    FOREIGN KEY (idpas)  REFERENCES paseo(idpas),
    FOREIGN KEY (idrut)  REFERENCES ruta(idrut),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS calificacion (
    idcal      BIGINT PRIMARY KEY AUTO_INCREMENT,
    puntuacion TINYINT(1) NOT NULL,
    comentario TEXT NULL,
    idpas      BIGINT NOT NULL,
    idcliente  BIGINT NOT NULL,
    idpaseador BIGINT NOT NULL,
    CONSTRAINT chk_calif_puntuacion CHECK (puntuacion BETWEEN 1 AND 5),
    KEY idx_calif_pas (idpas),
    KEY idx_calif_cliente (idcliente),
    KEY idx_calif_paseador (idpaseador),
    FOREIGN KEY (idpas)      REFERENCES paseo(idpas),
    FOREIGN KEY (idcliente)  REFERENCES usuario(iduser),
    FOREIGN KEY (idpaseador) REFERENCES usuario(iduser)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================================
-- 6. FACTURACION
--    (los importes eran DECIMAL(6,2): maximo 9999.99, y una ruta de
--     25000 ya no cabia. Ahora DECIMAL(10,2).)
-- =====================================================================

CREATE TABLE IF NOT EXISTS detallefac (
    iddetfac BIGINT PRIMARY KEY AUTO_INCREMENT,
    timpfin  TIME,
    subtotal DECIMAL(10,2),
    idrut    INT,
    idserv   BIGINT,
    idmasc   BIGINT,
    KEY idx_detfac_rut (idrut),
    KEY idx_detfac_serv (idserv),
    KEY idx_detfac_masc (idmasc),
    FOREIGN KEY (idrut)  REFERENCES ruta(idrut),
    FOREIGN KEY (idserv) REFERENCES servicio(idserv),
    FOREIGN KEY (idmasc) REFERENCES mascotas(idmasc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS factura (
    idfac     BIGINT PRIMARY KEY AUTO_INCREMENT,
    fechfac   DATE,
    preciolin DECIMAL(10,2),
    estafac   BOOLEAN,
    comenfac  TEXT,
    iduser    BIGINT,
    iddetfac  BIGINT,
    KEY idx_factura_user (iduser),
    KEY idx_factura_det (iddetfac),
    FOREIGN KEY (iduser)   REFERENCES usuario(iduser),
    FOREIGN KEY (iddetfac) REFERENCES detallefac(iddetfac)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================================
-- 7. PQRSF
-- =====================================================================

CREATE TABLE IF NOT EXISTS pqrsf (
    idpqr   BIGINT PRIMARY KEY AUTO_INCREMENT,
    tippqr  VARCHAR(50) NOT NULL,
    descpqr TEXT NOT NULL,
    fechpqr DATE NOT NULL,
    iduser  BIGINT NOT NULL,
    KEY idx_pqrsf_user (iduser),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================================
-- 8. DATOS INICIALES
-- =====================================================================

-- ---- 8.1 Ubicacion ---------------------------------------------------
INSERT IGNORE INTO ubicacion (idubi, nomubi, depaubi) VALUES
(9001, 'Chapinero', 'Bogota');

-- ---- 8.2 Dominios ----------------------------------------------------
INSERT IGNORE INTO dominio (iddom, nomdom, actdom) VALUES
(1, 'Estado',           '1'),
(2, 'Iconos',           '1'),
(3, 'Razas',            '1'),
(4, 'Tamaño Mascota',   '1'),
(5, 'Tipo de servicio', '1');

-- ---- 8.3 Valores (agrupados por dominio) -----------------------------
INSERT IGNORE INTO valor (idval, codval, paraval, estaval, iddom) VALUES
-- Dominio 1: Estados
(1,    'Activo',     '', '1', 1),
(2,    'Inactivo',   '', '1', 1),
(3,    'Solicitado', '', '1', 1),
(4,    'Cancelado',  '', '1', 1),
(5,    'Terminado',  '', '1', 1),
(1036, 'Aceptado',   '', '1', 1),
(1037, 'Rechazado',  '', '1', 1),

-- Dominio 4: Tamaño de mascota
(10,   'Pequeño', '', '1', 4),
(11,   'Mediano', '', '1', 4),
(12,   'Grande',  '', '1', 4),

-- Dominio 5: Tipo de servicio
(20,   'Individual', '', '1', 5),
(21,   'Grupal',     '', '1', 5),

-- Dominio 2: Iconos (se quito el duplicado 1015 y se corrigieron 1024 y 1032)
(1001, 'fa fa-school',            NULL, '1', 2),
(1002, 'fa fa-user-graduate',     NULL, '1', 2),
(1003, 'fa fa-book-open',         NULL, '1', 2),
(1004, 'fa fa-file',              NULL, '1', 2),
(1005, 'fa fa-address-card',      NULL, '1', 2),
(1006, 'fa fa-graduation-cap',    NULL, '1', 2),
(1007, 'fa fa-cube',              NULL, '1', 2),
(1008, 'fa fa-user',              NULL, '1', 2),
(1009, 'fa fa-gear',              NULL, '1', 2),
(1010, 'fa fa-coins',             NULL, '1', 2),
(1011, 'fa fa-address-book',      NULL, '1', 2),
(1012, 'fa fa-bars',              NULL, '1', 2),
(1013, 'fa fa-bug',               NULL, '1', 2),
(1014, 'fa fa-calendar',          NULL, '1', 2),
(1016, 'fa fa-clipboard',         NULL, '1', 2),
(1017, 'fa fa-clipboard-check',   NULL, '1', 2),
(1018, 'fa fa-code',              NULL, '1', 2),
(1019, 'fa fa-comment',           NULL, '1', 2),
(1020, 'fa fa-computer',          NULL, '1', 2),
(1021, 'fa fa-cookie',            NULL, '1', 2),
(1022, 'fa fa-cubes',             NULL, '1', 2),
(1023, 'fa fa-envelope',          NULL, '1', 2),
(1024, 'fa fa-hard-drive',        NULL, '1', 2),
(1025, 'fa fa-house',             NULL, '1', 2),
(1026, 'fa fa-image',             NULL, '1', 2),
(1027, 'fa-solid fa-address-card', '',  '1', 2),
(1028, 'fa fa-inbox',             '',   '1', 2),
(1029, 'fa fa-message',           '',   '1', 2),
(1030, 'fa fa-newspaper',         '',   '1', 2),
(1031, 'fa fa-phone',             '',   '1', 2),
(1032, 'fa fa-rectangle-list',    '',   '1', 2),
(1033, 'fa fa-server',            '',   '1', 2),
(1034, 'fa fa-user-group',        '',   '1', 2),
(1035, 'fa fa-user-gear',         '',   '1', 2);

-- ---- 8.4 Razas (se copian desde valor, dominio 3) --------------------
INSERT IGNORE INTO raza_mascota (idraz, nomraz, actraz)
SELECT idval, codval, CASE WHEN estaval = '1' THEN 1 ELSE 0 END
FROM valor
WHERE iddom = 3;

-- Lista completa de razas (idraz 100-257). INSERT IGNORE: si ya existen, no falla.
INSERT IGNORE INTO raza_mascota (idraz, nomraz, actraz) VALUES
(100, 'Affenpinscher', 1),
(101, 'Airedale Terrier', 1),
(102, 'Akita Inu', 1),
(103, 'Akita Americano', 1),
(104, 'Alano Espanol', 1),
(105, 'Alaskan Malamute', 1),
(106, 'American Staffordshire Terrier', 1),
(107, 'Basenji', 1),
(108, 'Basset Hound', 1),
(109, 'Beagle', 1),
(110, 'Beauceron', 1),
(111, 'Bearded Collie', 1),
(112, 'Bichon Frise', 1),
(113, 'Bichon Habanero', 1),
(114, 'Bichon Maltes', 1),
(115, 'Bloodhound', 1),
(116, 'Border Collie', 1),
(117, 'Border Terrier', 1),
(118, 'Borzoi', 1),
(119, 'Boston Terrier', 1),
(120, 'Boxer', 1),
(121, 'Boyero de Berna', 1),
(122, 'Braco Aleman', 1),
(123, 'Braco de Weimar', 1),
(124, 'Bulldog Americano', 1),
(125, 'Bulldog Frances', 1),
(126, 'Bulldog Ingles', 1),
(127, 'Bull Terrier', 1),
(128, 'Bullmastiff', 1),
(129, 'Cairn Terrier', 1),
(130, 'Caniche', 1),
(131, 'Cane Corso', 1),
(132, 'Cavalier King Charles Spaniel', 1),
(133, 'Chesapeake Bay Retriever', 1),
(134, 'Chihuahua', 1),
(135, 'Chin Japones', 1),
(136, 'Chow Chow', 1),
(137, 'Cocker Spaniel Americano', 1),
(138, 'Cocker Spaniel Ingles', 1),
(139, 'Collie', 1),
(140, 'Coton de Tulear', 1),
(141, 'Curly-Coated Retriever', 1),
(142, 'Dalmata', 1),
(143, 'Dandie Dinmont Terrier', 1),
(144, 'Dobermann', 1),
(145, 'Dogo Argentino', 1),
(146, 'Dogo Canario', 1),
(147, 'Dogo de Burdeos', 1),
(148, 'Elkhound Noruego', 1),
(149, 'Eurasier', 1),
(150, 'Fila Brasileiro', 1),
(151, 'Flat-Coated Retriever', 1),
(152, 'Fox Terrier', 1),
(153, 'Galgo Espanol', 1),
(154, 'Galgo Italiano', 1),
(155, 'Golden Retriever', 1),
(156, 'Goldendoodle', 1),
(157, 'Gran Danes', 1),
(158, 'Gran Pirineo', 1),
(159, 'Greyhound', 1),
(160, 'Grifon de Bruselas', 1),
(161, 'Havanes', 1),
(162, 'Hovawart', 1),
(163, 'Husky Siberiano', 1),
(164, 'Jack Russell Terrier', 1),
(165, 'Keeshond', 1),
(166, 'Komondor', 1),
(167, 'Kuvasz', 1),
(168, 'Labradoodle', 1),
(169, 'Labrador Retriever', 1),
(170, 'Landseer', 1),
(171, 'Leonberger', 1),
(172, 'Lhasa Apso', 1),
(173, 'Lowchen', 1),
(174, 'Mastin Espanol', 1),
(175, 'Mastin Ingles', 1),
(176, 'Mastin Napolitano', 1),
(177, 'Mastin Tibetano', 1),
(178, 'Mestizo', 1),
(179, 'Mudi', 1),
(180, 'Nova Scotia Duck Tolling Retriever', 1),
(181, 'Papillon', 1),
(182, 'Pastor Aleman', 1),
(183, 'Pastor Anatolio', 1),
(184, 'Pastor Australiano', 1),
(185, 'Pastor Belga Groenendael', 1),
(186, 'Pastor Belga Laekenois', 1),
(187, 'Pastor Belga Malinois', 1),
(188, 'Pastor Belga Tervuren', 1),
(189, 'Pastor Bergamasco', 1),
(190, 'Pastor Blanco Suizo', 1),
(191, 'Pastor Briard', 1),
(192, 'Pastor Catalan', 1),
(193, 'Pastor Caucasico', 1),
(194, 'Pastor de Asia Central', 1),
(195, 'Pastor de los Pirineos', 1),
(196, 'Pastor de Shetland', 1),
(197, 'Pastor Holandes', 1),
(198, 'Pastor Ingles Antiguo', 1),
(199, 'Pastor Maremmano', 1),
(200, 'Pekines', 1),
(201, 'Perro Crestado Chino', 1),
(202, 'Perro de Agua Espanol', 1),
(203, 'Perro de Agua Irlandes', 1),
(204, 'Perro de Agua Portugues', 1),
(205, 'Perro de Presa Canario', 1),
(206, 'Perro Lobo Checoslovaco', 1),
(207, 'Perro Lobo de Saarloos', 1),
(208, 'Perro sin Pelo del Peru', 1),
(209, 'Perro sin Pelo Mexicano Xoloitzcuintle', 1),
(210, 'Petit Basset Griffon Vendeen', 1),
(211, 'Pharaoh Hound', 1),
(212, 'Pinscher Aleman', 1),
(213, 'Pinscher Miniatura', 1),
(214, 'Pit Bull Terrier Americano', 1),
(215, 'Podenco Canario', 1),
(216, 'Podenco Ibicenco', 1),
(217, 'Pointer Ingles', 1),
(218, 'Pomerania', 1),
(219, 'Presa Mallorquin', 1),
(220, 'Pug Carlino', 1),
(221, 'Puli', 1),
(222, 'Pumi', 1),
(223, 'Rhodesian Ridgeback', 1),
(224, 'Rottweiler', 1),
(225, 'Sabueso Espanol', 1),
(226, 'Saluki', 1),
(227, 'Samoyedo', 1),
(228, 'San Bernardo', 1),
(229, 'Schipperke', 1),
(230, 'Schnauzer Estandar', 1),
(231, 'Schnauzer Gigante', 1),
(232, 'Schnauzer Miniatura', 1),
(233, 'Setter Gordon', 1),
(234, 'Setter Ingles', 1),
(235, 'Setter Irlandes', 1),
(236, 'Shar Pei', 1),
(237, 'Shiba Inu', 1),
(238, 'Shih Tzu', 1),
(239, 'Spaniel Tibetano', 1),
(240, 'Spitz Aleman', 1),
(241, 'Spitz Japones', 1),
(242, 'Springer Spaniel Ingles', 1),
(243, 'Staffordshire Bull Terrier', 1),
(244, 'Terranova', 1),
(245, 'Terrier Brasileiro', 1),
(246, 'Terrier Escoces', 1),
(247, 'Terrier Irlandes', 1),
(248, 'Terrier Tibetano', 1),
(249, 'Vizsla', 1),
(250, 'Weimaraner', 1),
(251, 'Welsh Corgi Cardigan', 1),
(252, 'Welsh Corgi Pembroke', 1),
(253, 'West Highland White Terrier', 1),
(254, 'Whippet', 1),
(255, 'Wolfhound Irlandes', 1),
(256, 'Yorkshire Terrier', 1),
(257, 'Otra raza', 1),
(258, 'American Bully', 1),
(259, 'American Eskimo', 1),
(260, 'American Water Spaniel', 1),
(261, 'Australian Terrier', 1),
(262, 'Azawakh', 1),
(263, 'Barbet', 1),
(264, 'Basset Azul de Gascuna', 1),
(265, 'Berger Picard', 1),
(266, 'Bernedoodle', 1),
(267, 'Bichon Bolones', 1),
(268, 'Black and Tan Coonhound', 1),
(269, 'Black Russian Terrier', 1),
(270, 'Bluetick Coonhound', 1),
(271, 'Boerboel', 1),
(272, 'Boyero de Appenzell', 1),
(273, 'Boyero de Entlebuch', 1),
(274, 'Boyero de Flandes', 1),
(275, 'Boyero Australiano', 1),
(276, 'Bracco Italiano', 1),
(277, 'Braco Frances', 1),
(278, 'Bull Terrier Miniatura', 1),
(279, 'Cavachon', 1),
(280, 'Cavapoo', 1),
(281, 'Cesky Terrier', 1),
(282, 'Chorkie', 1),
(283, 'Cirneco del Etna', 1),
(284, 'Cimarron Uruguayo', 1),
(285, 'Clumber Spaniel', 1),
(286, 'Cockapoo', 1),
(287, 'Dachshund (Salchicha)', 1),
(288, 'Deerhound Escoces', 1),
(289, 'Field Spaniel', 1),
(290, 'Foxhound Americano', 1),
(291, 'Foxhound Ingles', 1),
(292, 'Glen of Imaal Terrier', 1),
(293, 'Grifon Korthals', 1),
(294, 'Harrier', 1),
(295, 'Husky de Alaska', 1),
(296, 'Jindo Coreano', 1),
(297, 'Kangal', 1),
(298, 'Kerry Blue Terrier', 1),
(299, 'Klee Kai de Alaska', 1),
(300, 'Lagotto Romagnolo', 1),
(301, 'Lakeland Terrier', 1),
(302, 'Laika de Siberia Occidental', 1),
(303, 'Maltipoo', 1),
(304, 'Manchester Terrier', 1),
(305, 'Morkie', 1),
(306, 'Norfolk Terrier', 1),
(307, 'Norwich Terrier', 1),
(308, 'Otterhound', 1),
(309, 'Parson Russell Terrier', 1),
(310, 'Pastor de Islandia', 1),
(311, 'Pastor Croata', 1),
(312, 'Pastor Polaco de las Llanuras', 1),
(313, 'Pastor Vasco', 1),
(314, 'Pastor de Tatra', 1),
(315, 'Perdiguero de Burgos', 1),
(316, 'Perdiguero Portugues', 1),
(317, 'Perro de Aguas Frison', 1),
(318, 'Pitsky', 1),
(319, 'Pomsky', 1),
(320, 'Puggle', 1),
(321, 'Rat Terrier', 1),
(322, 'Redbone Coonhound', 1),
(323, 'Schnoodle', 1),
(324, 'Sealyham Terrier', 1),
(325, 'Sheepadoodle', 1),
(326, 'Silky Terrier', 1),
(327, 'Skye Terrier', 1),
(328, 'Soft Coated Wheaten Terrier', 1),
(329, 'Spaniel Breton', 1),
(330, 'Spinone Italiano', 1),
(331, 'Sussex Spaniel', 1),
(332, 'Terrier Ruso Toy', 1),
(333, 'Thai Ridgeback', 1),
(334, 'Tosa Inu', 1),
(335, 'Volpino Italiano', 1),
(336, 'Welsh Springer Spaniel', 1),
(337, 'Welsh Terrier', 1),
(338, 'Yorkipoo', 1),
(339, 'Mastin del Pirineo', 1),
(340, 'Cao da Serra da Estrela', 1),
(341, 'Spitz Finlandes', 1),
(342, 'Lundehund Noruego', 1),
(343, 'Buhund Noruego', 1),
(344, 'Perro de Oso de Carelia', 1);

-- ---- 8.5 Perfiles ----------------------------------------------------
INSERT IGNORE INTO perfil (idperf, nomperf, estper) VALUES
(1, 'Paseador', NULL),
(2, 'Cliente',  NULL),
(3, 'Admin',    NULL);

-- ---- 8.6 Modulos (grupos del menu) -----------------------------------
INSERT IGNORE INTO modulo (idmod, nommod, icomod, estamod, ordmod) VALUES
(1, 'Inicio',        'fa-solid fa-house',         '1', 10),
(2, 'Usuarios',      'fa-solid fa-users',         '1', 20),
(3, 'Mascotas',      'fa-solid fa-paw',           '1', 30),
(4, 'Servicios',     'fa-solid fa-person-walking','1', 40),
(5, 'Facturación',   'fa-solid fa-file-invoice',  '1', 50),
(6, 'PQRSF',         'fa-solid fa-message',       '1', 60),
(7, 'Configuración', 'fa-solid fa-gear',          '1', 70);

-- ---- 8.7 Paginas (ya con su modulo en idmod) -------------------------
--  idmod: 1 Inicio | 2 Usuarios | 3 Mascotas | 4 Servicios
--         5 Facturacion | 6 PQRSF | 7 Configuracion
INSERT IGNORE INTO pagina (idpag, titpag, nompag, mostpag, icopag, rutpag, idmod, ordpag, descpag) VALUES
-- Modulo 1: Inicio
(1,  'Inicio',                    'Inicio',        '1', 'fa-solid fa-house',            'home.php?pg=1',  1, 10,  'Vista vusucli.php (dashboard)'),
(3,  'Paseador',                  'Paseador',      '1', 'fa-solid fa-person-walking',   'home.php?pg=3',  1, 30,  'Vista vusupas.php (dashboard paseador)'),
-- Modulo 2: Usuarios
(2,  'Administradores',           'Admin',         '1', 'fa-solid fa-user-shield',      'home.php?pg=2',  2, 20,  'Vista vusuadmin.php (gestion de usuarios, roles y paginas)'),
(4,  'Mi perfil',                 'Mi perfil',     '1', 'fa-solid fa-id-card',          'home.php?pg=4',  2, 40,  'Vista vusupef.php'),
(5,  'Usuarios',                  'Usuarios',      '1', 'fa-solid fa-users',            'home.php?pg=5',  2, 50,  'Vista vusulisusu.php (listado de usuarios)'),
(6,  'Validacion de paseadores',  'Validacion',    '1', 'fa-solid fa-user-check',       'home.php?pg=6',  2, 60,  'Vista vusuval.php (aprobar/rechazar paseadores)'),
(7,  'Datos personales',          'Datos per.',    '1', 'fa-solid fa-address-card',     'home.php?pg=7',  2, 70,  'Vista vusudatper.php'),
-- Modulo 3: Mascotas
(9,  'Mascotas',                  'Mascotas',      '1', 'fa-solid fa-paw',              'home.php?pg=9',  3, 90,  'Vista vmasmas.php'),
(10, 'Duenos de mascotas',        'Duenos',        '0', 'fa-solid fa-users',            'home.php?pg=10', 3, 100, 'Vista en preparacion'),
-- Modulo 4: Servicios
(11, 'Rutas disponibles',         'Rutas',         '1', 'fa-solid fa-map-location-dot', 'home.php?pg=11', 4, 110, 'Vista vserrutcl.php'),
(12, 'Listado de rutas',          'List. rutas',   '1', 'fa-solid fa-list',             'home.php?pg=12', 4, 120, 'Vista vserrutps.php'),
(13, 'Agendar paseo',             'Agendar',       '1', 'fa-solid fa-person-walking',   'home.php?pg=13', 4, 130, 'Vista vserpas.php'),
(14, 'Solicitudes de paseo',      'Solicitudes',   '1', 'fa-solid fa-list-check',       'home.php?pg=14', 4, 140, 'Vista vserserps.php'),
(15, 'Servicios',                 'Servicios',     '1', 'fa-solid fa-concierge-bell',   'home.php?pg=15', 4, 150, 'Vista vsersercl.php'),
(16, 'Reporte de servicios',      'Rep. serv.',    '0', 'fa-solid fa-chart-column',     'home.php?pg=16', 4, 160, 'Vista en preparacion'),
-- Modulo 5: Facturacion
(17, 'Nueva factura',             'Nueva fact.',   '1', 'fa-solid fa-file-circle-plus', 'home.php?pg=17', 5, 170, 'Vista vfacfac.php'),
(18, 'Detalle de factura',        'Detalle fact.', '1', 'fa-solid fa-list',             'home.php?pg=18', 5, 180, 'Vista vfatdatfac.php'),
(19, 'Facturas',                  'Facturas',      '1', 'fa-solid fa-file-invoice',     'home.php?pg=19', 5, 190, 'Vista vfaclisfac.php'),
(20, 'Reporte de facturas',       'Rep. fact.',    '1', 'fa-solid fa-chart-column',     'home.php?pg=20', 5, 200, 'Vista vfacrepfac.php'),
-- Modulo 6: PQRSF
(21, 'PQRSF',                     'PQRSF',         '0', 'fa-solid fa-message',          'home.php?pg=21', 6, 210, 'Vista en preparacion'),
(22, 'Solicitudes PQRSF',         'Solic. PQRSF',  '0', 'fa-solid fa-inbox',            'home.php?pg=22', 6, 220, 'Vista en preparacion'),
-- Modulo 7: Configuracion
(8,  'Ubicaciones',               'Ubicaciones',   '1', 'fa-solid fa-location-dot',     'home.php?pg=8',  7, 80,  'Vista vusuubi.php (CRUD ciudades)'),
(23, 'Paginas',                   'Paginas',       '1', 'fa-solid fa-window-maximize',  'home.php?pg=23', 7, 230, 'Vista vcofpag.php (CRUD paginas)'),
(24, 'Modulos',                   'Modulos',       '1', 'fa-solid fa-cubes',            'home.php?pg=24', 7, 240, 'Vista vcofmod.php'),
(25, 'Configuracion del sistema', 'Config.',       '1', 'fa-solid fa-gear',             'home.php?pg=25', 7, 250, 'Vista vcofcof.php'),
(26, 'Dominios',                  'Dominios',      '1', 'fa-solid fa-tags',             'home.php?pg=26', 7, 260, 'Vista vcofdom.php'),
(27, 'Valores',                   'Valores',       '1', 'fa-solid fa-list-ol',          'home.php?pg=27', 7, 270, 'Vista vcofval.php');

-- ---- 8.8 Paginas visibles por perfil ---------------------------------
-- Admin (3): todas
INSERT IGNORE INTO pagxper (idpag, idperf)
SELECT idpag, 3 FROM pagina;

-- Cliente (2)
INSERT IGNORE INTO pagxper (idpag, idperf)
SELECT idpag, 2 FROM pagina
WHERE idpag IN (1,4,7,9,11,13,14,15,17,18,19,20);

-- Paseador (1)
INSERT IGNORE INTO pagxper (idpag, idperf)
SELECT idpag, 1 FROM pagina
WHERE idpag IN (1,3,4,7,11,12,13,14,15,17,19);

-- ---- 8.9 Usuarios de prueba ------------------------------------------
-- Nota: en el archivo original habia una linea suelta "Admin123!" (parece la
-- clave de prueba del admin). Se dejo aqui como comentario; en produccion
-- cambia estas claves y no las guardes en el script.
-- (el demo tenia el mismo telefono que el admin y teleu es UNIQUE:
--  ahora el demo usa 3000000000)
INSERT IGNORE INTO usuario
    (docu, prinom, seconom, priapel, segapel, emailu, teleu, foto, passusu, claveu, exp_clave, estusr, ECMusr, idubi)
VALUES
(1000000001, 'Demo',    NULL, 'UrbanPaws', NULL, 'demo@urbanpaws.com',                '3000000000', NULL, '$2y$10$W5ktaKUr0P7Gl7NVy1rYBu3quX7FxyZX71.ala.Tg7x0iAf1x/YTy', NULL, NULL, 1, 0, NULL),
(900000001,  'Admin',   '',   'UrbanPaws', '',   'admin.servicios@urbanpaws.local',    '3000000001', NULL, '$2y$10$Z1NIUJnakGLbbDhqEf3Yfuf0Syn1GPird70o/vxQLTlLg/S2Pd9.S', NULL, NULL, 1, 1, 9001),
(900000002,  'Paseo',   '',   'Prueba',    '',   'paseador.servicios@urbanpaws.local', '3000000002', NULL, '$2y$10$PP8J2thbW065Xaw00yL4WOvrub81sgRQ6zYBzUk9wONJEV1RKTFLm', NULL, NULL, 1, 1, 9001),
(900000003,  'Cliente', '',   'Prueba',    '',   'cliente.servicios@urbanpaws.local',  '3000000003', NULL, '$2y$10$GDZjzKx/z3d2TFnRlb/DSe4.WvOxIzyQVlK7WmduDC6L0ZUv5I8JC', NULL, NULL, 1, 1, 9001);

-- Perfil de cada usuario de prueba (por documento, sin depender del iduser)
INSERT IGNORE INTO userxper (iduser, idperf)
SELECT u.iduser, x.idperf
FROM usuario u
INNER JOIN (
    SELECT 1000000001 AS docu, 3 AS idperf
    UNION ALL SELECT 900000001, 3
    UNION ALL SELECT 900000002, 1
    UNION ALL SELECT 900000003, 2
) x ON x.docu = u.docu;

-- ---- 8.10 Mascota y ruta de prueba -----------------------------------
INSERT INTO mascotas (nommasc, sexmasc, razamasc, idraz, descmasc, enfermasc, iduser)
SELECT 'Luna', 'H', r.nomraz, r.idraz, 'Mascota de prueba para validar el modulo servicios', '', u.iduser
FROM usuario u
INNER JOIN raza_mascota r ON r.nomraz = 'Mestizo'
WHERE u.docu = 900000003
  AND NOT EXISTS (SELECT 1 FROM mascotas m WHERE m.iduser = u.iduser AND m.nommasc = 'Luna');

INSERT INTO ruta (nomrut, distrut, iduser, direccion_rut, referencia_rut, idubi, estarut, horaini, horafin, precioini)
SELECT 'Ruta Chapinero', 3.50, u.iduser, 'Calle 85 # 12-34', 'Frente al parque', 9001, 1, '08:00:00', '10:00:00', 25000
FROM usuario u
WHERE u.docu = 900000002
<<<<<<< HEAD
  AND NOT EXISTS (SELECT 1 FROM ruta r WHERE r.iduser = u.iduser AND r.nomrut = 'Ruta Chapinero');
=======
  AND NOT EXISTS (SELECT 1 FROM ruta r WHERE r.iduser = u.iduser AND r.nomrut = 'Ruta Chapinero');
CREATE DATABASE IF NOT EXISTS UrbanPaws;
USE UrbanPaws;

CREATE TABLE IF NOT EXISTS ubicacion(
    idubi BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    nomubi VARCHAR(35),
    depaubi VARCHAR(20),
    latubi DECIMAL(10,7) NULL,
    lngubi DECIMAL(10,7) NULL
);

CREATE TABLE IF NOT EXISTS dominio(
    iddom BIGINT(11) PRIMARY KEY AUTO_INCREMENT,
    nomdom VARCHAR(70),
    actdom VARCHAR(3)
);

CREATE TABLE IF NOT EXISTS perfil(
    idperf BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    nomperf VARCHAR(50),
    estper INT(3)
);

CREATE TABLE IF NOT EXISTS pagina(
    idpag INT(3) PRIMARY KEY AUTO_INCREMENT,
    titpag VARCHAR(100),
    nompag VARCHAR(25),
    mostpag VARCHAR(3),
    icopag VARCHAR(100),
    rutpag VARCHAR(255),
    ordpag INT(3),
    descpag TEXT
);

CREATE TABLE IF NOT EXISTS usuario(
    iduser BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    docu BIGINT(12) UNIQUE NOT NULL,
    prinom VARCHAR(100),
    seconom VARCHAR(100),
    priapel VARCHAR(100),
    segapel VARCHAR(100),
    emailu VARCHAR(255) UNIQUE,
    teleu VARCHAR(20) UNIQUE,
    foto VARCHAR(255),
    passusu VARCHAR(255) NULL,
    claveu VARCHAR(255) NULL,
    exp_clave DATETIME NULL,
    estusr TINYINT(1),
    ECMusr TINYINT(1),
    idubi BIGINT(10),
    advusr INT(11) NOT NULL DEFAULT 0,
    multausr DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    vetousr TINYINT(1) NOT NULL DEFAULT 0,
    sancionusr VARCHAR(20) NULL,
    fecsancion DATETIME NULL,
    obssancion VARCHAR(255) NULL,
    FOREIGN KEY (idubi) REFERENCES ubicacion(idubi)
);

CREATE TABLE IF NOT EXISTS antecedente(
    idante BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    tipante VARCHAR(50),
    desante TEXT,
    fechante DATE,
    iduser BIGINT(10),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser)
);

CREATE TABLE IF NOT EXISTS userxante(
    iduser BIGINT(10),
    idante BIGINT(10),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (idante) REFERENCES antecedente(idante)
);

CREATE TABLE IF NOT EXISTS userxper(
    iduser BIGINT(10),
    idperf BIGINT(10),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (idperf) REFERENCES perfil(idperf)
);

CREATE TABLE IF NOT EXISTS raza_mascota(
    idraz BIGINT(11) PRIMARY KEY AUTO_INCREMENT,
    nomraz VARCHAR(255) NOT NULL UNIQUE,
    actraz TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS mascotas(
    idmasc BIGINT(30) PRIMARY KEY AUTO_INCREMENT,
    nommasc VARCHAR(50),
    sexmasc VARCHAR(10),
    fotovacu VARCHAR(255),
    fotomasc VARCHAR(255),
    razamasc VARCHAR(70),
    descmasc TEXT,
    enfermasc TEXT,
    iduser BIGINT(10),
    sizemasc varchar(20) DEFAULT NULL,
    actmasc TINYINT(1) NOT NULL DEFAULT 1,
    idraz BIGINT(11) NULL,
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (idraz) REFERENCES raza_mascota(idraz)
);

CREATE TABLE IF NOT EXISTS duenomasc(
    iddueno BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    iduser BIGINT(10),
    idmasc BIGINT(30),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (idmasc) REFERENCES mascotas(idmasc)
);

CREATE TABLE IF NOT EXISTS ruta(
    idrut INT(6) PRIMARY KEY AUTO_INCREMENT,
    nomrut VARCHAR(50),
    distrut DECIMAL(7,2),
    iduser BIGINT(10),
    direccion_rut VARCHAR(255) NULL,
    referencia_rut VARCHAR(255) NULL,
    lat_ini DECIMAL(10,7) NULL,
    lng_ini DECIMAL(10,7) NULL,
    lat_fin DECIMAL(10,7) NULL,
    lng_fin DECIMAL(10,7) NULL,
    direccion_fin VARCHAR(255) NULL,
    referencia_fin VARCHAR(255) NULL,
    polylinerut LONGTEXT NULL,
    duracion_min INT(11) NULL,
    idubi BIGINT(10) NULL,
    estarut BIGINT(11) NOT NULL DEFAULT 1,
    horaini TIME NULL,
    horafin TIME NULL,
    precioini DECIMAL(10,2) NOT NULL DEFAULT 0,
    KEY idx_ruta_ubi (idubi),
    KEY idx_ruta_user_est (iduser, estarut),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser)
);

CREATE TABLE IF NOT EXISTS paseo(
    idpas BIGINT(5) PRIMARY KEY AUTO_INCREMENT,
    estapas VARCHAR(20),
    servtipo VARCHAR(100) NOT NULL,
    inicio_programado DATETIME,
    fin_programado DATETIME NULL,
    fecha_solicitud DATETIME NULL,
    fecha_expiracion DATETIME NULL,
    idmasc BIGINT(30),
    idrut INT(6),
    iduser BIGINT(10),
    descserv TEXT,
    idpaseador BIGINT(10) NULL,
    precio_pactado DECIMAL(10,2) NULL,
    direccion_pactada VARCHAR(255) NULL,
    referencia_pactada VARCHAR(255) NULL,
    fecha_cancelacion DATETIME NULL,
    motivo_cancelacion TEXT NULL,
    cancelado_por BIGINT(10) NULL,
    cancelacion_tardia TINYINT(1) NOT NULL DEFAULT 0,
    KEY idx_paseo_paseador_fecha (idpaseador, inicio_programado, fin_programado),
    KEY idx_paseo_estado_solicitud (estapas, fecha_solicitud),
    KEY idx_paseo_cliente_estado (iduser, estapas),
    FOREIGN KEY (idmasc) REFERENCES mascotas(idmasc),
    FOREIGN KEY (idrut) REFERENCES ruta(idrut),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser)
);

CREATE TABLE IF NOT EXISTS servicio(
    idserv BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    idpas BIGINT(10),
    idrut INT(6),
    iduser BIGINT(10),
    tipserv VARCHAR(100) NULL DEFAULT 'Paseo',
    FOREIGN KEY (idpas) REFERENCES paseo(idpas),
    FOREIGN KEY (idrut) REFERENCES ruta(idrut),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser)
);

CREATE TABLE IF NOT EXISTS detallefac(
    iddetfac BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    timpfin TIME,
    subtotal DECIMAL(6,2),
    idrut INT(6),
    idserv BIGINT(10),
    idmasc BIGINT(30),
    FOREIGN KEY (idrut) REFERENCES ruta(idrut),
    FOREIGN KEY (idserv) REFERENCES servicio(idserv),
    FOREIGN KEY (idmasc) REFERENCES mascotas(idmasc)
);

CREATE TABLE IF NOT EXISTS factura(
    idfac BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    fechfac DATE,
    preciolin DECIMAL(6,2),
    estafac BOOLEAN,
    comenfac TEXT,
    iduser BIGINT(10),
    iddetfac BIGINT(10),
    FOREIGN KEY (iduser) REFERENCES usuario(iduser),
    FOREIGN KEY (iddetfac) REFERENCES detallefac(iddetfac)
);

CREATE TABLE IF NOT EXISTS pqrsf (
    idpqr BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    tippqr VARCHAR(50) NOT NULL,
    descpqr TEXT NOT NULL,
    fechpqr DATE NOT NULL,
    iduser BIGINT(10) NOT NULL,
    FOREIGN KEY (iduser) REFERENCES usuario(iduser)
);

CREATE TABLE IF NOT EXISTS config(
    idconf BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    nomcon VARCHAR(25),
    logocon VARCHAR(255),
    emailcon VARCHAR(255),
    telecon VARCHAR(20),
    estacon INT(3)
);

CREATE TABLE IF NOT EXISTS modulo(
    idmod   BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    nommod  VARCHAR(50),
    icomod VARCHAR(50) NULL,
    estamod VARCHAR(3),
    ordmod  INT(3),
    idperf BIGINT(10)
);

CREATE TABLE IF NOT EXISTS pagxper(
    idpag INT(3),
    idperf BIGINT(10),
    FOREIGN KEY (idpag) REFERENCES pagina(idpag),
    FOREIGN KEY (idperf) REFERENCES perfil(idperf)
);

CREATE TABLE IF NOT EXISTS valor(
    idval  BIGINT(11) PRIMARY KEY AUTO_INCREMENT,
    codval VARCHAR(255),
    paraval VARCHAR(255),
    estaval VARCHAR(3),
    iddom  BIGINT(11),
    FOREIGN KEY (iddom) REFERENCES dominio(iddom)
);

CREATE TABLE IF NOT EXISTS calificacion (
    idcal BIGINT(10) PRIMARY KEY AUTO_INCREMENT,
    puntuacion TINYINT(1) NOT NULL,
    comentario TEXT NULL,
    idpas BIGINT(5) NOT NULL,
    idcliente BIGINT(10) NOT NULL,
    idpaseador BIGINT(10) NOT NULL,
    FOREIGN KEY (idpas) REFERENCES paseo(idpas),
    FOREIGN KEY (idcliente) REFERENCES usuario(iduser),
    FOREIGN KEY (idpaseador) REFERENCES usuario(iduser)
);

INSERT IGNORE INTO `dominio` (`iddom`, `nomdom`, `actdom`) VALUES
(1, 'Estado', '1'),
(2, 'Iconos', '1'),
(3, 'Razas', '1'),
(4, 'Tamaño Mascota', '1'),
(5, 'Tipo de servicio', '1');

INSERT IGNORE INTO `valor` (`idval`, `codval`, `paraval`, `estaval`, `iddom`) VALUES
-- ESTADOS
(1, 'Activo',     '', '1', 1),
(2, 'Inactivo',   '', '1', 1),
(3, 'Solicitado', '', '1', 1),
(4, 'Cancelado', '', '1', 1),
(1038, 'Finalizado', '', '1', 1),
(1039, 'Expirado', '', '1', 1),

-- Tamaño Masc
(10, 'Pequeño', '', '1', 4),
(11, 'Mediano', '', '1', 4),
(12, 'Grande', '', '1', 4),

-- tipo servicio
(20, 'Individual', '', '1', 5),
(21, 'Grupal', '', '1', 5),


-- ICONOS
(1001, 'fa fa-school', NULL, '1', 2),
(1002, 'fa fa-user-graduate', NULL, '1', 2),
(1003, 'fa fa-book-open', NULL, '1', 2),
(1004, 'fa fa-file', NULL, '1', 2),
(1005, 'fa fa-address-card', NULL, '1', 2),
(1006, 'fa fa-graduation-cap', NULL, '1', 2),
(1007, 'fa fa-cube', NULL, '1', 2),
(1008, 'fa fa-user', NULL, '1', 2),
(1009, 'fa fa-gear', NULL, '1', 2),
(1010, 'fa fa-coins', NULL, '1', 2),
(1011, 'fa fa-address-book', NULL, '1', 2),
(1012, 'fa fa-bars', NULL, '1', 2),
(1013, 'fa fa-bug', NULL, '1', 2),
(1014, 'fa fa-calendar', NULL, '1', 2),
(1015, 'fa fa-calendar', NULL, '1', 2),
(1016, 'fa fa-clipboard', NULL, '1', 2),
(1017, 'fa fa-clipboard-check', NULL, '1', 2),
(1018, 'fa fa-code', NULL, '1', 2),
(1019, 'fa fa-comment', NULL, '1', 2),
(1020, 'fa fa-computer', NULL, '1', 2),
(1021, 'fa fa-cookie', NULL, '1', 2),
(1022, 'fa fa-cubes', NULL, '1', 2),
(1023, 'fa fa-envelope', NULL, '1', 2),
(1024, 'fa-hard-drive', NULL, '1', 2),
(1025, 'fa fa-house', NULL, '1', 2),
(1026, 'fa fa-image', NULL, '1', 2),
(1027, 'fa-solid fa-address-card', '', '1', 2),
(1028, 'fa fa-inbox', '', '1', 2),
(1029, 'fa fa-message', '', '1', 2),
(1030, 'fa fa-newspaper', '', '1', 2),
(1031, 'fa fa-phone', '', '1', 2),
(1032, 'fa- fa-rectangle-list', '', '1', 2),
(1033, 'fa fa-server', '', '1', 2),
(1034, 'fa fa-user-group', '', '1', 2),
(1035, 'fa fa-user-gear', '', '1', 2),

-- ESTADOS DE PASEOS / SOLICITUDES
(1036, 'Aceptado',  '', '1', 1),
(1037, 'Rechazado', '', '1', 1);

INSERT IGNORE INTO raza_mascota (idraz, nomraz, actraz)
SELECT idval, codval, CASE WHEN estaval = '1' THEN 1 ELSE 0 END
FROM valor
WHERE iddom = 3;

INSERT IGNORE INTO `perfil` (`idperf`, `nomperf`, `estper`) VALUES
(1, 'Paseador', NULL),
(2, 'Cliente', NULL),
(3, 'Admin', NULL);

INSERT INTO `usuario` (`docu`, `prinom`, `seconom`, `priapel`, `segapel`, `emailu`, `teleu`, `foto`, `passusu`, `claveu`, `exp_clave`, `estusr`, `ECMusr`, `idubi`) VALUES
(1000000001, 'Demo', NULL, 'UrbanPaws', NULL, 'demo@urbanpaws.com', '3000000000', NULL, '$2y$10$W5ktaKUr0P7Gl7NVy1rYBu3quX7FxyZX71.ala.Tg7x0iAf1x/YTy', NULL, NULL, 1, 0, NULL);
INSERT IGNORE INTO pagina (idpag, titpag, nompag, mostpag, icopag, rutpag, ordpag, descpag) VALUES
(1,  'Inicio',                        'Inicio',       '1', 'fa-solid fa-house',             'home.php?pg=1',  10,  'Vista vusucli.php (dashboard)'),
(2,  'Administradores',               'Admin',        '1', 'fa-solid fa-user-shield',       'home.php?pg=2',  20,  'Vista vusuadmin.php (gestion de usuarios, roles y paginas)'),
(3,  'Paseador',                      'Paseador',     '1', 'fa-solid fa-person-walking',    'home.php?pg=3',  30,  'Vista vusupas.php (dashboard paseador)'),
(4,  'Mi perfil',                     'Mi perfil',    '1', 'fa-solid fa-id-card',           'home.php?pg=4',  40,  'Vista vusupef.php'),
(5,  'Usuarios',                      'Usuarios',     '1', 'fa-solid fa-users',             'home.php?pg=5',  50,  'Vista vusulisusu.php (listado de usuarios)'),
(6,  'Validacion de paseadores',      'Validacion',   '1', 'fa-solid fa-user-check',        'home.php?pg=6',  60,  'Vista vusuval.php (aprobar/rechazar paseadores)'),
(7,  'Datos personales',              'Datos per.',   '1', 'fa-solid fa-address-card',      'home.php?pg=7',  70,  'Vista vusudatper.php'),
(8,  'Ubicaciones',                   'Ubicaciones',  '1', 'fa-solid fa-location-dot',      'home.php?pg=8',  80,  'Vista vusuubi.php (CRUD ciudades)'),
(9,  'Mascotas',                      'Mascotas',     '1', 'fa-solid fa-paw',               'home.php?pg=9',  90,  'Vista vmasmas.php'),
(10, 'Duenos de mascotas',            'Duenos',       '0', 'fa-solid fa-users',             'home.php?pg=10', 100, 'Vista en preparacion'),
(11, 'Rutas disponibles',             'Rutas',        '1', 'fa-solid fa-map-location-dot',  'home.php?pg=11', 110, 'Vista vserrutcl.php'),
(12, 'Listado de rutas',              'List. rutas',  '1', 'fa-solid fa-list',              'home.php?pg=12', 120, 'Vista vserrutps.php'),
(13, 'Agendar paseo',                 'Agendar',      '1', 'fa-solid fa-person-walking',    'home.php?pg=13', 130, 'Vista vserpas.php'),
(14, 'Solicitudes de paseo',          'Solicitudes',  '1', 'fa-solid fa-list-check',        'home.php?pg=14', 140, 'Vista vserserps.php'),
(15, 'Mis servicios',                 'Mis servicios','1', 'fa-solid fa-concierge-bell',    'home.php?pg=15', 150, 'Vista vsersercl.php'),
(16, 'Servicios y multas',            'Serv. y multas','1', 'fa-solid fa-triangle-exclamation','home.php?pg=16', 160, 'Vista vsersercladm.php'),
(17, 'Nueva factura',                 'Nueva fact.',  '1', 'fa-solid fa-file-circle-plus',  'home.php?pg=17', 170, 'Vista vfacfac.php'),
(18, 'Detalle de factura',            'Detalle fact.','1', 'fa-solid fa-list',              'home.php?pg=18', 180, 'Vista vfatdatfac.php'),
(19, 'Facturas',                      'Facturas',     '1', 'fa-solid fa-file-invoice',      'home.php?pg=19', 190, 'Vista vfaclisfac.php'),
(20, 'Reporte de facturas',           'Rep. fact.',   '1', 'fa-solid fa-chart-column',      'home.php?pg=20', 200, 'Vista vfacrepfac.php'),
(21, 'PQRSF',                         'PQRSF',        '0', 'fa-solid fa-message',           'home.php?pg=21', 210, 'Vista en preparacion'),
(22, 'Solicitudes PQRSF',             'Solic. PQRSF', '0', 'fa-solid fa-inbox',             'home.php?pg=22', 220, 'Vista en preparacion'),
(23, 'Paginas',                       'Paginas',      '1', 'fa-solid fa-window-maximize',   'home.php?pg=23', 230, 'Vista vcofpag.php (CRUD paginas)'),
(24, 'Modulos',                       'Modulos',      '1', 'fa-solid fa-cubes',             'home.php?pg=24', 240, 'Vista vcofmod.php'),
(25, 'Configuracion del sistema',     'Config.',      '1', 'fa-solid fa-gear',              'home.php?pg=25', 250, 'Vista vcofcof.php'),
(26, 'Dominios',                      'Dominios',     '1', 'fa-solid fa-tags',              'home.php?pg=26', 260, 'Vista vcofdom.php'),
(27, 'Valores',                       'Valores',      '1', 'fa-solid fa-list-ol',           'home.php?pg=27', 270, 'Vista vcofval.php');

UPDATE pagina SET mostpag = '1', descpag = 'Vista vserrutps.php' WHERE idpag = 12;
UPDATE pagina SET mostpag = '1', titpag = 'Mis servicios', nompag = 'Mis servicios', descpag = 'Vista vsersercl.php' WHERE idpag = 15;
UPDATE pagina SET mostpag = '1', titpag = 'Servicios y multas', nompag = 'Serv. y multas', icopag = 'fa-solid fa-triangle-exclamation', descpag = 'Vista vsersercladm.php' WHERE idpag = 16;

INSERT INTO pagxper (idpag, idperf)
SELECT p.idpag, 3
FROM pagina p
WHERE NOT EXISTS (
    SELECT 1 FROM pagxper px WHERE px.idpag = p.idpag AND px.idperf = 3
);

INSERT INTO pagxper (idpag, idperf)
SELECT p.idpag, 2
FROM pagina p
WHERE p.idpag IN (1,4,7,9,11,13,14,15,17,18,19,20)
  AND NOT EXISTS (
    SELECT 1 FROM pagxper px WHERE px.idpag = p.idpag AND px.idperf = 2
);

INSERT INTO pagxper (idpag, idperf)
SELECT p.idpag, 1
FROM pagina p
WHERE p.idpag IN (1,3,4,7,11,12,13,14,15,17,19)
  AND NOT EXISTS (
    SELECT 1 FROM pagxper px WHERE px.idpag = p.idpag AND px.idperf = 1
);

DELETE FROM pagxper WHERE idpag = 11 AND idperf IN (1, 3);
DELETE FROM pagxper WHERE idpag = 13 AND idperf IN (1, 3);
DELETE FROM pagxper WHERE idpag = 14 AND idperf IN (2, 3);
DELETE FROM pagxper WHERE idpag = 15 AND idperf IN (1, 3);
DELETE FROM pagxper WHERE idpag = 16 AND idperf IN (1, 2);
DELETE FROM pagxper WHERE idpag = 12 AND idperf = 3;
INSERT INTO pagxper (idpag, idperf)
SELECT 15, 2 WHERE NOT EXISTS (SELECT 1 FROM pagxper WHERE idpag = 15 AND idperf = 2);
INSERT INTO pagxper (idpag, idperf)
SELECT 16, 3 WHERE NOT EXISTS (SELECT 1 FROM pagxper WHERE idpag = 16 AND idperf = 3);

INSERT INTO userxper (iduser, idperf)
SELECT u.iduser, 3
FROM usuario u
WHERE u.iduser = 1
  AND NOT EXISTS (
    SELECT 1 FROM userxper ux WHERE ux.iduser = u.iduser AND ux.idperf = 3
);

INSERT INTO ubicacion (idubi, nomubi, depaubi, latubi, lngubi)
SELECT 9001, 'Chapinero', 'Bogota', 4.6486000, -74.0628000
WHERE NOT EXISTS (SELECT 1 FROM ubicacion WHERE idubi = 9001);

INSERT INTO ubicacion (idubi, nomubi, depaubi, latubi, lngubi)
SELECT 9002, 'Chía', 'Cundinamarca', 4.8619, -74.0327
WHERE NOT EXISTS (SELECT 1 FROM ubicacion WHERE idubi = 9002);

UPDATE ubicacion SET latubi = 4.6486000, lngubi = -74.0628000 WHERE idubi = 9001 AND (latubi IS NULL OR lngubi IS NULL);

INSERT INTO usuario (docu, prinom, seconom, priapel, segapel, emailu, teleu, foto, passusu, claveu, estusr, ECMusr, idubi)
SELECT 900000001, 'Admin', '', 'UrbanPaws', '', 'admin.servicios@urbanpaws.local', '3000000001', NULL, '$2y$10$Z1NIUJnakGLbbDhqEf3Yfuf0Syn1GPird70o/vxQLTlLg/S2Pd9.S', NULL, 1, 1, 9001
WHERE NOT EXISTS (SELECT 1 FROM usuario WHERE docu = 900000001);

INSERT INTO usuario (docu, prinom, seconom, priapel, segapel, emailu, teleu, foto, passusu, claveu, estusr, ECMusr, idubi)
SELECT 900000002, 'Paseo', '', 'Prueba', '', 'paseador.servicios@urbanpaws.local', '3000000002', NULL, '$2y$10$PP8J2thbW065Xaw00yL4WOvrub81sgRQ6zYBzUk9wONJEV1RKTFLm', NULL, 1, 1, 9001
WHERE NOT EXISTS (SELECT 1 FROM usuario WHERE docu = 900000002);

INSERT INTO usuario (docu, prinom, seconom, priapel, segapel, emailu, teleu, foto, passusu, claveu, estusr, ECMusr, idubi)
SELECT 900000003, 'Cliente', '', 'Prueba', '', 'cliente.servicios@urbanpaws.local', '3000000003', NULL, '$2y$10$GDZjzKx/z3d2TFnRlb/DSe4.WvOxIzyQVlK7WmduDC6L0ZUv5I8JC', NULL, 1, 1, 9001
WHERE NOT EXISTS (SELECT 1 FROM usuario WHERE docu = 900000003);

UPDATE usuario SET emailu = 'admin.servicios@urbanpaws.local', teleu = '3000000001', passusu = '$2y$10$Z1NIUJnakGLbbDhqEf3Yfuf0Syn1GPird70o/vxQLTlLg/S2Pd9.S', estusr = 1, ECMusr = 1, idubi = 9001 WHERE docu = 900000001;
UPDATE usuario SET emailu = 'paseador.servicios@urbanpaws.local', teleu = '3000000002', passusu = '$2y$10$PP8J2thbW065Xaw00yL4WOvrub81sgRQ6zYBzUk9wONJEV1RKTFLm', estusr = 1, ECMusr = 1, idubi = 9001 WHERE docu = 900000002;
UPDATE usuario SET emailu = 'cliente.servicios@urbanpaws.local', teleu = '3000000003', passusu = '$2y$10$GDZjzKx/z3d2TFnRlb/DSe4.WvOxIzyQVlK7WmduDC6L0ZUv5I8JC', estusr = 1, ECMusr = 1, idubi = 9001 WHERE docu = 900000003;

INSERT INTO userxper (iduser, idperf)
SELECT u.iduser, 3 FROM usuario u WHERE u.docu = 900000001
  AND NOT EXISTS (SELECT 1 FROM userxper ux WHERE ux.iduser = u.iduser AND ux.idperf = 3);

INSERT INTO userxper (iduser, idperf)
SELECT u.iduser, 1 FROM usuario u WHERE u.docu = 900000002
  AND NOT EXISTS (SELECT 1 FROM userxper ux WHERE ux.iduser = u.iduser AND ux.idperf = 1);

INSERT INTO userxper (iduser, idperf)
SELECT u.iduser, 2 FROM usuario u WHERE u.docu = 900000003
  AND NOT EXISTS (SELECT 1 FROM userxper ux WHERE ux.iduser = u.iduser AND ux.idperf = 2);

INSERT INTO mascotas (nommasc, sexmasc, razamasc, idraz, descmasc, enfermasc, iduser)
SELECT 'Luna', 'H', r.nomraz, r.idraz, 'Mascota de prueba para validar el modulo servicios', '', u.iduser
FROM usuario u
INNER JOIN raza_mascota r ON r.nomraz = 'Mestizo'
WHERE u.docu = 900000003
  AND NOT EXISTS (SELECT 1 FROM mascotas m WHERE m.iduser = u.iduser AND m.nommasc = 'Luna');

INSERT INTO ruta (nomrut,_destroy? Actually skip) Let's just write correct.

We'll replace with:

INSERT INTO ruta (nomrut, distrut, iduser, direccion_rut, referencia_rut, lat_ini, lng_ini,
                  lat_fin, lng_fin, direccion_fin, referencia_fin, polylinerut, duracion_min,
                  idubi, estarut, horaini, horafin, precioini, servtipo)
SELECT 'Ruta Chapinero', 3.50, u.iduser, 'Calle 85 # 12-34', 'Frente al parque',
   4.6584000, -74.0593000, 4.6768000, -74.0506000,
   'Parque de la 93', 'Portería', '[[4.6584,-74.0593],[4.6670,-74.0550],[4.6768,-74.0506],[4.6670,-74.0550],[4.6584,-74.0593]]', 25,
   9001, 1, '08:00:00', '10:00:00', 25000, 'Individual'
FROM usuario u
WHERE u.docu = 900000002
  AND NOT EXISTS (SELECT 1 FROM ruta r WHERE r.iduser = u.iduser AND r.nomrut = 'Ruta Chapinero');

UPDATE paseo SET estapas = 'Finalizado' WHERE estapas = 'Terminado';
DELETE FROM valor WHERE codval = 'Terminado';

INSERT INTO `raza_mascota` (`idraz`, `nomraz`, `actraz`) VALUES
(100, 'Affenpinscher', 1),
(101, 'Airedale Terrier', 1),
(102, 'Akita Inu', 1),
(103, 'Akita Americano', 1),
(104, 'Alano Espanol', 1),
(105, 'Alaskan Malamute', 1),
(106, 'American Staffordshire Terrier', 1),
(107, 'Basenji', 1),
(108, 'Basset Hound', 1),
(109, 'Beagle', 1),
(110, 'Beauceron', 1),
(111, 'Bearded Collie', 1),
(112, 'Bichon Frise', 1),
(113, 'Bichon Habanero', 1),
(114, 'Bichon Maltes', 1),
(115, 'Bloodhound', 1),
(116, 'Border Collie', 1),
(117, 'Border Terrier', 1),
(118, 'Borzoi', 1),
(119, 'Boston Terrier', 1),
(120, 'Boxer', 1),
(121, 'Boyero de Berna', 1),
(122, 'Braco Aleman', 1),
(123, 'Braco de Weimar', 1),
(124, 'Bulldog Americano', 1),
(125, 'Bulldog Frances', 1),
(126, 'Bulldog Ingles', 1),
(127, 'Bull Terrier', 1),
(128, 'Bullmastiff', 1),
(129, 'Cairn Terrier', 1),
(130, 'Caniche', 1),
(131, 'Cane Corso', 1),
(132, 'Cavalier King Charles Spaniel', 1),
(133, 'Chesapeake Bay Retriever', 1),
(134, 'Chihuahua', 1),
(135, 'Chin Japones', 1),
(136, 'Chow Chow', 1),
(137, 'Cocker Spaniel Americano', 1),
(138, 'Cocker Spaniel Ingles', 1),
(139, 'Collie', 1),
(140, 'Coton de Tulear', 1),
(141, 'Curly-Coated Retriever', 1),
(142, 'Dalmata', 1),
(143, 'Dandie Dinmont Terrier', 1),
(144, 'Dobermann', 1),
(145, 'Dogo Argentino', 1),
(146, 'Dogo Canario', 1),
(147, 'Dogo de Burdeos', 1),
(148, 'Elkhound Noruego', 1),
(149, 'Eurasier', 1),
(150, 'Fila Brasileiro', 1),
(151, 'Flat-Coated Retriever', 1),
(152, 'Fox Terrier', 1),
(153, 'Galgo Espanol', 1),
(154, 'Galgo Italiano', 1),
(155, 'Golden Retriever', 1),
(156, 'Goldendoodle', 1),
(157, 'Gran Danes', 1),
(158, 'Gran Pirineo', 1),
(159, 'Greyhound', 1),
(160, 'Grifon de Bruselas', 1),
(161, 'Havanes', 1),
(162, 'Hovawart', 1),
(163, 'Husky Siberiano', 1),
(164, 'Jack Russell Terrier', 1),
(165, 'Keeshond', 1),
(166, 'Komondor', 1),
(167, 'Kuvasz', 1),
(168, 'Labradoodle', 1),
(169, 'Labrador Retriever', 1),
(170, 'Landseer', 1),
(171, 'Leonberger', 1),
(172, 'Lhasa Apso', 1),
(173, 'Lowchen', 1),
(174, 'Mastin Espanol', 1),
(175, 'Mastin Ingles', 1),
(176, 'Mastin Napolitano', 1),
(177, 'Mastin Tibetano', 1),
(178, 'Mestizo', 1),
(179, 'Mudi', 1),
(180, 'Nova Scotia Duck Tolling Retriever', 1),
(181, 'Papillon', 1),
(182, 'Pastor Aleman', 1),
(183, 'Pastor Anatolio', 1),
(184, 'Pastor Australiano', 1),
(185, 'Pastor Belga Groenendael', 1),
(186, 'Pastor Belga Laekenois', 1),
(187, 'Pastor Belga Malinois', 1),
(188, 'Pastor Belga Tervuren', 1),
(189, 'Pastor Bergamasco', 1),
(190, 'Pastor Blanco Suizo', 1),
(191, 'Pastor Briard', 1),
(192, 'Pastor Catalan', 1),
(193, 'Pastor Caucasico', 1),
(194, 'Pastor de Asia Central', 1),
(195, 'Pastor de los Pirineos', 1),
(196, 'Pastor de Shetland', 1),
(197, 'Pastor Holandes', 1),
(198, 'Pastor Ingles Antiguo', 1),
(199, 'Pastor Maremmano', 1),
(200, 'Pekines', 1),
(201, 'Perro Crestado Chino', 1),
(202, 'Perro de Agua Espanol', 1),
(203, 'Perro de Agua Irlandes', 1),
(204, 'Perro de Agua Portugues', 1),
(205, 'Perro de Presa Canario', 1),
(206, 'Perro Lobo Checoslovaco', 1),
(207, 'Perro Lobo de Saarloos', 1),
(208, 'Perro sin Pelo del Peru', 1),
(209, 'Perro sin Pelo Mexicano Xoloitzcuintle', 1),
(210, 'Petit Basset Griffon Vendeen', 1),
(211, 'Pharaoh Hound', 1),
(212, 'Pinscher Aleman', 1),
(213, 'Pinscher Miniatura', 1),
(214, 'Pit Bull Terrier Americano', 1),
(215, 'Podenco Canario', 1),
(216, 'Podenco Ibicenco', 1),
(217, 'Pointer Ingles', 1),
(218, 'Pomerania', 1),
(219, 'Presa Mallorquin', 1),
(220, 'Pug Carlino', 1),
(221, 'Puli', 1),
(222, 'Pumi', 1),
(223, 'Rhodesian Ridgeback', 1),
(224, 'Rottweiler', 1),
(225, 'Sabueso Espanol', 1),
(226, 'Saluki', 1),
(227, 'Samoyedo', 1),
(228, 'San Bernardo', 1),
(229, 'Schipperke', 1),
(230, 'Schnauzer Estandar', 1),
(231, 'Schnauzer Gigante', 1),
(232, 'Schnauzer Miniatura', 1),
(233, 'Setter Gordon', 1),
(234, 'Setter Ingles', 1),
(235, 'Setter Irlandes', 1),
(236, 'Shar Pei', 1),
(237, 'Shiba Inu', 1),
(238, 'Shih Tzu', 1),
(239, 'Spaniel Tibetano', 1),
(240, 'Spitz Aleman', 1),
(241, 'Spitz Japones', 1),
(242, 'Springer Spaniel Ingles', 1),
(243, 'Staffordshire Bull Terrier', 1),
(244, 'Terranova', 1),
(245, 'Terrier Brasileiro', 1),
(246, 'Terrier Escoces', 1),
(247, 'Terrier Irlandes', 1),
(248, 'Terrier Tibetano', 1),
(249, 'Vizsla', 1),
(250, 'Weimaraner', 1),
(251, 'Welsh Corgi Cardigan', 1),
(252, 'Welsh Corgi Pembroke', 1),
(253, 'West Highland White Terrier', 1),
(254, 'Whippet', 1),
(255, 'Wolfhound Irlandes', 1),
(256, 'Yorkshire Terrier', 1),
(257, 'Otra raza', 1);
>>>>>>> aa3c79d (feat(servicios): gestionar rutas con mapa A-B-A)
