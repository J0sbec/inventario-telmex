# Sistema Web de Gestión y Control de Inventarios

Sistema web desarrollado e implementado en producción durante mi estadía profesional de TSU en **Telmex**, diseñado para centralizar el control de activos fijos y mobiliario, automatizar préstamos de equipo y eliminar inconsistencias derivadas del registro manual en hojas de cálculo.

## Problema resuelto
Anteriormente, el control de inventario se realizaba de forma manual en archivos de Excel, lo que provocaba falta de estandarización, confusión entre activos propios y equipos externos o escolares, y errores en la ubicación física de los bienes. Este sistema unificó toda la operación en una plataforma web centralizada con trazabilidad completa.

## Funcionalidades principales
* **Gestión integral de activos:** Registro, clasificación y control de ubicación para bienes muebles y activos fijos, diferenciando pertenencia y estado operativo.
* **Control de acceso y roles:** Autenticación segura y permisos diferenciados por tipo de usuario.
* **Administración de catálogos:** Módulos CRUD dinámicos para categorías, ubicaciones, áreas y tipos de equipo.
* **Módulo de préstamos y asignaciones:** Registro de entradas, salidas y responsables de equipo con historial de movimientos.
* **Generación de reportes:** Exportación y consulta de reportes estructurados para auditorías y control interno.
* **Acceso simplificado en red local:** Configuración mediante **mDNS / Bonjour** para permitir el acceso desde dispositivos de la red interna sin depender de direcciones IP estáticas.
* **Respaldo de base de datos:** Herramientas integradas para generar respaldos periódicos de la información.

## Stack Tecnológico
* **Backend:** PHP, Laravel (Arquitectura MVC)
* **Base de datos:** MySQL
* **Frontend:** HTML5, CSS3, JavaScript, Blade Templates
* **Infraestructura y Red:** mDNS / Bonjour (despliegue en red local)

## Autor
* **Joshua Durán Ruiz** – [@J0sbec](https://github.com/J0sbec)
