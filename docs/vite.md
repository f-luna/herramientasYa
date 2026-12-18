# Node y Vite

## Evaluación

Laravel 13 usa Vite 8, `laravel-vite-plugin` 3 y Tailwind CSS 4. El proyecto necesita Node.js únicamente para instalar dependencias frontend, ejecutar el servidor de desarrollo de Vite y compilar assets.

Se decidió no añadir un servicio Node permanente a `compose.yaml`:

- El host macOS ya tiene Node.js LTS y npm.
- Vite solo se usa durante desarrollo o compilación de assets.
- Un contenedor adicional no aporta valor para el runtime de la aplicación.
- Se mantienen exactamente tres servicios coordinados: `nginx`, `backend` y `db`.

Versiones probadas en este entorno:

```text
Node.js v26.14.0
npm 11.21.3
Vite v8.4.4
laravel-vite-plugin v3.2.1
Tailwind CSS v4
```

## Instalación

```bash
cd backend
npm install
```

`npm install` crea `backend/node_modules` y `backend/package-lock.json`. `node_modules` está ignorado por Git; `package-lock.json` debe versionarse.

## Desarrollo con Vite

```bash
cd backend
npm run dev
```

Vite inicia en `http://localhost:5173`, crea `backend/public/hot` y Laravel carga CSS y JavaScript desde ese servidor. La aplicación se sigue visitando en `http://localhost:8080`.

No necesitas reconstruir la imagen backend ni reiniciar contenedores para ver cambios de CSS, JavaScript o Blade. El bind mount refleja los cambios de inmediato y Vite recarga el navegador.

Para detener Vite usa `Ctrl+C`. El archivo `public/hot` se elimina al cerrar correctamente.

## Compilación de assets

```bash
cd backend
npm run build
```

Los archivos se generan en `backend/public/build/`, que Nginx sirve directamente como archivos estáticos. Esta carpeta está ignorada por Git.

Si existe `public/hot`, Laravel intenta usar el servidor de desarrollo aunque haya assets compilados. Si Vite se cerró de forma anormal:

```bash
rm -f backend/public/hot
cd backend
npm run build
```

## Resolución de problemas

### Vite no responde en macOS

Comprueba que el puerto `5173` esté libre:

```bash
lsof -nP -iTCP:5173 -sTCP:LISTEN
```

### Estilos o JavaScript no cambian

Verifica que `npm run dev` siga activo y que `backend/public/hot` exista. Si no usas Vite, elimina `public/hot` y ejecuta `npm run build`.

### Error `Vite manifest not found`

No existen assets compilados ni servidor Vite activo. Ejecuta `npm run build` o `npm run dev`.
