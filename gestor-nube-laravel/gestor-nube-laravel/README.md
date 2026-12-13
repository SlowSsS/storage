# NubeBox - Gestor Básico de Archivos en la Nube (Laravel)

Aplicación web desarrollada en Laravel para gestionar archivos en la nube en dos secciones conectadas mediante navegación superior:

- **`/photos` (Galería de imágenes):** subir imágenes con título, visualizarlas directamente en la página, reemplazar una imagen existente y eliminarlas.
- **`/docs` (Gestor de documentos PDF):** subir documentos PDF con título, listarlos, abrirlos en una pestaña nueva del navegador al hacer clic, reemplazarlos y eliminarlos.

## Características técnicas implementadas

- **Modelos y migraciones:** `Photo` (`photos`) y `Doc` (`docs`), almacenando únicamente `title` y `path` (además de `id` y `timestamps`).
- **Almacenamiento (`Storage`):** uso del disco `public` con carpetas separadas `photos/` y `docs/`, y enlace simbólico `public/storage` (`php artisan storage:link`).
- **Limpieza en el servidor:** al reemplazar (`update`) o eliminar (`destroy`) un archivo, se elimina también el archivo físico anterior del disco `public` para evitar archivos huérfanos.
- **Controladores:** `PhotoController` y `DocController`, ambos con los métodos `index`, `store`, `update` y `destroy`, protegidos con bloques `try / catch` y mensajes flash de sesión (`success` / `error`).
- **Formularios y validación:** `enctype="multipart/form-data"`, directivas `@method('PUT')` y `@method('DELETE')`, y validación en backend de campos obligatorios, formato (imagen en `/photos`, PDF en `/docs`) y tamaño máximo (5 MB para imágenes, 10 MB para PDFs).

## Puesta en marcha

1. Descomprimir el proyecto y entrar en la carpeta:
   ```bash
   cd gestor-nube-laravel
   ```
2. Instalar dependencias (si no se incluye `vendor/`):
   ```bash
   composer install
   ```
3. Copiar el archivo de entorno (si no existe `.env`) y generar la clave:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Crear la base de datos SQLite (si no existe `database/database.sqlite`), ejecutar migraciones y crear el enlace simbólico de almacenamiento:
   ```bash
   php artisan migrate
   php artisan storage:link
   ```
5. Iniciar el servidor de desarrollo:
   ```bash
   php artisan serve
   ```
6. Abrir en el navegador:
   - `http://127.0.0.1:8000/photos`
   - `http://127.0.0.1:8000/docs`

## Pruebas automatizadas

Ejecutar la suite de tests (incluye pruebas completas de subida, reemplazo, borrado físico, validación y vistas para `/photos` y `/docs`):

```bash
php artisan test
```
