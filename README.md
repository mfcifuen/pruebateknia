# Prueba Técnica

API para gestión de usuarios y transferencias bancarias, dockerizada y lista para producción.

## Stack Tecnológico

- **PHP 8.5 / Laravel 12**
- **MySQL 8.0**
- **Docker (Laravel Sail)**
- **Scribe** (Documentación automática)

## Instalación Rápida

1. **Levantar el proyecto:**
   
   ```bash
   git clone <URL_REPO>
   cd fintech-api
   cp .env.example .env
   
   # Instalar dependencias
   docker run --rm \
       -u "$(id -u):$(id -g)" \
       -v "$(pwd):/var/www/html" \
       -w /var/www/html \
       laravelhq/sail:latest composer install --ignore-platform-reqs

   # Iniciar contenedores
   ./vendor/bin/sail up -d
   ```
   *La API corre en: http://localhost:8085*

2. **Configurar Base de Datos:**

   ```bash
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan migrate:fresh --seed
   ```

## Características Implementadas

- **Gestión de Usuarios:** CRUD completo con validación de integridad (no se pueden borrar usuarios con historial).
- **Transacciones Seguras:** - Uso de `DB::transaction` para atomicidad.
  - Estados manejados vía código (`Pending` -> `Completed`).
  - Identificadores UUID públicos.
- **Reportes:** Endpoint optimizado con SQL nativo (`/stats`) y exportación CSV eficiente (`/export`).

## Solución al Caso Práctico (Límite de 5.000 USD)

**El Problema:**
El sistema permitía superar el límite diario si se enviaban múltiples peticiones al mismo tiempo (Condición de Carrera).

**La Solución:**
Se implementó **Bloqueo Pesimista** en la base de datos.

Al momento de iniciar una transferencia en `TransactionService`, se ejecuta:
`$user->lockForUpdate()`.

Esto bloquea la fila del usuario en MySQL hasta que la transacción termine. Si llegan dos peticiones simultáneas, la segunda se queda en espera hasta que la primera actualice el saldo y el total diario, evitando así que se viole la regla de negocio.

## Testing y Documentación

**Ejecutar Pruebas:**
```bash
./vendor/bin/sail test
```

**Ver Documentación de API:**
http://localhost:8085/docs