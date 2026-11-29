# 🅿️ Parking Master

Sistema web integral para la administración y control operativo de parqueaderos, desarrollado con **Laravel** y una interfaz moderna en tema oscuro. Permite gestionar múltiples sedes, visualizar la ocupación de celdas en tiempo real, liquidar cobros exactos por minuto y administrar reservas e historiales.

---

## 🚀 Características principales

* **Panel General (Dashboard):** Visualización rápida de métricas clave (espacios disponibles, ocupados, reservados y vehículos activos) junto con las últimas actividades.
* **Gestión de Espacios por Sede:** Matriz interactiva de celdas diferenciadas por estado (**Disponible**, **Ocupado**, **Reservado**) y tipo de vehículo, con modales dinámicos para ver detalles del vehículo estacionado o cambiar estados.
* **Registro de Entradas y Salidas:** Control de ingreso de vehículos con asignación de celda y liquidación automática de salida basada en **cobro exacto por minuto** según la tarifa configurada.
* **Módulo de Reservas:** Creación de reservas anticipadas, bloqueo automático de celda, buscador en tiempo real por placa/cliente y gestión de estados (`Activo`, `Pendiente`, `Cancelada`).
* **Historial y Auditoría:** Consulta filtrable por rango de fechas dividida en pestañas para **Entradas**, **Salidas** (con montos recaudados) y **Reservas**.
* **Configuración de Tarifas:** Edición en vivo del valor por minuto para cada categoría de vehículo (`Automóvil`, `Motocicleta`, `Camioneta`, etc.).
* **Autenticación y Alertas:** Sistema de inicio de sesión y registro de operadores, con confirmaciones interactivas mediante **SweetAlert2**.

---

## 🛠️ Tecnologías utilizadas

* **Backend:** PHP 8.2+ / Laravel 12
* **Base de Datos:** MySQL (`parkingmaster`)
* **Frontend:** Laravel Blade, HTML5, CSS3 (Tema Oscuro personalizado), JavaScript
* **Librerías UI:** Font Awesome 6.5, SweetAlert2

---

## ⚙️ Instalación y ejecución local

Sigue estos pasos para ejecutar el proyecto en un entorno local:

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/tu-usuario/parking-master.git
   cd parking-master
   ```

2. **Instalar dependencias de PHP y Node.js:**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Configurar las variables de entorno:**
   Duplica el archivo de ejemplo y genera la clave de la aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurar la base de datos:**
   Abre el archivo `.env` y ajusta las credenciales de tu servidor MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=parkingmaster
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Importa el script SQL de la base de datos `parkingmaster` en phpMyAdmin o ejecuta las migraciones correspondientes).*

5. **Iniciar el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```
   Accede desde tu navegador a `http://127.0.0.1:8000`.

---

## 📂 Estructura principal del proyecto

```text
├── app/
│   ├── Http/Controllers/
│   │   └── ParkingController.php      # Lógica de espacios, entradas, salidas, reservas y tarifas
│   └── Models/                        # Modelos Eloquent (Espacioparqueo, Movimiento, Tarifa, Reserva, etc.)
├── public/
│   └── css/
│       └── parking.css                # Estilos personalizados y diseño responsivo en tema oscuro
├── resources/
│   └── views/
│       ├── layouts/                   # Plantilla base con Font Awesome y SweetAlert2
│       └── parking/                   # Vistas del sistema (dashboard, espacios, entradas, salidas, etc.)
└── routes/
    └── web.php                        # Definición de rutas protegidas por autenticación
```

---

## 👤 Autor

Desarrollado por **Andrés Cruz**.