# Homelab Dashboard

Personal dashboard to manage and quickly access all your Homelab applications and services.

## Features

- Organization by sections
- Links of interest section
- Themes: light, dark or auto (system)
- Customization: logo, colors, background, footer
- Drag & Drop to reorder
- Icons: emojis, MDI Iconify or custom
- Multilingual (ES/EN auto-detection)
- No database (JSON files)

## Quick Start

```bash
docker run -d \
  --name homelab-dashboard \
  -p 8080:80 \
  -v dashboard-data:/var/www/html/data \
  -v dashboard-uploads:/var/www/html/uploads \
  --restart unless-stopped \
  mbraut/homelab-dashboard:latest
```

Access: `http://localhost:8080`

## Docker Compose

```yaml
version: '3.8'
services:
  dashboard:
    image: mbraut/homelab-dashboard:latest
    container_name: homelab-dashboard
    restart: unless-stopped
    ports:
      - "8080:80"
    volumes:
      - dashboard-data:/var/www/html/data
      - dashboard-uploads:/var/www/html/uploads

volumes:
  dashboard-data:
  dashboard-uploads:
```

## Volumes

| Volume | Description |
|--------|-------------|
| `/var/www/html/data` | Configuration (JSON files) |
| `/var/www/html/uploads` | Custom logos and backgrounds |

## URLs

- **Dashboard**: http://localhost:8080
- **Admin Panel**: http://localhost:8080/admin-portal.html
