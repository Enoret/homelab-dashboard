# Homelab Dashboard

Personal dashboard to manage and quickly access all your Homelab applications and services.

![Dashboard Dark Mode](capturas/Dashboard_Dark.png)

## Features

- **Organization by sections** - Group your apps into customizable categories
- **Links of interest** - Dedicated section for external links
- **Themes** - Light, dark or auto (system preference)
- **Customization** - Logo, colors, background, footer text
- **Drag & Drop** - Reorder sections, apps and links
- **Flexible icons** - Emojis, MDI Iconify URLs or custom icons
- **Multilingual** - Auto-detects browser language (ES/EN)
- **No database** - JSON file storage (easy backup)

## Screenshots

### Light Mode
![Dashboard Light Mode](capturas/Dashboard_Light.png)

### Dark Mode
![Dashboard Dark Mode](capturas/Dashboard_Dark.png)

### Admin Panel - Apps & Sections
![Admin Panel Apps](capturas/Settings_APPs.png)

### Admin Panel - Links
![Admin Panel Links](capturas/Settings_links.png)

### Admin Panel - Theme
![Admin Panel Theme](capturas/Settings_theme.png)

## Quick Start with Docker

**Docker Hub:** https://hub.docker.com/r/mbraut/homelab-dashboard

```bash
docker run -d \
  --name homelab-dashboard \
  -p 8080:80 \
  -v dashboard-data:/var/www/html/data \
  -v dashboard-uploads:/var/www/html/uploads \
  --restart unless-stopped \
  mbraut/homelab-dashboard:latest
```

Access: http://localhost:8080

### Docker Compose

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

## Manual Installation

### Requirements
- Web server (Apache, Nginx, Caddy)
- PHP 7.4+
- Write permissions on `data/` and `uploads/`

### Steps

1. Copy files to web directory:
   ```bash
   cp -r Dashboard /var/www/html/
   ```

2. Set permissions:
   ```bash
   chown -R www-data:www-data /var/www/html/Dashboard/data
   chown -R www-data:www-data /var/www/html/Dashboard/uploads
   ```

3. Access:
   - Dashboard: `http://your-server/Dashboard/`
   - Admin: `http://your-server/Dashboard/admin-portal.html`

## Project Structure

```
Dashboard/
├── index.html          # Main dashboard
├── admin-portal.html   # Admin panel
├── api/
│   └── portal.php      # REST API
├── data/
│   ├── sections.json
│   ├── apps.json
│   ├── links.json
│   └── portal-theme.json
└── uploads/            # Custom logos and backgrounds
```

## API

Endpoint: `/api/portal.php`

| Action | Method | Description |
|--------|--------|-------------|
| getSections | GET | Get all sections, apps and links |
| addSection | POST | Create section |
| updateSection | POST | Update section |
| deleteSection | POST | Delete section |
| addApp | POST | Create app |
| updateApp | POST | Update app |
| deleteApp | POST | Delete app |
| addLink | POST | Create link |
| updateLink | POST | Update link |
| deleteLink | POST | Delete link |
| saveTheme | POST | Save theme settings |

## Icons

Supports multiple icon sources:

- **Emojis**: `📊`, `🖥️`, `🔐`
- **MDI Iconify**: `https://api.iconify.design/mdi/server.svg`
- **selfh.st/icons**: `https://cdn.jsdelivr.net/gh/selfhst/icons/svg/portainer.svg`
- **Custom**: Upload via admin panel

## License

MIT License
