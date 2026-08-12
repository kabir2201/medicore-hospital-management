# MediCore — Render Deploy Files

Ye files apne Laravel project (`laravel13-hospital-MediCore/laravel13/`) ke **root** mein copy karo,
phir GitHub pe push kar do. Folder structure aisi honi chahiye:

```
laravel13/
├── app/
├── ... (existing Laravel files)
├── Dockerfile              <- yahan copy karo
├── .dockerignore           <- yahan copy karo
├── conf/
│   └── nginx/
│       └── nginx-site.conf <- yahan copy karo
└── scripts/
    └── 00-laravel-deploy.sh <- yahan copy karo
```

## 1. Ek chhoti si code change zaroori hai

`app/Providers/AppServiceProvider.php` ke `boot()` method mein ye add karo,
taake Render ke HTTPS ke peeche assets/links sahi generate hon:

```php
use Illuminate\Support\Facades\URL;

public function boot(): void
{
    if (config('app.env') === 'production') {
        URL::forceScheme('https');
    }
}
```

## 2. GitHub pe push karo

```bash
git add Dockerfile .dockerignore conf scripts app/Providers/AppServiceProvider.php
git commit -m "Add Docker deployment config for Render"
git push
```

## 3. Render pe Database banao

- Render dashboard → **New → PostgreSQL** → Free plan
- "Internal Database URL" copy kar lo

## 4. Render pe Web Service banao

- **New → Web Service** → apna GitHub repo select karo
- Runtime: **Docker** (Dockerfile auto-detect ho jayega)
- Plan: **Free**

## 5. Environment Variables (Render dashboard → Environment)

| Key | Value |
|---|---|
| `APP_KEY` | local mein `php artisan key:generate --show` chala kar output paste karo |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `DB_CONNECTION` | `pgsql` |
| `DATABASE_URL` | Render database ka Internal Database URL |

> Note: tumhara local dev MySQL (`hospitalemail.sql`) use kar raha tha, lekin Render ka free
> database Postgres hai. Koi masla nahi — migrations (`database/migrations/`) fresh schema
> Postgres pe bana denge, purana `.sql` dump import karne ki zaroorat nahi. Demo data ke liye
> agar chaho to `php artisan db:seed` chala sakte ho (deploy script mein already nahi hai,
> chahiye to `scripts/00-laravel-deploy.sh` mein `migrate --force` ke baad add kar dena).

## 6. Deploy

Save karte hi Render build shuru kar dega. Build khatam hone ke baad `scripts/00-laravel-deploy.sh`
apne aap chalega — migrations, config cache, storage link sab ho jayega. Phir `*.onrender.com`
link khol kar app test karo.

**Yaad rahe:** free tier 15 min inactivity ke baad sleep ho jati hai, agli request pe ~30-60 sec
lagta hai wake hone mein — demo/portfolio ke liye normal hai.
