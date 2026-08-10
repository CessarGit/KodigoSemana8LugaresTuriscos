# 🌋 Catálogo Turístico de El Salvador

Catálogo web desarrollado con Laravel para visualizar lugares turísticos de El Salvador utilizando un archivo JSON local como fuente de datos.

---

## 🛠️ Requisitos del Sistema

Para ejecutar este proyecto debes contar con las siguientes herramientas instaladas previamente en tu equipo:

* **PHP** (versión 8.2 o superior)
* **Composer** (gestor de dependencias)
* **Git** (control de versiones)

---

## 🚀 Pasos de Ejecución

### 1. Clonar el repositorio
```bash
git clone [https://github.com/TU-USUARIO/TU-REPOSITORIO.git](https://github.com/TU-USUARIO/TU-REPOSITORIO.git)
cd TU-REPOSITORIO

## 2.Instalar dependencias
composer install

## 3. Verificar origen de datos
## Asegúrate de que el archivo de datos existe en la siguiente ruta del proyecto:
storage/app/lugares.json

## 4. Levantar el servidor
## Inicia el servidor local de desarrollo:

php artisan serve

Abre tu navegador e ingresa a: http://127.0.0.1:8000