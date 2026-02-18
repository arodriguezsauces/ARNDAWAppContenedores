# MiApp1

## Objetivo

Desplegar una aplicación PHP 8.3 conectada a MariaDB utilizando Docker Compose

## Tecnologías

- PHP 8.3
- Apache2
- MariaDB 15.1 (10.11 LTS)
- Variables en .env
- Xdebug3 configurado
- phpMyAdmin
- Ejecución automática de creaBD.sql y cargaInicial.sql
- Entorno listo para seguir desarrollando
  
## Estructura

- web → Contenedor PHP + Apache
- db → Contenedor MariaDB
- phpmyadmin → Administración gráfica de BD

## Inicialización de Base de Datos

Los scripts ubicados en /scriptDB se ejecutan automáticamente al crear el volumen:

- creaBD.sql
- cargaInicialsql.sql

## Levantar el entorno

```docker
docker-compose up -d --build
```

## Accesos

Aplicación

```docker
http://localhost:8080
```

phpMyAdmin

```docker
http://localhost:8081
```

Usuario DB: alumno
Password alumno123

## Reinicializar base de datos

si quieres que los script SQL se vuelvan a ejecutar

```docker
docker-compose down -v
docker-compose up -d --build
```