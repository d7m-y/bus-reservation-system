# 🚂 Railway.app Deployment Guide - Bus Reservation System

This guide will walk you through deploying your Bus Reservation System to Railway.app in just a few minutes.

## 📋 Prerequisites

- ✅ GitHub account
- ✅ Railway.app account (free)
- ✅ Your Bus Reservation System code

## 🚀 Step-by-Step Deployment

### Step 1: Prepare Your GitHub Repository

1. **Create a new repository** on GitHub:
   - Go to [github.com](https://github.com)
   - Click "New repository"
   - Name it: `bus-reservation-system`
   - Make it public or private
   - Click "Create repository"

2. **Upload your code** to GitHub:
   ```bash
   # Initialize git in your project folder
   git init
   
   # Add all files
   git add .
   
   # Commit your code
   git commit -m "Initial commit - Bus Reservation System"
   
   # Add your GitHub repository as origin
   git remote add origin https://github.com/YOUR_USERNAME/bus-reservation-system.git
   
   # Push to GitHub
   git push -u origin main
   ```

### Step 2: Sign Up for Railway.app

1. **Visit [Railway.app](https://railway.app)**
2. **Click "Login"** in the top right
3. **Sign up with GitHub** (recommended for easy integration)
4. **Authorize Railway** to access your GitHub repositories

### Step 3: Deploy Your Application

1. **Create a new project**:
   - Click "New Project" on your Railway dashboard
   - Select "Deploy from GitHub repo"
   - Choose your `bus-reservation-system` repository
   - Click "Deploy Now"

2. **Railway will automatically**:
   - ✅ Detect it's a PHP project
   - ✅ Use the `railway.json` configuration
   - ✅ Install PHP 8.2 and required extensions
   - ✅ Start your application

### Step 4: Add MySQL Database

1. **Add database service**:
   - In your Railway project dashboard
   - Click "+ New" button
   - Select "Database"
   - Choose "MySQL"
   - Click "Add MySQL"

2. **Railway will automatically**:
   - ✅ Create a MySQL database
   - ✅ Set up environment variables
   - ✅ Connect your app to the database

### Step 5: Import Database Schema

1. **Access phpMyAdmin**:
   - Click on your MySQL service in Railway
   - Go to "Data" tab
   - Click "Open phpMyAdmin" (or use the connection details)

2. **Import your database**:
   - In phpMyAdmin, select your database
   - Click "Import" tab
   - Choose your `database.sql` file
   - Click "Go"

### Step 6: Configure Your Application

1. **Check environment variables**:
   - Go to your app service in Railway
   - Click "Variables" tab
   - Verify these are set automatically:
     - `MYSQLHOST`
     - `MYSQLDATABASE`
     - `MYSQLUSER`
     - `MYSQLPASSWORD`
     - `MYSQLPORT`

2. **Your app automatically detects Railway** and uses the correct database configuration!

### Step 7: Access Your Live Application

1. **Get your public URL**:
   - In your Railway project
   - Click on your app service
   - Go to "Settings" tab
   - Click "Generate Domain" if not already generated
   - Your app will be available at: `https://your-app-name.up.railway.app`

2. **Test your application**:
   - Visit your Railway URL
   - Login with: `admin` / `admin123`
   - Test bus reservation: `your-url/reserve/bus/1`
   - Test API: `your-url/api/bus`

## 🎉 Congratulations!

Your Bus Reservation System is now live on Railway.app!

## 🔧 Post-Deployment Configuration

### Custom Domain (Optional)
1. Go to your app service → Settings
2. Click "Custom Domain"
3. Add your domain name
4. Update your DNS records as instructed

### Environment Variables
If you need to add custom environment variables:
1. Go to your app service → Variables
2. Click "+ New Variable"
3. Add your key-value pairs

### Monitoring and Logs
- **View logs**: Click on your service → "Deployments" → Click on a deployment
- **Monitor usage**: Railway dashboard shows CPU, memory, and network usage
- **Alerts**: Set up notifications for downtime or errors

## 🛠️ Troubleshooting

### Common Issues and Solutions

**❌ Build Failed**
- Check your `railway.json` and `nixpacks.toml` files
- Ensure all required files are in your GitHub repository
- Check Railway build logs for specific errors

**❌ Database Connection Error**
- Verify MySQL service is running in Railway
- Check that environment variables are set correctly
- Ensure `database.sql` was imported successfully

**❌ 404 Errors**
- Verify `.htaccess` file is in your repository
- Check that all PHP files are uploaded
- Ensure Railway is serving from the correct directory

**❌ Application Not Starting**
- Check Railway deployment logs
- Verify PHP syntax in your files
- Ensure the start command is correct in `railway.json`

### Getting Help

1. **Railway Documentation**: [docs.railway.app](https://docs.railway.app)
2. **Railway Discord**: Join their community for support
3. **GitHub Issues**: Check your repository for any issues
4. **Railway Logs**: Always check deployment and runtime logs first

## 🔄 Automatic Deployments

Railway automatically deploys when you push to GitHub:

```bash
# Make changes to your code
git add .
git commit -m "Update feature"
git push

# Railway automatically deploys your changes!
```

## 💰 Pricing

- **Hobby Plan**: $5/month for both app and database
- **Free Trial**: $5 credit to get started
- **Usage-based**: Pay only for what you use

## 🎯 Next Steps

1. **Customize your domain**: Add a custom domain name
2. **Set up monitoring**: Configure alerts and monitoring
3. **Scale your app**: Railway automatically scales based on traffic
4. **Add features**: Continue developing with automatic deployments
5. **Backup database**: Set up regular database backups

## 📞 Support

If you encounter any issues:
1. Check this troubleshooting guide
2. Review Railway documentation
3. Check Railway community Discord
4. Contact Railway support

---

**🎉 Your Bus Reservation System is now live and accessible worldwide!**

**Features Available:**
- ✅ Multi-language support (Arabic/English)
- ✅ Bus seat reservation
- ✅ Admin management panel
- ✅ Responsive design
- ✅ REST API endpoints
- ✅ Automatic deployments
- ✅ Scalable hosting

**Railway Benefits:**
- 🚀 Fast deployment (under 5 minutes)
- 🔄 Automatic deployments from GitHub
- 📊 Built-in monitoring and logs
- 🌍 Global CDN and fast loading
- 💾 Managed MySQL database
- 🔒 HTTPS by default
- 📈 Auto-scaling based on traffic