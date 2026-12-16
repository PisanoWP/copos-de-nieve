# Copos de Nieve
Llena de copos de nieve tu sitio Wordpress con este plugin, que hace nieve por toda tu web

![Demo copos nieve](/assets/images/copos-de-nieve-demo.gif)

## INTRODUCCIÓN
Al activar el plugin irán apareciendo unos copos de nieve en todo el sitio.

En **Ajustes > Copos de Nieve** se puede elegir el tipo de copo (o subir una imagen propia), su color y si se muestran en todo el sitio o solo en determinadas páginas o entradas.


## DESARROLLO
Los archivos `.min.css` y `.min.js` de `assets` se generan con [esbuild](https://esbuild.github.io/). Hace falta Node.js.

```bash
npm install      # solo la primera vez
npm run build    # regenera los minimizados
npm run watch    # los regenera al guardar cambios
```

Los minimizados se suben al repositorio. Para publicar el plugin no se copian `node_modules`, `package.json` ni `package-lock.json`. Si se añade un CSS o JS nuevo, hay que incluirlo en el script `build` de `package.json`.

## MENCIONES
El css necesario para que fucione ha sido  sacado de 
[https://pajasevi.github.io/CSSnowflakes/](https://pajasevi.github.io/CSSnowflakes/)


## VERSIONES
- V1.2.0 - 16/12/2026
  - Opción de usar una imagen propia como copo
  - CSS y JS minimizados en producción y sin minimizar en local, development y staging (`WP_ENVIRONMENT_TYPE`)
- V1.1.0 - 16/12/2026
  - Página de ajustes: tipo de copo, color y dónde mostrarlos
- V1.0.1 - 16/12/2026
  - Los copos ya no bloquean los clics y se ocultan si se pide reducir el movimiento
  - Corregidas las posiciones de los copos
  - Se carga el CSS minimizado salvo con SCRIPT_DEBUG
  - Añadidos licencia, text domain y readme.txt
- V1.0.0 - 27/12/2024
  - Creación del proyecto

