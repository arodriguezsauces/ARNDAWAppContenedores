# MiApp

## Tecnologías

- PHP 8.3
- Apache2
- MariaDB 15.1 (10.11 LTS)
- Ejecución automática de creaBD.sql y cargaInicial.sql
- Entorno listo para seguir desarrollando
  
## Levantar el entorno

```docker
docker-compose up -d --build
```

## Acceder a la app

```docker
http://localhost:8080
```

## Reinicializar base de datos

si quieres que los script SQL se vuelvan a ejecutar

```docker
docker-compose down -v
docker-compose up -d --build
```