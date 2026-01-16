# 🚂 Railway Deployment Guide for SBLMS

Complete step-by-step guide to deploy your School-Based Library Management System to Railway.

## 📋 Prerequisites

- GitHub account
- Railway account (sign up at https://railway.app)
- Git installed on your computer

---

## 🚀 Step 1: Prepare Your Repository

### 1.1 Initialize Git (if not already done)

Open PowerShell in your project directory and run:

```powershell
cd "c:\Users\Jenny Heart\Downloads\SBLMS_Capstone-master\SBLMS_Capstone-master"
git init
```

### 1.2 Create GitHub Repository

1. Go to https://github.com/new
2. Create a new repository named `sblms-library-system`
3. **DO NOT** initialize with README (your project already has one)
4. Click "Create repository"

### 1.3 Push Your Code to GitHub

```powershell
git add .
git commit -m "Initial commit - SBLMS ready for Railway deployment"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/sblms-library-system.git
git push -u origin main
```

Replace `YOUR_USERNAME` with your actual GitHub username.

---

## 🎯 Step 2: Set Up Railway Project

### 2.1 Create Railway Account

1. Visit https://railway.app
2. Click "Login" and sign in with GitHub
3. Authorize Railway to access your GitHub account

### 2.2 Create New Project

1. Click "New Project" button
2. Select "Deploy from GitHub repo"
3. Choose your `sblms-library-system` repository
4. Railway will automatically detect it's a PHP/Laravel project

### 2.3 Add PostgreSQL Database

1. In your Railway project dashboard, click "+ New"
2. Select "Database" → "Add PostgreSQL"
3. Railway will automatically create a PostgreSQL database
4. The database credentials will be auto-injected as environment variables

---

## ⚙️ Step 3: Configure Environment Variables

### 3.1 Access Variables Settings

1. Click on your web service (not the database)
2. Go to "Variables" tab
3. Click "RAW Editor" for easier bulk editing

### 3.2 Add Required Variables

Copy and paste these variables (Railway will auto-fill database variables):

```env
APP_NAME=SBLMS - School Library Management System
APP_ENV=production
APP_DEBUG=false
APP_TIMEZONE=UTC
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

DB_CONNECTION=pgsql

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@example.com
```

### 3.3 Generate APP_KEY

**IMPORTANT:** You need to generate a unique APP_KEY

**Option A - Generate Locally:**
```powershell
php artisan key:generate --show
```
Copy the output (e.g., `base64:xxxxx...`) and add it as `APP_KEY` in Railway.

**Option B - Generate Online:**
1. Visit https://generate-random.org/laravel-key-generator
2. Copy the generated key
3. Add it as `APP_KEY` in Railway

### 3.4 Set APP_URL

1. After first deployment, Railway will give you a URL like `https://your-app.up.railway.app`
2. Add this as `APP_URL` variable
3. Redeploy if needed

---

## 🔧 Step 4: Configure Database Connection

Railway automatically provides these variables from PostgreSQL service:
- `PGHOST`
- `PGPORT`
- `PGDATABASE`
- `PGUSER`
- `PGPASSWORD`

**Verify these are present** in your Variables tab. If not, click "Add Reference" and select your PostgreSQL database.

---

## 🎨 Step 5: Deploy!

### 5.1 Trigger Deployment

1. Railway automatically deploys when you push to GitHub
2. Or click "Deploy" button in Railway dashboard
3. Watch the build logs in real-time

### 5.2 Monitor Build Process

The deployment will:
1. ✅ Install PHP 8.2 and dependencies
2. ✅ Install Composer packages
3. ✅ Install Node.js and npm packages
4. ✅ Build frontend assets with Vite
5. ✅ Run database migrations
6. ✅ Cache configurations
7. ✅ Start the application

### 5.3 Check Deployment Status

- **Building**: Yellow indicator - deployment in progress
- **Success**: Green indicator - app is live!
- **Failed**: Red indicator - check logs for errors

---

## 🌐 Step 6: Access Your Application

### 6.1 Get Your URL

1. In Railway dashboard, click on your web service
2. Go to "Settings" tab
3. Find "Domains" section
4. Click "Generate Domain"
5. Railway will provide a URL like: `https://sblms-production.up.railway.app`

### 6.2 Visit Your Site

1. Click the generated URL
2. Your SBLMS application should be live! 🎉

---

## 🔐 Step 7: Seed Initial Data (Optional)

If you need to seed the database with initial data:

### 7.1 Access Railway CLI

Install Railway CLI:
```powershell
npm i -g @railway/cli
```

### 7.2 Login and Link Project

```powershell
railway login
railway link
```

### 7.3 Run Seeders

```powershell
railway run php artisan db:seed
```

Or run specific seeder:
```powershell
railway run php artisan db:seed --class=UserSeeder
```

---

## 🐛 Troubleshooting

### Issue: "500 Internal Server Error"

**Solution:**
1. Check Railway logs: Click "View Logs" in dashboard
2. Verify `APP_KEY` is set correctly
3. Check database connection variables are present
4. Ensure migrations ran successfully

### Issue: "Mix Manifest Not Found"

**Solution:**
1. Verify `npm run build` completed successfully in logs
2. Check `public/build` directory exists
3. Redeploy: `git commit --allow-empty -m "Trigger rebuild" && git push`

### Issue: "Database Connection Failed"

**Solution:**
1. Verify PostgreSQL service is running
2. Check database reference variables are linked
3. Ensure `DB_CONNECTION=pgsql` is set

### Issue: "Assets Not Loading (CSS/JS)"

**Solution:**
1. Update `APP_URL` to your Railway domain
2. Run: `railway run php artisan config:clear`
3. Check `vite.config.js` has correct settings

### Issue: "Permission Denied on Storage"

**Solution:**
Railway handles this automatically, but if issues persist:
```powershell
railway run php artisan storage:link
```

---

## 🔄 Updating Your Application

### Push Updates to Production

```powershell
git add .
git commit -m "Your update message"
git push origin main
```

Railway will automatically detect the push and redeploy! 🚀

### Manual Redeploy

In Railway dashboard:
1. Click your web service
2. Click "Deploy" → "Redeploy"

---

## 📊 Monitoring & Maintenance

### View Logs

1. Railway Dashboard → Your Service
2. Click "View Logs"
3. Real-time logs will appear

### Database Management

**Option A - Railway CLI:**
```powershell
railway connect postgres
```

**Option B - External Tool:**
1. Get database credentials from Variables tab
2. Use tools like TablePlus, DBeaver, or pgAdmin
3. Connect using the provided credentials

### Metrics

Railway provides:
- CPU usage
- Memory usage
- Network traffic
- Deployment history

Access via "Metrics" tab in your service.

---

## 💰 Cost & Limits

### Free Tier Includes:
- ✅ $5 free credit per month
- ✅ 500 hours of usage
- ✅ 512MB RAM per service
- ✅ 1GB disk space
- ✅ Unlimited projects

### When You Exceed Free Tier:
- Add payment method to continue
- Pay only for what you use
- Approximately $5-10/month for small apps

---

## 🎓 Default Login Credentials

After deployment, you may need to create an admin user. Run:

```powershell
railway run php artisan tinker
```

Then create user:
```php
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@sblms.com';
$user->password = bcrypt('password123');
$user->save();
```

**⚠️ IMPORTANT:** Change these credentials immediately after first login!

---

## 📞 Support & Resources

- **Railway Docs**: https://docs.railway.app
- **Laravel Docs**: https://laravel.com/docs
- **Railway Discord**: https://discord.gg/railway
- **GitHub Issues**: Create issues in your repository

---

## ✅ Deployment Checklist

Before going live, verify:

- [ ] APP_KEY is generated and set
- [ ] APP_URL matches your Railway domain
- [ ] Database migrations completed successfully
- [ ] Frontend assets built and loading
- [ ] Storage link created
- [ ] Default admin user created
- [ ] APP_DEBUG is set to `false`
- [ ] APP_ENV is set to `production`
- [ ] All features tested on production URL
- [ ] Backup strategy planned

---

## 🎉 Success!

Your SBLMS application is now live on Railway! 

**Your deployment includes:**
- ✅ Laravel 12 application
- ✅ PostgreSQL database
- ✅ Automatic HTTPS
- ✅ Auto-deployments from GitHub
- ✅ Built-in monitoring
- ✅ Scalable infrastructure

**Next Steps:**
1. Share your Railway URL with users
2. Set up regular database backups
3. Monitor application performance
4. Plan for scaling as usage grows

---

*Need help? Check Railway logs first, then consult Laravel documentation.*
