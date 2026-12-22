# Coffee Shop Order System

<d## Fitur Utama

### **QR Code Ordering**align="center">

- **Alpine.js** - Reactive components
- **Font Awesome** - Icon library
- **Vite** - Asset bundlingicense](https://img.shields.io/badge/license-MIT-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-3.0+-38B2AC?logo=tailwind-css)

**Sistem pemesanan modern untuk coffee shop dengan QR Code ordering dan real-time management**

[Demo](#demo) • [Features](#fitur-utama) • [Installation](#instalasi) • [Usage](#penggunaan) • [API](#api-documentation) • [Contributing](#kontribusi)

</div>

---

## Deskripsi

Coffee Shop Order System adalah aplikasi web modern yang dibangun dengan Laravel 12 untuk mengotomatisasi proses pemesanan di coffee shop. Sistem ini mendukung ordering tanpa kontak melalui QR Code, manajemen pesanan real-time, dan role-based access control untuk staff yang berbeda.

### **Problem yang Diselesaikan:**
- Antrian panjang saat jam sibuk
- Kesalahan pencatatan pesanan manual
- Koordinasi yang tidak efisien antara kitchen dan bar
- Kesulitan tracking status pesanan
- Laporan penjualan yang tidak real-time

---

## ✨ Fitur Utama

### � **QR Code Ordering**
- **Contactless Menu Access** - Customer scan QR code di meja untuk akses menu
- **Session-based Cart** - Keranjang belanja tanpa registrasi akun
- **Table Assignment** - Otomatis assign pesanan ke meja berdasarkan QR code
- **Real-time Updates** - Cart updates menggunakan Alpine.js tanpa page refresh

### **Multi-Role Dashboard**

#### **Guest Customer**
- Browse menu dengan kategori filter dan search
- Add to cart dengan opsi menu (size, sugar level, ice level)  
- Mobile-optimized ordering experience
- Order tracking dan status updates

#### **Kitchen Staff**
- Dashboard khusus untuk food items
- Real-time order notifications
- Update status pesanan per item (pending → processing → done)
- Queue management dengan prioritas

#### **Bar Staff** 
- Dashboard terpisah untuk beverage items
- Manajemen pesanan minuman dengan opsi khusus
- Quick action untuk update status minuman
- Tracking performa bar operations

#### **Admin**
- Comprehensive dashboard dengan analytics
- CRUD menu items dengan image upload
- Category management dan menu options
- Table management dengan kode QR unik
- Sales reporting dengan export functionality

#### **Super Admin**
- User management dengan role assignment
- Granular permission controls
- System configuration dan settings
- Content management (FAQ, Footer)

---

## Technology Stack

### **Backend**
- ![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel) **Laravel 12** - PHP Framework
- ![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php) **PHP 8.1+** - Server-side language
- ![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?logo=mysql) **MySQL 8.0+** - Primary database
- **Spatie Laravel Permission** - Role & permission management
- **Factory & Seeder** - Database population

### **Frontend** 
- **Blade Templates** - Server-side rendering
- ![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-3.0+-38B2AC?logo=tailwind-css) **Tailwind CSS** - Utility-first styling
- ⚡ **Alpine.js** - Reactive components
- � **Font Awesome** - Icon library
- 🚀 **Vite** - Asset bundling

### **Development Tools**
- ![Docker](https://img.shields.io/badge/Docker-Sail-2496ED?logo=docker) **Laravel Sail** - Development environment
- **PHPUnit** - Testing framework  
- **Laravel Factories** - Test data generation
- **Composer** - Dependency management

---

## Instalasi

### **Prerequisites**
- PHP 8.1 atau lebih tinggi
- Composer
- MySQL 8.0+ atau PostgreSQL 13+
- Node.js 16+ (untuk asset compilation)

### **Quick Start dengan Laravel Sail**

```bash
# 1. Clone repository
git clone https://github.com/adomurtado/CoffeShop.git
cd CoffeShop

# 2. Install dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Start with Sail
./vendor/bin/sail up -d

# 5. Database setup
./vendor/bin/sail artisan migrate --seed

# 6. Generate storage link
./vendor/bin/sail artisan storage:link

# 7. Build assets
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

### **Manual Installation**

```bash
# 1. Clone dan setup
git clone https://github.com/adomurtado/CoffeShop.git
cd CoffeShop
composer install

# 2. Environment configuration
cp .env.example .env
# Edit .env sesuai database configuration

# 3. Application setup
php artisan key:generate
php artisan migrate --seed
php artisan storage:link

# 4. Asset compilation
npm install && npm run build

# 5. Start development server
php artisan serve
```

---

## Role & Permissions

| Role | Permissions | Dashboard Access |
|------|-------------|------------------|
| **Guest** | Order placement via QR code | Customer ordering interface |
| **Kitchen** | `kitchen.serve`, view food orders | `/kitchen/orders` |
| **Bar** | `bar.serve`, view beverage orders | `/kitchen/bar` |  
| **Admin** | Products, tables, orders, reports | `/admin/dashboard` |
| **Super Admin** | Full system access + user management | All admin features + `/admin/users` |

---

## Penggunaan

### **Customer Flow**
1. **Scan QR Code** di meja → Redirect ke menu
2. **Browse Menu** → Filter berdasarkan kategori
3. **Add to Cart** → Pilih quantity dan opsi menu
4. **Checkout** → Input nama customer dan konfirmasi
5. **Order Tracking** → Monitor status pesanan real-time

### **Kitchen/Bar Flow**  
1. **Login** dengan role kitchen/bar
2. **View Orders** → Lihat pesanan sesuai kategori
3. **Update Status** → Processing → Done per item
4. **Queue Management** → Prioritas berdasarkan waktu order

### **Admin Flow**
1. **Dashboard** → Overview statistik dan analytics
2. **Menu Management** → CRUD menu dengan image upload
3. **Order Monitoring** → Real-time order tracking
4. **Reports** → Generate laporan dengan date filter

---

## Database Schema

### **Core Tables**
- `users` - Authentication dengan roles
- `orders` - Master order data  
- `order_items` - Detail items dengan options (JSON)
- `menus` - Menu items dengan UUID
- `menu_options` - Dynamic menu options
- `categories` - Menu categorization
- `tables` - QR code table management

### **Key Relationships**
```php
Order -> hasMany(OrderItem) -> belongsTo(Menu)
Menu -> belongsTo(Category) -> hasMany(MenuOption)  
Order -> belongsTo(Table)
User -> hasRoles() -> hasPermissions()
```

---

## Screenshots

### Customer Interface
| Menu Browsing | Shopping Cart | Order Confirmation |
|:-------------:|:-------------:|:------------------:|
| ![Menu](docs/screenshots/menu.png) | ![Cart](docs/screenshots/cart.png) | ![Order](docs/screenshots/order.png) |

### Bar & Kitchen Interface
| Bar Orders | Kitchen Orders|
|:-------------:|:-------------:|
| ![Bar](docs/screenshots/bar-orders.png) | ![Kitchen](docs/screenshots/kitchen-orders.png) |

### Admin Dashboard  
| Overview | Menu Management | Reports |
|:--------:|:---------------:|:-------:|
| ![Dashboard](docs/screenshots/admin-dashboard.png) | ![Menu CRUD](docs/screenshots/admin-menu.png) | ![Reports](docs/screenshots/reports.png) |

---

## Testing

```bash
# Run all tests
./vendor/bin/sail artisan test

# Run specific test suite  
./vendor/bin/sail artisan test --testsuite=Feature

# Test with coverage
./vendor/bin/sail artisan test --coverage
```

---

## Performance

- **Page Load Time**: < 2 seconds
- **API Response**: < 1 second  
- **Concurrent Users**: 50+ supported
- **Daily Orders**: 500+ capacity
- **Database**: Optimized queries dengan indexing

---

## Configuration

### **Environment Variables**
```env
# Database
DB_CONNECTION=
DB_HOST=127.0.0.1
DB_PORT=
DB_DATABASE=
DB_USERNAME=root
DB_PASSWORD=

# Storage
FILESYSTEM_DISK=local

# Session
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Cache (optional)
CACHE_DRIVER=file
```

### **File Upload Settings**
- **Max Size**: 5MB per image
- **Allowed Types**: JPEG, PNG, WebP
- **Storage**: `storage/app/public/menu/`

---

## Deployment

### **Production Setup**
```bash
# Optimization
php artisan config:cache
php artisan route:cache  
php artisan view:cache

# Asset compilation
npm run build

# File permissions
chmod -R 755 storage bootstrap/cache
```

### **Server Requirements**
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PHP Extensions**: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML
- **Memory**: 1GB minimum, 2GB recommended
- **Storage**: 10GB+ for images and logs

---

## API Documentation

### **Cart Management**
```http
POST /cart/add
Content-Type: application/json

{
  "menu_id": "uuid",
  "quantity": 2,
  "options": {
    "size": "large",
    "sugar_level": "medium"
  }
}
```

### **Order Status**
```http
PATCH /kitchen/orders/{order}/serve
Authorization: Bearer {token}

{
  "item_id": 123,
  "status": "done"
}
```

---

## Kontribusi

Kami menyambut kontribusi dari komunitas! 

### **Getting Started**
1. Fork repository ini
2. Buat feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)  
5. Buat Pull Request

### **Contribution Guidelines**
- Follow PSR-12 coding standards
- Write tests untuk new features
- Update documentation
- Ensure CI/CD passes

---

## Support & Contact

- **Issues**: [GitHub Issues](https://github.com/adomurtado/CoffeShop/issues)
- **Discussions**: [GitHub Discussions](https://github.com/adomurtado/CoffeShop/discussions)
- **Email**: [adomurtado1@gmail.com](mailto:adomurtado1@gmail.com)

---

## License

Project ini dilisensikan under [MIT License](LICENSE).

---

## Acknowledgments

- [Laravel Framework](https://laravel.com) - Excellent PHP framework
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Alpine.js](https://alpinejs.dev) - Lightweight JavaScript framework
- [Spatie](https://spatie.be) - Amazing Laravel packages

---

<div align="center">

**Jika project ini membantu, berikan star di GitHub!**

Made with love by [adomurtado](https://github.com/adomurtado)
**Our Motto: "JMM" - Just Make Money**
</div>
