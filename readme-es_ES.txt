=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, backup, cleanup, maintenance
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Elimina automáticamente las copias de seguridad obsoletas de UpdraftPlus, tanto en local COMO en el almacenamiento remoto (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus no elimina por sí mismo sus copias intermedias automáticas («Copia automática antes de la actualización»). Con el tiempo consumen los espacios de retención y desplazan a las copias regulares. Cleaner for UpdraftPlus limpia:

* **Copias previas a actualizaciones**: todas excepto las N más recientes
* **Copias regulares**: opcional, todas excepto las N más recientes
* **Antigüedad mínima**: opcional; los conjuntos solo se eliminan si además tienen más de X días
* **Retención por niveles**: opcional para copias regulares; se conserva la copia más reciente de cada día, semana, mes y año, con número ajustable por nivel
* **En local y en remoto** (Google Drive, Dropbox, S3, FTP, OneDrive, …)

Incluye un modo de simulación para probar con seguridad. Por seguridad, el plugin no hace nada hasta que se hayan guardado los ajustes una vez. Los ajustes están en **Ajustes → Cleaner for UpdraftPlus**.

Plugin independiente: no está afiliado ni respaldado por UpdraftPlus ni por Team Updraft. «UpdraftPlus» es una marca de sus respectivos propietarios.

== Installation ==

1. Descarga el ZIP actual desde el [repositorio de GitHub](https://github.com/Michele64/updraftplus-cleaner/releases)
2. Súbelo en **Plugins → Añadir nuevo → Subir plugin** o extráelo en `wp-content/plugins/`
3. Activa el plugin: te redirige a la página de ajustes
4. Revisa los ajustes y haz clic en **Guardar** una vez; solo entonces se activa la limpieza automática

Las actualizaciones se obtienen automáticamente del repositorio de GitHub; no hace falta ningún servidor de actualizaciones aparte.

== Changelog ==

= 2.13.7 =
* Añadidas traducciones al español, portugués (Brasil), neerlandés, polaco, japonés y chino (simplificado).

= 2.13.6 =
* El inglés es ahora el idioma de origen (alemán, danés, italiano y francés como traducciones); el comprobador de actualizaciones pasa a la versión 6.x y la ventana «Ver detalles» ahora también recurre al mismo idioma (p. ej., de_AT muestra el texto en alemán).

= 2.13.5 =
* El comprobador de actualizaciones ahora solo se carga en el backend, en cron y en WP-CLI; en el frontend esto ahorra unos 20 archivos PHP por solicitud.

= 2.13.4 =
* Página de ajustes: el formulario tiene ahora más espacio, las filas de la retención por niveles ya no se parten; en pantallas estrechas el formulario y la vista general se apilan.

= 2.13.3 =
* Retención por niveles: los campos de selección ahora muestran «desactivado» en lugar de «0».

El historial detallado de versiones anteriores está en el código del plugin (constante UDPC_CHANGELOG) y en el [historial de commits de GitHub](https://github.com/Michele64/updraftplus-cleaner/commits/main).
