# 🛡️ Sistema de Registro Biométrico

Este proyecto es una implementación profesional de **WebAuthn (FIDO2)** para el registro de clientes, permitiendo el uso de **Touch ID**, **Face ID** y Windows Hello, con un sistema de respaldo (fallback) automático para dispositivos no compatibles.

## 🚀 Características

* **Autenticación de Próxima Generación:** Registro mediante hardware biométrico nativo.
* **Detección Dinámica de Hardware:** El frontend identifica si el equipo posee sensores biométricos antes de mostrar las opciones.
* **Fallback Inteligente:** Si el hardware no está disponible, el sistema conmuta automáticamente a un registro tradicional por contraseña.
* **Backend Robusto:** Implementado con PHP 8.2+ y la librería `web-auth/webauthn-lib` v5.2.
* **Interfaz Moderna:** Diseñada con Tailwind CSS, enfocada en la experiencia de usuario (UX).

## 🛠️ Tecnologías Utilizadas

* **Lenguajes:** PHP 8.2, JavaScript (ES6+), HTML5, SQL.
* **CSS Framework:** Tailwind CSS (via CDN).
* **Librerías Backend:** `web-auth/webauthn-lib` v5.2 (vía Composer).
* **Base de Datos:** MySQL / MariaDB (PDO).

## 📋 Requisitos Previos

1.  **Servidor Web:** Apache/Nginx con PHP 8.1 o superior.
2.  **HTTPS / Localhost:** WebAuthn requiere un contexto seguro. Funciona en `localhost` por defecto o bajo certificados SSL en producción.
3.  **Composer:** Para la gestión de dependencias de PHP.

## 🔧 Instalación

1.  **Clonar el repositorio:**
    ```bash
    git clone [https://github.com/tu-usuario/formulario-huella-digital.git](https://github.com/tu-usuario/formulario-huella-digital.git)
    cd formulario-huella-digital
    ```

2.  **Instalar dependencias:**
    ```bash
    composer install
    ```

3.  **Configurar Base de Datos:**
    Importa el siguiente esquema en tu servidor MySQL:
    ```sql
    CREATE DATABASE spaautes_db;
    USE spaautes_db;
    CREATE TABLE clientes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100),
        email VARCHAR(100) UNIQUE,
        external_id TEXT, -- ID de la credencial biométrica
        created_at DATETIME
    );
    ```

4.  **Configurar Conexión:**
    Edita `backend/db.php` con tus credenciales locales.
    *Nota: En macOS, usa `127.0.0.1` en lugar de `localhost` para evitar errores de socket.*

## 📂 Estructura del Proyecto

* `index.php`: Interfaz principal con lógica de detección de hardware.
* `backend/`:
    * `db.php`: Conexión PDO a la base de datos.
    * `generate-options.php`: Generador de desafíos (challenges) WebAuthn.
    * `save-biometry.php`: Validador y guardado final de la credencial en DB.
* `vendor/`: Dependencias de Composer.

## 🔒 Seguridad

El sistema implementa:
* **Challenges Aleatorios:** Generados con `random_bytes(32)` y validados en sesión.
* **Validación de Origen:** Restringido a dominios autorizados (`localhost`).
* **Inmutabilidad:** Uso de estándares modernos de la librería WebAuthn v5.2.

---
Desarrollado por: Mtro. Noe Cazarez Camargo **SuZuMa**