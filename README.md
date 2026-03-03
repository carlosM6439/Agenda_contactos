## 🗄️ Configuración de la Base de Datos

### Script SQL completo

```sql
CREATE DATABASE IF NOT EXISTS agenda_contactos;
USE agenda_contactos;

CREATE TABLE contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    direccion VARCHAR(200),
    ciudad VARCHAR(100),
    estado VARCHAR(100),
    codigo_postal VARCHAR(10),
    fecha_nacimiento DATE,
    empresa VARCHAR(150),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO contactos (nombre, apellido, telefono, correo, direccion, ciudad, estado, codigo_postal, fecha_nacimiento, empresa) VALUES
('Carlos', 'Ramirez', '2221234567', 'carlos@gmail.com', 'Av. Reforma 123', 'Puebla', 'Puebla', '72000', '1999-05-10', 'Tech Solutions'),
('Ana', 'Lopez', '2229876543', 'ana@gmail.com', 'Calle 5 Sur', 'Puebla', 'Puebla', '72100', '2000-03-21', 'Google'),
('Luis', 'Martinez', '2224567890', 'luis@gmail.com', 'Av. Juarez', 'Puebla', 'Puebla', '72050', '1998-11-15', 'Microsoft'),
('Maria', 'Gonzalez', '2221122334', 'maria@gmail.com', 'Col. Centro', 'Puebla', 'Puebla', '72020', '2001-01-01', 'Amazon'),
('Jose', 'Hernandez', '2223344556', 'jose@gmail.com', 'Col. La Paz', 'Puebla', 'Puebla', '72160', '1999-08-09', 'IBM');
```
