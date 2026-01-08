# Deploy Highfield Primary School Website to Render

## Quick Start Guide

### Step 1: Push Code to GitHub

1. **Initialize Git Repository** (if not already done):
   ```bash
   cd c:\Users\simon\Desktop\CursorDemo
   git init
   git add .
   git commit -m "Initial commit - Highfield Primary School WordPress theme"
   ```

2. **Create GitHub Repository**:
   - Go to https://github.com/new
   - Repository name: `highfield-primary-school`
   - Description: "Highfield Primary School WordPress Website"
   - Set to **Public** or **Private**
   - **Don't** initialize with README
   - Click "Create repository"

3. **Push to GitHub**:
   ```bash
   git remote add origin https://github.com/YOUR_USERNAME/highfield-primary-school.git
   git branch -M main
   git push -u origin main
   ```
   Replace `YOUR_USERNAME` with your GitHub username.

### Step 2: Deploy on Render

1. **Sign Up for Render**:
   - Go to https://render.com
   - Click "Get Started for Free"
   - Sign up with your **GitHub account** (recommended)

2. **Deploy Using Blueprint**:
   - In Render Dashboard, click **"New +"** button
   - Click **"Blueprint"**
   - Connect your GitHub account if not already connected
   - Select repository: `highfield-primary-school`
   - Render will detect `render.yaml`
   - Review settings:
     - Name: `highfield-primary-school`
     - Plan: `Free`
   - Click **"Apply"**

3. **Wait for Deployment**:
   - Render will create:
     - PostgreSQL database (free tier)
     - Web service with WordPress
   - First deployment takes 5-10 minutes
   - Watch build logs for progress

4. **Get Your Website URL**:
   - After deployment, you'll get a URL like: `https://highfield-primary-school.onrender.com`
   - Save this URL!

### Step 3: Complete WordPress Setup

1. **Visit Your Website**:
   - Go to your Render URL: `https://highfield-primary-school.onrender.com`

2. **Complete WordPress Installation**:
   - You'll see WordPress installation wizard
   - Select language: **English**
   - Site Title: **Highfield Primary School**
   - Username: (create admin username)
   - Password: (create strong password)
   - Email: (your email address)
   - Click **"Install WordPress"**

3. **Login to WordPress**:
   - Go to: `https://highfield-primary-school.onrender.com/wp-admin`
   - Login with your credentials

4. **Activate Theme**:
   - Go to **Appearance > Themes**
   - Find **"Highfield Primary"** theme
   - Click **"Activate"**

5. **Recreate Pages**:
   - Go to **Pages > Add New**
   - Create pages:
     - Home
     - About the School
     - Academics
     - Co-Curricular Activities
     - Gallery
     - Contact Us
   - For each page, select the correct template in **Page Attributes > Template**

6. **Set Home as Front Page**:
   - Go to **Settings > Reading**
   - Select **"A static page"**
   - Homepage: Select "Home"
   - Click **"Save Changes"**

7. **Create Navigation Menu**:
   - Go to **Appearance > Menus**
   - Create new menu
   - Add all pages to menu
   - Assign to **"Primary Menu"** location
   - Click **"Save Menu"**

8. **Upload Images**:
   - Go to **Media > Add New**
   - Upload your school photos
   - Update pages with images

### Step 4: Configure Database (PostgreSQL)

**Important**: Render free tier uses PostgreSQL, not MySQL. WordPress typically uses MySQL, so you have two options:

#### Option A: Use PostgreSQL (Recommended)
Install a plugin to support PostgreSQL:
1. Install **"PostgreSQL for WordPress (PG4WP)"** plugin
2. Or use **"WP-DBManager"** with PostgreSQL support

#### Option B: Use MySQL-Compatible Solution
Since Render's free tier only has PostgreSQL, consider:
- Upgrading to paid plan for MySQL
- Or use a different free host (InfinityFree, 000webhost) that offers MySQL

**For now**: The deployment will work, but WordPress might need configuration for PostgreSQL.

## Important Notes

### Free Tier Limitations:

1. **Service Sleeps After Inactivity**:
   - Free tier services sleep after 15 minutes of no traffic
   - First request after sleep takes 30-60 seconds (cold start)
   - Your site will be slow for first visitor after inactivity

2. **Database Limitations**:
   - PostgreSQL (not MySQL) - WordPress may need plugin
   - Database may have size limits
   - Sleeps after 90 days of inactivity

3. **File Persistence**:
   - Uploaded files might not persist between deployments
   - Consider using external storage (AWS S3, Cloudinary) for images

### Recommendation for Production:

For a school website, consider upgrading to **Starter Plan ($7/month)**:
- ✅ No sleep time (always available)
- ✅ Better performance
- ✅ Custom domain support
- ✅ More reliable for visitors
- ✅ MySQL database option

## Troubleshooting

### Build Fails:
- Check `Dockerfile` is in root directory
- Verify all files are committed to Git
- Check build logs in Render dashboard
- Ensure `wp-content/themes/highfield-primary` exists

### Database Connection Error:
- Verify environment variables are set correctly
- Check database is running (Render dashboard)
- WordPress might need PostgreSQL plugin

### Theme Not Showing:
- Verify theme files are copied correctly
- Check file permissions
- Activate theme in WordPress admin

### Images Not Loading:
- Re-upload images to Media Library
- Check image paths in template files
- Consider using external storage for persistence

### Site is Slow:
- Normal for free tier (sleeps after inactivity)
- First request after sleep is slow
- Consider upgrading to paid plan

## Next Steps After Deployment

1. ✅ Configure custom domain (if you have one)
2. ✅ Set up SSL (automatic on Render)
3. ✅ Configure backups (use plugin)
4. ✅ Test all pages and forms
5. ✅ Upload all images to Media Library
6. ✅ Update contact form email settings
7. ✅ Test contact form functionality

## Support Resources

- **Render Docs**: https://render.com/docs
- **Render Community**: https://community.render.com
- **Render Status**: https://status.render.com
- **WordPress Docs**: https://wordpress.org/support/

## Alternative: If Render Doesn't Work

If you encounter issues with Render's PostgreSQL, consider:

1. **InfinityFree** (MySQL support)
   - https://www.infinityfree.net
   - Free MySQL database
   - Easy WordPress installation

2. **000webhost** (MySQL support)
   - https://www.000webhost.com
   - Free MySQL database
   - Simple setup

Good luck with your deployment! 🚀
