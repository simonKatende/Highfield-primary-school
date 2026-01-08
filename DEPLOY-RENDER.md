# Deploy to Render - Step-by-Step Guide

## Prerequisites

1. **GitHub Account** - Sign up at https://github.com if needed
2. **Render Account** - Sign up at https://render.com (use GitHub to sign in)

## Step 1: Push Code to GitHub

### 1.1 Initialize Git Repository

```bash
cd c:\Users\simon\Desktop\CursorDemo
git init
git add .
git commit -m "Initial commit - Highfield Primary School WordPress theme"
```

### 1.2 Create GitHub Repository

1. Go to https://github.com/new
2. Repository name: `highfield-primary-school`
3. Description: "Highfield Primary School WordPress Website"
4. Choose: **Public** or **Private** (your choice)
5. **DO NOT** check "Initialize with README"
6. Click **"Create repository"**

### 1.3 Push to GitHub

```bash
git remote add origin https://github.com/YOUR_USERNAME/highfield-primary-school.git
git branch -M main
git push -u origin main
```

**Replace `YOUR_USERNAME` with your actual GitHub username**

## Step 2: Deploy on Render

### 2.1 Sign Up/Login to Render

1. Go to https://render.com
2. Click **"Get Started for Free"**
3. Sign in with **GitHub** (recommended)
4. Authorize Render to access your repositories

### 2.2 Deploy Using Blueprint (Easiest Method)

1. In Render Dashboard, click **"New +"** button (top right)
2. Click **"Blueprint"**
3. Connect your GitHub repository:
   - If prompted, authorize Render
   - Select repository: `highfield-primary-school`
4. Render will detect `render.yaml` automatically
5. Review the configuration:
   - Web Service: `highfield-primary-school`
   - Database: `highfield-db` (MySQL)
6. Click **"Apply"**
7. Render will create both database and web service

### 2.3 Alternative: Manual Deployment

If Blueprint doesn't work:

#### Create Database First:

1. Click **"New +"** → **"PostgreSQL"** (or **"MySQL"** if available)
2. Configure:
   - **Name**: `highfield-db`
   - **Database**: `highfield_wp`
   - **User**: `wp_user`
   - **Region**: Choose closest
   - **Plan**: `Free`
3. Click **"Create Database"**
4. **Save the connection details** (you'll need them)

#### Create Web Service:

1. Click **"New +"** → **"Web Service"**
2. Connect GitHub: Select `highfield-primary-school` repository
3. Configure:
   - **Name**: `highfield-primary-school`
   - **Region**: Same as database
   - **Branch**: `main`
   - **Root Directory**: `.` (leave empty)
   - **Environment**: `Docker`
   - **Dockerfile Path**: `Dockerfile`
   - **Docker Context**: `.`
   - **Plan**: `Free`
4. Click **"Advanced"** → Add Environment Variables:
   ```
   WORDPRESS_DB_HOST = (from database Internal Database URL)
   WORDPRESS_DB_USER = wp_user
   WORDPRESS_DB_PASSWORD = (from database password)
   WORDPRESS_DB_NAME = highfield_wp
   WORDPRESS_TABLE_PREFIX = wp_
   ```
5. Click **"Create Web Service"**

### 2.4 Wait for Deployment

- First deployment takes 5-10 minutes
- Watch the **"Logs"** tab for progress
- You'll see build progress in real-time
- Site URL will be: `https://highfield-primary-school.onrender.com`

## Step 3: Complete WordPress Setup

1. **Visit your site**: `https://highfield-primary-school.onrender.com`
2. **Complete WordPress Installation**:
   - Select language
   - Site Title: "Highfield Primary School"
   - Username: (choose admin username)
   - Password: (choose strong password)
   - Email: (your email)
   - Click **"Install WordPress"**
3. **Login**: Go to `https://highfield-primary-school.onrender.com/wp-admin`
4. **Activate Theme**:
   - Go to **Appearance** → **Themes**
   - Find **"Highfield Primary"**
   - Click **"Activate"**
5. **Recreate Content**:
   - Create pages (Home, About, Academics, etc.)
   - Set Home as front page: **Settings** → **Reading** → Static page
   - Create navigation menu
   - Upload images to Media Library
   - Add your content

## Step 4: Update Configuration

### Get Database Connection Info:

1. Go to Render Dashboard
2. Click on your database: `highfield-db`
3. Copy the **Internal Database URL** or individual connection details
4. Use these in WordPress if needed (usually auto-configured)

## Important Notes

### Free Tier Limitations:

1. **Sleep Mode**: Service sleeps after 15 minutes of inactivity
   - First request after sleep takes 30-60 seconds (cold start)
   - Subsequent requests are fast

2. **Database**: Free PostgreSQL/MySQL may have limitations
   - Consider upgrading to Starter plan ($7/month) for production

3. **File Storage**: 
   - Uploaded files may not persist perfectly
   - Re-upload images after deployment
   - Consider using external storage (S3, Cloudinary) for production

### Recommended for Production:

Upgrade to **Starter Plan ($7/month)** for:
- ✅ No sleep time (always available)
- ✅ Custom domain support
- ✅ Better performance
- ✅ More reliable

## Troubleshooting

### Build Fails:

1. Check Dockerfile exists in root directory
2. Verify all files are committed to Git
3. Check build logs for specific errors
4. Ensure theme folder structure is correct

### Database Connection Error:

1. Verify environment variables are correct
2. Use Internal Database URL from Render dashboard
3. Check database is running
4. Ensure database name, user, password match

### Theme Not Showing:

1. Verify theme files are copied correctly
2. Check WordPress → Appearance → Themes
3. Activate the theme manually
4. Check file permissions

### 404 Errors:

1. Go to **Settings** → **Permalinks**
2. Click **"Save Changes"** (no changes needed)
3. This refreshes permalink structure

## Next Steps

1. ✅ Test all pages work correctly
2. ✅ Upload all images to Media Library
3. ✅ Test contact form (configure email settings)
4. ✅ Set up custom domain (optional - requires paid plan)
5. ✅ Configure backups (use plugin like UpdraftPlus)
6. ✅ Set up monitoring (Render provides basic monitoring)

## Support Resources

- Render Docs: https://render.com/docs
- Render Community: https://community.render.com
- WordPress on Render: https://render.com/docs/deploy-wordpress

## Your Site URL

Once deployed, your site will be available at:
**https://highfield-primary-school.onrender.com**

(Or the custom name you chose)
