# API REST de conversión CLP a USD

API desarrollada con Laravel que permite convertir pesos chilenos (CLP) a dólares estadounidenses (USD), utilizando una tasa fija de 950 CLP por cada USD, exclusivamente para esta actividad.

## Requisitos

- PHP 8.3 o superior
- Composer

## Instalación y ejecución local

1. Clonar el repositorio:

```bash
git clone <https://github.com/sebastianmardonesccp/conversor-monedas.git>
```

2. Entrar en la carpeta del proyecto:

```bash
cd conversor-monedaswhere.exe php
```

3. Instalar las dependencias:

```bash
composer install
```

4. Crear el archivo de configuración:

En Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

5. Generar la clave de la aplicación:

```bash
php artisan key:generate
```

6. Iniciar el servidor:

```bash
php artisan serve
```

La API estará disponible en:

http://127.0.0.1:8000

## Endpoints

### GET /api/exchange-rate

Consulta la tasa de cambio utilizada.

**Respuesta exitosa (200):**

```json
{
    "success": true,
    "from": "CLP",
    "to": "USD",
    "exchange_rate": 950
}
```

### POST /api/convert

Convierte un monto en pesos chilenos a dólares estadounidenses.

**Headers:**

- Content-Type: application/json
- Accept: application/json

**Solicitud:**

```json
{
    "amount": 19000
}
```

**Respuesta exitosa (200):**

```json
{
    "success": true,
    "amount_clp": 19000,
    "amount_usd": 20,
    "exchange_rate": 950
}
```

**Respuesta de error (422):**

```json
{
    "success": false,
    "message": "El monto debe ser mayor a cero."
}
```

## Validaciones

El campo amount debe cumplir las siguientes condiciones:

- Ser obligatorio.
- Ser numérico.
- Ser un número entero.
- Ser mayor a cero.
- No superar los $100.000.000 CLP.

## Casos de prueba

| Monto ingresado | Resultado esperado | HTTP |
|---|---|---|
| 19000 | 20 USD | 200 |
| 1000 | 1,05 USD | 200 |
| 950 | 1 USD | 200 |
| 0 | Error de validación | 422 |
| -5000 | Error de validación | 422 |
| "hola" | Error de validación | 422 |
| 1500.50 | Error de validación | 422 |
| 100000001 | Error de validación | 422 |
| Campo ausente | Error de validación | 422 |

## Pruebas automáticas

Para ejecutar las pruebas:

```bash
php artisan test
```

## Estructura del proyecto

- `routes/api.php`: definición de las rutas.
- `app/Http/Controllers/Api/CurrencyController.php`: lógica de conversión y validaciones.
- `tests/Feature/ConvertTest.php`: pruebas de los endpoints y validaciones.