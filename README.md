# Highfield Primary School WordPress Website

## Local Development Setup

### Prerequisites
- Docker and Docker Compose installed

### Getting Started

1. **Start the WordPress environment:**
   ```bash
   docker-compose up -d
   ```

2. **Access WordPress:**
   - Frontend: http://localhost:8080
   - Admin: http://localhost:8080/wp-admin
   - Initial admin credentials will be set during first installation

3. **Stop the environment:**
   ```bash
   docker-compose down
   ```

4. **Stop and remove volumes (clean slate):**
   ```bash
   docker-compose down -v
   ```

### Theme Location
The custom theme is located at: `wp-content/themes/highfield-primary/`

### Initial Setup Steps
1. Complete WordPress installation through the web interface
2. Activate the "Highfield Primary" theme
3. Create the required pages (Home, About the School, etc.)
4. Set Home as the front page in Settings > Reading
5. Create and assign the main navigation menu

## Deployment to Render

See `DEPLOY-INSTRUCTIONS.md` for detailed deployment instructions to Render (free hosting).

Quick steps:
1. Push code to GitHub
2. Connect GitHub to Render
3. Deploy using Blueprint (render.yaml)
4. Complete WordPress setup on Render
