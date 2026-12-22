# Entity Relationship Diagram (ERD) - Coffee Shop System

## Database Schema Overview

Sistem Coffee Shop menggunakan 12 tabel utama yang saling berhubungan untuk mengelola proses pemesanan, menu, meja, pengguna, dan konfigurasi aplikasi.

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS {
        id bigint PK
        name varchar
        email varchar UK
        email_verified_at timestamp
        password varchar
        is_active boolean
        remember_token varchar
        created_at timestamp
        updated_at timestamp
    }
    
    TABLES {
        id bigint PK
        uuid varchar UK
        name varchar
        code varchar UK
        status enum
        created_at timestamp
        updated_at timestamp
    }
    
    CATEGORIES {
        id bigint PK
        uuid varchar UK
        name varchar
        description text
        created_at timestamp
        updated_at timestamp
    }
    
    MENUS {
        id bigint PK
        uuid varchar UK
        name varchar
        description text
        price integer
        image varchar
        available boolean
        category_id bigint FK
        created_at timestamp
        updated_at timestamp
    }
    
    MENU_OPTIONS {
        id bigint PK
        menu_id bigint FK
        name varchar
        extra_price integer
        created_at timestamp
        updated_at timestamp
    }
    
    ORDERS {
        id bigint PK
        table_id bigint FK
        customer_name varchar
        total_price integer
        note text
        created_at timestamp
        updated_at timestamp
    }
    
    ORDER_ITEMS {
        id bigint PK
        order_id bigint FK
        menu_id bigint FK
        quantity integer
        status enum
        options json
        created_at timestamp
        updated_at timestamp
    }
    
    PERMISSIONS {
        id bigint PK
        name varchar
        guard_name varchar
        created_at timestamp
        updated_at timestamp
    }
    
    ROLES {
        id bigint PK
        name varchar
        guard_name varchar
        created_at timestamp
        updated_at timestamp
    }
    
    MODEL_HAS_PERMISSIONS {
        permission_id bigint FK
        model_type varchar
        model_id bigint
    }
    
    MODEL_HAS_ROLES {
        role_id bigint FK
        model_type varchar
        model_id bigint
    }
    
    ROLE_HAS_PERMISSIONS {
        permission_id bigint FK
        role_id bigint FK
    }
    
    FOOTERS {
        id bigint PK
        key_name varchar UK
        value text
        created_at timestamp
        updated_at timestamp
    }
    
    FAQS {
        id bigint PK
        question varchar
        answer text
        category varchar
        created_at timestamp
        updated_at timestamp
    }
    
    PASSWORD_RESET_TOKENS {
        email varchar PK
        token varchar
        created_at timestamp
    }
    
    SESSIONS {
        id varchar PK
        user_id bigint FK
        ip_address varchar
        user_agent text
        payload longtext
        last_activity integer
    }

    %% Relationships
    CATEGORIES ||--o{ MENUS : "has many"
    MENUS ||--o{ MENU_OPTIONS : "has many"
    TABLES ||--o{ ORDERS : "has many"
    ORDERS ||--o{ ORDER_ITEMS : "has many"
    MENUS ||--o{ ORDER_ITEMS : "belongs to"
    USERS ||--o{ SESSIONS : "has many"
    USERS ||--o{ MODEL_HAS_PERMISSIONS : "has permissions"
    USERS ||--o{ MODEL_HAS_ROLES : "has roles"
    PERMISSIONS ||--o{ MODEL_HAS_PERMISSIONS : "granted to models"
    ROLES ||--o{ MODEL_HAS_ROLES : "assigned to models"
    PERMISSIONS ||--o{ ROLE_HAS_PERMISSIONS : "belongs to roles"
    ROLES ||--o{ ROLE_HAS_PERMISSIONS : "has permissions"
```

## Entity Descriptions

### Core Business Entities

#### 1. **CATEGORIES** (Kategori Menu)
- **Purpose**: Mengkategorikan menu (contoh: Minuman, Makanan, Dessert)
- **Key Fields**: `name`, `description`
- **Business Rules**: Setiap menu harus memiliki kategori

#### 2. **MENUS** (Menu Item)
- **Purpose**: Menyimpan informasi menu yang tersedia
- **Key Fields**: `name`, `description`, `price`, `image`, `available`
- **Business Rules**: 
  - Harga tidak boleh negatif
  - Menu dapat dinonaktifkan dengan field `available`

#### 3. **MENU_OPTIONS** (Opsi Menu)
- **Purpose**: Pilihan tambahan untuk menu (Hot/Ice, Extra Shot, dll)
- **Key Fields**: `name`, `extra_price`
- **Business Rules**: Extra price dapat bernilai 0 atau positif

#### 4. **TABLES** (Meja)
- **Purpose**: Mengelola meja restoran dengan QR code
- **Key Fields**: `name`, `code`, `status`
- **Business Rules**: 
  - Code harus unik untuk QR scanning
  - Status: available/occupied

#### 5. **ORDERS** (Pesanan)
- **Purpose**: Header informasi pesanan
- **Key Fields**: `customer_name`, `total_price`, `note`
- **Business Rules**: 
  - Dapat dihubungkan ke meja atau takeaway (table_id nullable)
  - Total price dihitung dari order items

#### 6. **ORDER_ITEMS** (Item Pesanan)
- **Purpose**: Detail item dalam setiap pesanan
- **Key Fields**: `quantity`, `status`, `options`
- **Business Rules**: 
  - Status: waiting/processing/done
  - Options berupa JSON untuk fleksibilitas

### Support Entities

#### 7. **USERS** (Pengguna System)
- **Purpose**: Manajemen pengguna (admin, staff, kasir)
- **Key Fields**: `name`, `email`, `password`, `is_active`
- **Business Rules**: Email harus unik

#### 8. **Permission System** (PERMISSIONS, ROLES, Junction Tables)
- **Purpose**: Sistem otorisasi berbasis role dan permission
- **Components**: 
  - `permissions`: Izin akses spesifik
  - `roles`: Grup izin
  - Junction tables: Menghubungkan user dengan role/permission

#### 9. **FOOTERS** (Konfigurasi Footer)
- **Purpose**: Menyimpan konfigurasi dinamis untuk footer website
- **Key Fields**: `key_name`, `value`
- **Business Rules**: Key name harus unik

#### 10. **FAQS** (Frequently Asked Questions)
- **Purpose**: Manajemen FAQ untuk customer
- **Key Fields**: `question`, `answer`, `category`

## Key Relationships

### Primary Relationships
1. **Categories → Menus** (One-to-Many)
   - Setiap kategori dapat memiliki banyak menu
   - Setiap menu harus memiliki satu kategori

2. **Menus → Menu Options** (One-to-Many)
   - Setiap menu dapat memiliki banyak pilihan
   - Setiap pilihan terikat pada satu menu

3. **Tables → Orders** (One-to-Many)
   - Setiap meja dapat memiliki banyak pesanan
   - Pesanan dapat tidak terikat meja (takeaway)

4. **Orders → Order Items** (One-to-Many)
   - Setiap pesanan memiliki minimal satu item
   - Setiap item terikat pada satu pesanan

5. **Menus → Order Items** (One-to-Many)
   - Setiap menu dapat dipesan berkali-kali
   - Setiap order item merujuk ke satu menu

### Authorization Relationships
6. **Users ↔ Roles** (Many-to-Many)
7. **Users ↔ Permissions** (Many-to-Many)
8. **Roles ↔ Permissions** (Many-to-Many)

## Database Statistics

| Table | Estimated Records | Growth Rate |
|-------|------------------|-------------|
| Categories | 10-20 | Low |
| Menus | 50-200 | Medium |
| Menu Options | 100-500 | Medium |
| Tables | 20-50 | Low |
| Orders | 1000+ | High |
| Order Items | 5000+ | High |
| Users | 10-50 | Low |
| Permissions | 20-30 | Low |
| Roles | 5-10 | Low |

## Indexing Strategy

### Primary Indexes
- All `id` fields (Primary Keys)
- `uuid` fields (Unique)
- `email` in users (Unique)
- `code` in tables (Unique)

### Foreign Key Indexes
- `category_id` in menus
- `menu_id` in menu_options  
- `table_id` in orders
- `order_id`, `menu_id` in order_items

### Performance Indexes
- `status` in tables (for availability queries)
- `available` in menus (for menu display)
- `status` in order_items (for kitchen dashboard)
- `created_at` in orders (for reporting)

---

**Last Updated**: September 28, 2025  
**Database Version**: Laravel 11.x Migration Schema