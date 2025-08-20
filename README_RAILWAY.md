# 🚌 Bus Reservation System - Railway Deployment

A modern bus seat reservation system with multi-language support (Arabic/English) built with PHP and MySQL.

## 🚀 Quick Deploy to Railway

[![Deploy on Railway](https://railway.app/button.svg)](https://railway.app/template/new)

### One-Click Deployment Steps:

1. **Fork this repository** to your GitHub account
2. **Visit [Railway.app](https://railway.app)** and sign up with GitHub
3. **Click "New Project"** → **"Deploy from GitHub repo"**
4. **Select this repository** from your GitHub repos
5. **Add MySQL database**: Click "+ New" → "Database" → "MySQL"
6. **Import database**: Use Railway's phpMyAdmin or import `database.sql`
7. **Your app is live!** Railway provides a public URL automatically

## 🔧 Configuration

### Environment Variables (Auto-configured by Railway)
- `MYSQLHOST` - Database host
- `MYSQLDATABASE` - Database name
- `MYSQLUSER` - Database username
- `MYSQLPASSWORD` - Database password
- `MYSQLPORT` - Database port

### Default Admin Login
- **Username**: `admin`
- **Password**: `admin123`

## 📁 Project Structure

```
├── api/                 # REST API endpoints
├── assets/             # CSS and static files
├── auth/               # Authentication logic
├── config/             # Database configurations
├── lang/               # Language files (AR/EN)
├── reserve/            # Bus reservation interface
├── database.sql        # Database schema
├── railway.json        # Railway deployment config
├── nixpacks.toml      # Build configuration
└── .htaccess          # URL rewriting rules
```

## ✨ Features

- 🌐 **Multi-language Support** - Arabic (RTL) and English (LTR)
- 🎫 **Seat Reservation** - Interactive seat selection
- 👨‍💼 **Admin Panel** - Bus and reservation management
- 📱 **Responsive Design** - Works on all devices
- 🔐 **Authentication** - Secure login system
- 🚌 **Bus Management** - Add, edit, and manage buses
- 📊 **Reservation Tracking** - View and manage bookings

## 🛠️ Local Development

```bash
# Clone the repository
git clone <your-repo-url>
cd bus-reservation-system

# Start PHP development server
php -S localhost:3000

# Visit http://localhost:3000
```

## 🗄️ Database Setup

1. **Automatic (Railway)**: Database is auto-configured
2. **Manual**: Import `database.sql` to your MySQL database

### Database Schema
- `users` - Admin users
- `buses` - Bus information
- `reservations` - Booking records

## 🌍 Multi-Language Support

- **Arabic**: Right-to-left layout with Arabic translations
- **English**: Left-to-right layout with English translations
- **Language Switcher**: Toggle between languages instantly

## 🔗 API Endpoints

- `GET /api/bus` - List all buses
- `POST /api/bus` - Create new bus
- `POST /api/bus/:id/reserve` - Reserve seats

## 📱 Pages

- `/` - Admin dashboard
- `/login.php` - Admin login
- `/reserve/bus/:id` - Bus reservation interface

## 🚀 Deployment Options

### Railway.app (Recommended)
- ✅ Free tier available
- ✅ Automatic deployments
- ✅ Built-in MySQL database
- ✅ Custom domains
- ✅ Environment variables

### Alternative Platforms
- **Heroku** - Classic PaaS
- **Render** - Modern hosting
- **DigitalOcean** - VPS hosting
- **Traditional Hosting** - cPanel/shared hosting

## 🔧 Troubleshooting

### Common Issues

**Database Connection Error**
- Check Railway database service is running
- Verify environment variables are set
- Check database credentials

**404 Errors**
- Ensure `.htaccess` is uploaded
- Check URL rewriting is enabled
- Verify file permissions

**Language Issues**
- Check `lang/` folder is uploaded
- Verify language files exist
- Clear browser cache

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## 📞 Support

For issues and questions:
- Check the troubleshooting section
- Review Railway.app documentation
- Open an issue on GitHub

---

**Built with ❤️ for efficient bus reservation management**