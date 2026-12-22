# Database Implementation Guide - Coffee Shop System

## Overview

Dokumen ini menjelaskan implementasi database untuk sistem Coffee Shop yang dibangun menggunakan Laravel framework dengan MySQL/MariaDB sebagai database engine.

##  Architecture

### Database Engine
- **Primary**: MySQL 8.0+ / MariaDB 10.3+
- **Development**: SQLite (untuk testing)
- **Charset**: utf8mb4 with unicode collation
- **Engine**: InnoDB (untuk transaksi ACID)

### Laravel Integration
- **ORM**: Eloquent ORM
- **Migration System**: Laravel Migrations
- **Seeding**: Database Seeders
- **Factory**: Model Factories untuk testing

##  Database Structure

### Core Tables Summary

| Table | Purpose | Records Est. | Growth Rate |
|-------|---------|--------------|-------------|
| `users` | System users (admin, staff) | 10-50 | Low |
| `tables` | Restaurant tables with QR codes | 20-50 | Low |
| `categories` | Menu categories | 5-15 | Low |
| `menus` | Menu items | 50-200 | Medium |
| `menu_options` | Menu customization options | 100-500 | Medium |
| `orders` | Order headers | 1000+ | High |
| `order_items` | Order line items | 5000+ | High |
| `permissions` | System permissions | 20-30 | Low |
| `roles` | User roles | 5-10 | Low |
| `faqs` | FAQ content | 10-50 | Low |
| `footers` | Dynamic footer content | 5-10 | Low |

##  Implementation Details

### 1. Migration Strategy

#### Migration Order
```php
// Core structure
0001_01_01_000000_create_users_table.php
0001_01_01_000001_create_cache_table.php
0001_01_01_000002_create_jobs_table.php

// Business tables
2025_07_29_203513_create_tables_table.php
2025_07_29_203701_create_categories_table.php
2025_07_29_203738_create_menus_table.php
2025_07_29_203818_create_menu_options_table.php
2025_07_29_203838_create_orders_table.php
2025_07_29_203901_create_order_items_table.php

// Permission system
2025_08_11_182449_create_permission_tables.php

// Content management
2025_09_04_011048_create_footers_table.php
2025_09_06_232632_create_fa_q_s_table.php
```

#### Running Migrations
```bash
# Fresh migration (development)
php artisan migrate:fresh --seed

# Production migration
php artisan migrate --force

# Rollback if needed
php artisan migrate:rollback --step=5
```

### 2. Model Relationships

#### Category Model
```php
<?php
namespace App\Models;

class Category extends Model
{
    use HasUuid;
    
    protected $fillable = ['uuid', 'name', 'description'];
    
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}
```

#### Menu Model
```php
<?php
namespace App\Models;

class Menu extends Model
{
    use HasUuid;
    
    protected $fillable = [
        'uuid', 'name', 'description', 'price', 
        'image', 'available', 'category_id'
    ];
    
    protected $casts = [
        'available' => 'boolean',
        'price' => 'integer'
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function menuOptions()
    {
        return $this->hasMany(MenuOption::class);
    }
    
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
```

#### Order Model
```php
<?php
namespace App\Models;

class Order extends Model
{
    protected $fillable = [
        'table_id', 'customer_name', 'total_price', 'note'
    ];
    
    protected $casts = [
        'total_price' => 'integer'
    ];
    
    public function table()
    {
        return $this->belongsTo(Table::class);
    }
    
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function calculateTotal()
    {
        return $this->orderItems->sum(function ($item) {
            return $item->menu->price * $item->quantity;
        });
    }
}
```

### 3. Indexing Strategy

#### Primary Indexes
```sql
-- Auto-created primary keys
PRIMARY KEY (id) -- All tables

-- Unique constraints
UNIQUE KEY users_email_unique (email)
UNIQUE KEY tables_uuid_unique (uuid)
UNIQUE KEY tables_code_unique (code)
UNIQUE KEY categories_uuid_unique (uuid)
```

#### Foreign Key Indexes
```sql
-- Category relationships
KEY menus_category_id_foreign (category_id)

-- Menu relationships  
KEY menu_options_menu_id_foreign (menu_id)
KEY order_items_menu_id_foreign (menu_id)

-- Order relationships
KEY orders_table_id_foreign (table_id)
KEY order_items_order_id_foreign (order_id)
```

#### Performance Indexes
```sql
-- Frequently queried fields
KEY idx_menus_available (available)
KEY idx_tables_status (status)
KEY idx_order_items_status (status)
KEY idx_orders_created_at (created_at)
```

### 4. Data Seeding

#### Category Seeder
```php
<?php
namespace Database\Seeders;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Minuman Kopi', 'description' => 'Berbagai jenis minuman kopi'],
            ['name' => 'Minuman Non-Kopi', 'description' => 'Teh, jus, dan minuman lainnya'],
            ['name' => 'Makanan Ringan', 'description' => 'Snack dan appetizer'],
            ['name' => 'Makanan Berat', 'description' => 'Nasi, pasta, dan main course'],
            ['name' => 'Dessert', 'description' => 'Kue dan makanan penutup']
        ];

        foreach ($categories as $category) {
            Category::create([
                'uuid' => Str::uuid(),
                'name' => $category['name'],
                'description' => $category['description']
            ]);
        }
    }
}
```

#### Menu Seeder with Factory
```php
<?php
namespace Database\Seeders;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::all();
        
        foreach ($categories as $category) {
            Menu::factory()
                ->count(rand(5, 15))
                ->for($category)
                ->create();
        }
    }
}
```

### 5. Database Configuration

#### Laravel Database Config
```php
// config/database.php
'mysql' => [
    'driver' => 'mysql',
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'coffeshop'),
    'username' => env('DB_USERNAME', 'root'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
    'strict' => true,
    'engine' => 'InnoDB',
    'options' => [
        PDO::ATTR_STRINGIFY_FETCHES => false,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
],
```

#### Environment Configuration
```env
# .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coffeshop
DB_USERNAME=root
DB_PASSWORD=your_password
```

##  Security Implementation

### 1. Data Protection
- **Password Hashing**: bcrypt with cost factor 12
- **UUID Usage**: Public identifiers use UUID instead of auto-increment
- **SQL Injection Prevention**: Eloquent ORM with parameter binding
- **Input Validation**: Laravel Form Requests

### 2. Access Control
```php
// Permission-based access control
Gate::define('manage-orders', function ($user) {
    return $user->hasPermissionTo('manage-orders');
});

// Role-based middleware
Route::group(['middleware' => ['role:admin']], function () {
    Route::resource('categories', CategoryController::class);
});
```

### 3. Data Sanitization
```php
// Model mutators for data cleaning
public function setNameAttribute($value)
{
    $this->attributes['name'] = trim(strip_tags($value));
}

public function setPriceAttribute($value)
{
    $this->attributes['price'] = (int) round($value * 100); // Store in cents
}
```

## Performance Optimization

### 1. Query Optimization
```php
// Eager loading to prevent N+1 queries
$menus = Menu::with(['category', 'menuOptions'])->get();

// Specific column selection
$orders = Order::select('id', 'customer_name', 'total_price')
               ->where('created_at', '>=', today())
               ->get();

// Using indexes effectively
$availableMenus = Menu::where('available', true)
                     ->where('category_id', $categoryId)
                     ->get();
```

### 2. Caching Strategy
```php
// Cache frequently accessed data
$categories = Cache::remember('categories', 3600, function () {
    return Category::with('menus')->get();
});

// Cache user permissions
$permissions = Cache::remember("user.{$userId}.permissions", 1800, function () use ($user) {
    return $user->getAllPermissions();
});
```

### 3. Database Connection Optimization
```php
// config/database.php - Connection pooling
'options' => [
    PDO::ATTR_PERSISTENT => true,
    PDO::ATTR_TIMEOUT => 30,
    PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
],
```

##  Backup & Recovery

### 1. Backup Strategy
```bash
#!/bin/bash
# Daily backup script
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/coffeshop"
DB_NAME="coffeshop"

# Create backup
mysqldump -u root -p$DB_PASSWORD \
    --single-transaction \
    --routines \
    --triggers \
    $DB_NAME > $BACKUP_DIR/coffeshop_$DATE.sql

# Compress backup
gzip $BACKUP_DIR/coffeshop_$DATE.sql

# Keep only last 30 days
find $BACKUP_DIR -name "*.sql.gz" -mtime +30 -delete
```

### 2. Recovery Process
```bash
# Restore from backup
gunzip -c /backups/coffeshop/coffeshop_20250928_120000.sql.gz | \
mysql -u root -p coffeshop

# Verify data integrity
php artisan db:check-integrity
```

##  Testing

### 1. Database Testing Setup
```php
// phpunit.xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>

// TestCase.php
protected function setUp(): void
{
    parent::setUp();
    $this->artisan('migrate');
    $this->seed();
}
```

### 2. Model Testing
```php
// tests/Unit/MenuTest.php
public function test_menu_belongs_to_category()
{
    $category = Category::factory()->create();
    $menu = Menu::factory()->for($category)->create();
    
    $this->assertInstanceOf(Category::class, $menu->category);
    $this->assertEquals($category->id, $menu->category->id);
}
```

##  Deployment

### 1. Production Migration
```bash
# Pre-deployment checks
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force

# Seed essential data
php artisan db:seed --class=RolePermissionSeeder
```

### 2. Environment Setup
```bash
# Create production database
CREATE DATABASE coffeshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Create dedicated user
CREATE USER 'coffeshop_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON coffeshop.* TO 'coffeshop_user'@'localhost';
FLUSH PRIVILEGES;
```

##  Monitoring

### 1. Performance Monitoring
```sql
-- Check slow queries
SELECT query_time, lock_time, rows_sent, rows_examined, sql_text 
FROM mysql.slow_log 
WHERE start_time > DATE_SUB(NOW(), INTERVAL 1 DAY)
ORDER BY query_time DESC;

-- Monitor table sizes
SELECT table_name, 
       ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.tables 
WHERE table_schema = 'coffeshop'
ORDER BY (data_length + index_length) DESC;
```

### 2. Data Integrity Checks
```php
// Artisan command for data validation
php artisan make:command CheckDataIntegrity

// Implementation
public function handle()
{
    // Check orphaned records
    $orphanedItems = OrderItem::whereDoesntHave('order')->count();
    
    // Check price consistency
    $inconsistentOrders = Order::whereRaw('total_price != (
        SELECT SUM(m.price * oi.quantity) 
        FROM order_items oi 
        JOIN menus m ON oi.menu_id = m.id 
        WHERE oi.order_id = orders.id
    )')->count();
    
    $this->info("Found {$orphanedItems} orphaned items");
    $this->info("Found {$inconsistentOrders} orders with price inconsistency");
}
```

##  Maintenance

### 1. Regular Maintenance Tasks
```bash
# Weekly maintenance script
#!/bin/bash

# Optimize tables
php artisan db:optimize-tables

# Clear old sessions
php artisan session:gc

# Update statistics
php artisan db:update-stats

# Archive old data
php artisan db:archive-old-orders
```

### 2. Data Archiving
```php
// Archive orders older than 1 year
public function archiveOldOrders()
{
    $cutoffDate = now()->subYear();
    
    // Move to archive tables
    DB::transaction(function () use ($cutoffDate) {
        $oldOrders = Order::where('created_at', '<', $cutoffDate)->get();
        
        foreach ($oldOrders as $order) {
            // Archive order and items
            ArchiveOrder::create($order->toArray());
            
            foreach ($order->orderItems as $item) {
                ArchiveOrderItem::create($item->toArray());
            }
            
            // Delete original
            $order->delete();
        }
    });
}
```

---

**Document Version**: 1.0  
**Last Updated**: September 28, 2025  
**Database Schema Version**: Laravel 11.x  
**Maintainer**: Database Team