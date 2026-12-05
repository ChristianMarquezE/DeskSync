CREATE DATABASE IF NOT EXISTS desksync_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE desksync_db;

CREATE TABLE IF NOT EXISTS usuario (
  run VARCHAR(12) NOT NULL,
  nombre_completo VARCHAR(120) NOT NULL,
  correo VARCHAR(120) NOT NULL,
  contrasena_hash VARCHAR(255) NOT NULL,
  rol ENUM('Solicitante', 'Técnico', 'Encargado') NOT NULL DEFAULT 'Solicitante',
  estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
  fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (run),
  UNIQUE KEY uq_usuario_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS grupo_soporte (
  codigo_grupo VARCHAR(20) NOT NULL,
  nombre_grupo VARCHAR(100) NOT NULL,
  descripcion TEXT NOT NULL,
  estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (codigo_grupo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ticket (
  codigo_ticket VARCHAR(20) NOT NULL,
  asunto VARCHAR(150) NOT NULL,
  descripcion TEXT NOT NULL,
  prioridad ENUM('Baja', 'Media', 'Alta', 'Crítica') NOT NULL DEFAULT 'Media',
  estado ENUM('Abierto', 'Pendiente', 'Resuelto', 'Cerrado') NOT NULL DEFAULT 'Abierto',
  fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  run_solicitante VARCHAR(12) NOT NULL,
  run_tecnico VARCHAR(12) NULL DEFAULT NULL,
  codigo_grupo VARCHAR(20) NOT NULL,
  PRIMARY KEY (codigo_ticket),
  KEY idx_ticket_estado (estado),
  KEY idx_ticket_prioridad (prioridad),
  CONSTRAINT fk_ticket_solicitante FOREIGN KEY (run_solicitante) REFERENCES usuario (run) ON UPDATE CASCADE,
  CONSTRAINT fk_ticket_tecnico FOREIGN KEY (run_tecnico) REFERENCES usuario (run) ON UPDATE CASCADE,
  CONSTRAINT fk_ticket_grupo FOREIGN KEY (codigo_grupo) REFERENCES grupo_soporte (codigo_grupo) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bitacora (
  id_bitacora INT NOT NULL AUTO_INCREMENT,
  codigo_ticket VARCHAR(20) NOT NULL,
  run_autor VARCHAR(12) NOT NULL,
  tipo_evento VARCHAR(50) NOT NULL,
  observacion TEXT NOT NULL,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_bitacora),
  KEY idx_bitacora_ticket (codigo_ticket),
  CONSTRAINT fk_bitacora_ticket FOREIGN KEY (codigo_ticket) REFERENCES ticket (codigo_ticket) ON UPDATE CASCADE,
  CONSTRAINT fk_bitacora_autor FOREIGN KEY (run_autor) REFERENCES usuario (run) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos iniciales (Contraseña de todas las cuentas: password)
INSERT INTO usuario (run, nombre_completo, correo, contrasena_hash, rol, estado) VALUES
('11111111-1', 'Carlos Mendoza Silva', 'encargado@desksync.cl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Encargado', 'Activo'),
('22222222-2', 'Valentina Rojas Pérez', 'vrojas@desksync.cl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Técnico', 'Activo'),
('33333333-3', 'Diego Soto Muñoz', 'dsoto@desksync.cl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Técnico', 'Activo'),
('44444444-4', 'Ana Fuentes López', 'afuentes@desksync.cl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Solicitante', 'Activo'),
('15678432-K', 'Christian Escobar', 'cescobar@desksync.cl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Solicitante', 'Activo');

INSERT INTO grupo_soporte (codigo_grupo, nombre_grupo, descripcion, estado) VALUES
('GRP-SEG', 'Ciberseguridad y Accesos', 'Incidentes de control de acceso, credenciales, permisos y seguridad.', 'Activo'),
('GRP-HDW', 'Hardware y Periféricos', 'Fallas en equipos de escritorio, notebooks, impresoras y monitores.', 'Activo'),
('GRP-RED', 'Redes y Conectividad', 'Incidencias de acceso a internet, Wi-Fi, cableado estructurado y VPN.', 'Activo'),
('GRP-SFW', 'Software y Aplicaciones', 'Errores en sistema operativo, suite ofimática, navegadores y permisos.', 'Activo');

INSERT INTO ticket (codigo_ticket, asunto, descripcion, prioridad, estado, run_solicitante, run_tecnico, codigo_grupo) VALUES
('TCK-2026-0001', 'Sin conexión a red compartida en bodega', 'El equipo de despacho perdió acceso a la carpeta compartida del servidor local.', 'Alta', 'Pendiente', '44444444-4', '22222222-2', 'GRP-RED'),
('TCK-2026-0002', 'Impresora térmica no emite etiquetas', 'Al enviar orden de impresión desde facturación la luz parpadea en rojo.', 'Crítica', 'Abierto', '44444444-4', NULL, 'GRP-HDW'),
('TCK-2026-0003', 'Actualización de certificado digital en navegador', 'Se requiere instalar firma electrónica renovada en puesto de contabilidad.', 'Media', 'Resuelto', '44444444-4', '33333333-3', 'GRP-SFW');

INSERT INTO bitacora (codigo_ticket, run_autor, tipo_evento, observacion) VALUES
('TCK-2026-0001', '44444444-4', 'Creación', 'Ticket registrado por el solicitante en estado Abierto.'),
('TCK-2026-0001', '11111111-1', 'Asignación', 'Ticket derivado al especialista Valentina Rojas Pérez (RUN 22222222-2) con prioridad Alta.'),
('TCK-2026-0002', '44444444-4', 'Creación', 'Ticket registrado por el solicitante en estado Abierto.'),
('TCK-2026-0003', '44444444-4', 'Creación', 'Ticket registrado por el solicitante en estado Abierto.'),
('TCK-2026-0003', '33333333-3', 'Cambio de estado', 'Certificado instalado y validado en portal tributario. Estado actualizado a Resuelto.');
