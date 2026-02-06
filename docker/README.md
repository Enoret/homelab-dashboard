# Homelab Dashboard - Docker

**Imagen publicada en:** https://hub.docker.com/r/mbraut/homelab-dashboard

## Uso Rápido (desde Docker Hub)

```bash
docker run -d \
  --name homelab-dashboard \
  -p 8080:80 \
  -v dashboard-data:/var/www/html/data \
  -v dashboard-uploads:/var/www/html/uploads \
  --restart unless-stopped \
  mbraut/homelab-dashboard:latest
```

O con docker-compose:
```bash
docker-compose -f docker-compose.hub.yml up -d
```

Accede a: **http://localhost:8080**

## Archivos

| Archivo | Descripción |
|---------|-------------|
| `docker-compose.hub.yml` | Usa imagen de Docker Hub (recomendado) |
| `docker-compose.yml` | Build local (requiere carpeta Dashboard/) |
| `Dockerfile` | Para construir la imagen |

## Comandos

```bash
# Iniciar (desde Docker Hub)
docker-compose -f docker-compose.hub.yml up -d

# Ver logs
docker-compose -f docker-compose.hub.yml logs -f

# Parar
docker-compose -f docker-compose.hub.yml down

# Actualizar a última versión
docker-compose -f docker-compose.hub.yml pull
docker-compose -f docker-compose.hub.yml up -d
```

## Actualizar imagen en Docker Hub

```bash
docker login
docker build -t mbraut/homelab-dashboard:latest -f Dockerfile ../Dashboard
docker push mbraut/homelab-dashboard:latest
```

## Volúmenes

Los datos persisten en volúmenes Docker:
- `homelab-dashboard-data` - Configuración (JSON)
- `homelab-dashboard-uploads` - Archivos subidos
