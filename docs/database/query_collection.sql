-- ============================================
-- COFFEE SHOP SYSTEM - DATABASE QUERIES
-- Collection of useful SQL queries for Coffee Shop operations
-- Version: 1.0
-- Created: September 28, 2025
-- ============================================

-- ============================================
-- 1. MENU MANAGEMENT QUERIES
-- ============================================

-- Get all menus with categories
SELECT 
    m.id,
    m.uuid,
    m.name AS menu_name,
    m.description,
    m.price,
    m.image,
    m.available,
    c.name AS category_name,
    c.description AS category_description
FROM menus m
JOIN categories c ON m.category_id = c.id
ORDER BY c.name, m.name;

-- Get available menus with their options
SELECT 
    m.id AS menu_id,
    m.name AS menu_name,
    m.price AS base_price,
    c.name AS category,
    mo.name AS option_name,
    mo.extra_price,
    (m.price + COALESCE(mo.extra_price, 0)) AS total_price
FROM menus m
JOIN categories c ON m.category_id = c.id
LEFT JOIN menu_options mo ON m.id = mo.menu_id
WHERE m.available = 1
ORDER BY c.name, m.name, mo.name;

-- Get menu popularity (most ordered items)
SELECT 
    m.name AS menu_name,
    c.name AS category,
    COUNT(oi.id) AS total_orders,
    SUM(oi.quantity) AS total_quantity,
    AVG(oi.quantity) AS avg_quantity_per_order
FROM menus m
JOIN categories c ON m.category_id = c.id
JOIN order_items oi ON m.id = oi.menu_id
GROUP BY m.id, m.name, c.name
ORDER BY total_quantity DESC
LIMIT 10;

-- ============================================
-- 2. ORDER MANAGEMENT QUERIES
-- ============================================

-- Get current active orders with details
SELECT 
    o.id AS order_id,
    o.customer_name,
    t.name AS table_name,
    o.total_price,
    o.note,
    o.created_at,
    COUNT(oi.id) AS total_items,
    SUM(CASE WHEN oi.status = 'done' THEN 1 ELSE 0 END) AS completed_items,
    CASE 
        WHEN SUM(CASE WHEN oi.status = 'done' THEN 1 ELSE 0 END) = COUNT(oi.id) THEN 'Completed'
        WHEN SUM(CASE WHEN oi.status = 'processing' THEN 1 ELSE 0 END) > 0 THEN 'In Progress'
        ELSE 'Waiting'
    END AS order_status
FROM orders o
LEFT JOIN tables t ON o.table_id = t.id
JOIN order_items oi ON o.id = oi.order_id
WHERE DATE(o.created_at) = CURDATE()
GROUP BY o.id, o.customer_name, t.name, o.total_price, o.note, o.created_at
ORDER BY o.created_at DESC;

-- Get order details with items
SELECT 
    o.id AS order_id,
    o.customer_name,
    t.name AS table_name,
    o.total_price,
    oi.id AS item_id,
    m.name AS menu_name,
    oi.quantity,
    oi.status,
    oi.options,
    (m.price * oi.quantity) AS item_total
FROM orders o
LEFT JOIN tables t ON o.table_id = t.id
JOIN order_items oi ON o.id = oi.order_id
JOIN menus m ON oi.menu_id = m.id
WHERE o.id = ? -- Replace ? with specific order ID
ORDER BY oi.id;

-- Get kitchen queue (items to be processed)
SELECT 
    oi.id AS item_id,
    o.id AS order_id,
    o.customer_name,
    t.name AS table_name,
    m.name AS menu_name,
    c.name AS category,
    oi.quantity,
    oi.status,
    oi.options,
    oi.created_at,
    TIMESTAMPDIFF(MINUTE, oi.created_at, NOW()) AS waiting_minutes
FROM order_items oi
JOIN orders o ON oi.order_id = o.id
JOIN menus m ON oi.menu_id = m.id
JOIN categories c ON m.category_id = c.id
LEFT JOIN tables t ON o.table_id = t.id
WHERE oi.status IN ('waiting', 'processing')
AND c.name NOT IN ('Minuman Kopi', 'Minuman Non-Kopi') -- Exclude bar items
ORDER BY oi.created_at ASC;

-- Get bar queue (beverages to be processed)
SELECT 
    oi.id AS item_id,
    o.id AS order_id,
    o.customer_name,
    t.name AS table_name,
    m.name AS menu_name,
    c.name AS category,
    oi.quantity,
    oi.status,
    oi.options,
    oi.created_at,
    TIMESTAMPDIFF(MINUTE, oi.created_at, NOW()) AS waiting_minutes
FROM order_items oi
JOIN orders o ON oi.order_id = o.id
JOIN menus m ON oi.menu_id = m.id
JOIN categories c ON m.category_id = c.id
LEFT JOIN tables t ON o.table_id = t.id
WHERE oi.status IN ('waiting', 'processing')
AND c.name IN ('Minuman Kopi', 'Minuman Non-Kopi') -- Only bar items
ORDER BY oi.created_at ASC;

-- ============================================
-- 3. TABLE MANAGEMENT QUERIES
-- ============================================

-- Get table status overview
SELECT 
    t.id,
    t.name,
    t.code,
    t.status,
    COUNT(o.id) AS active_orders,
    MAX(o.created_at) AS last_order_time
FROM tables t
LEFT JOIN orders o ON t.id = o.table_id 
    AND DATE(o.created_at) = CURDATE()
    AND EXISTS (
        SELECT 1 FROM order_items oi 
        WHERE oi.order_id = o.id 
        AND oi.status != 'done'
    )
GROUP BY t.id, t.name, t.code, t.status
ORDER BY t.name;

-- Update table status when order is completed
UPDATE tables 
SET status = 'available' 
WHERE id IN (
    SELECT DISTINCT o.table_id 
    FROM orders o
    WHERE o.table_id IS NOT NULL
    AND NOT EXISTS (
        SELECT 1 FROM order_items oi 
        WHERE oi.order_id = o.id 
        AND oi.status != 'done'
        AND DATE(o.created_at) = CURDATE()
    )
);

-- ============================================
-- 4. SALES REPORTING QUERIES
-- ============================================

-- Daily sales report
SELECT 
    DATE(o.created_at) AS sales_date,
    COUNT(o.id) AS total_orders,
    SUM(o.total_price) AS total_revenue,
    AVG(o.total_price) AS average_order_value,
    COUNT(DISTINCT o.table_id) AS tables_served
FROM orders o
WHERE DATE(o.created_at) >= CURDATE() - INTERVAL 7 DAY
GROUP BY DATE(o.created_at)
ORDER BY sales_date DESC;

-- Monthly sales summary
SELECT 
    YEAR(o.created_at) AS year,
    MONTH(o.created_at) AS month,
    MONTHNAME(o.created_at) AS month_name,
    COUNT(o.id) AS total_orders,
    SUM(o.total_price) AS total_revenue,
    AVG(o.total_price) AS average_order_value
FROM orders o
WHERE o.created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
GROUP BY YEAR(o.created_at), MONTH(o.created_at)
ORDER BY year DESC, month DESC;

-- Category-wise sales performance
SELECT 
    c.name AS category_name,
    COUNT(oi.id) AS total_items_sold,
    SUM(oi.quantity) AS total_quantity,
    SUM(m.price * oi.quantity) AS total_revenue,
    AVG(m.price) AS avg_item_price
FROM categories c
JOIN menus m ON c.id = m.category_id
JOIN order_items oi ON m.id = oi.menu_id
JOIN orders o ON oi.order_id = o.id
WHERE DATE(o.created_at) >= CURDATE() - INTERVAL 30 DAY
GROUP BY c.id, c.name
ORDER BY total_revenue DESC;

-- Top selling menus this month
SELECT 
    m.name AS menu_name,
    c.name AS category,
    COUNT(oi.id) AS times_ordered,
    SUM(oi.quantity) AS total_quantity,
    SUM(m.price * oi.quantity) AS total_revenue,
    m.price AS unit_price
FROM menus m
JOIN categories c ON m.category_id = c.id
JOIN order_items oi ON m.id = oi.menu_id
JOIN orders o ON oi.order_id = o.id
WHERE MONTH(o.created_at) = MONTH(CURDATE())
AND YEAR(o.created_at) = YEAR(CURDATE())
GROUP BY m.id, m.name, c.name, m.price
ORDER BY total_quantity DESC
LIMIT 20;

-- ============================================
-- 5. PERFORMANCE ANALYTICS QUERIES
-- ============================================

-- Average order processing time
SELECT 
    c.name AS category,
    AVG(TIMESTAMPDIFF(MINUTE, oi.created_at, oi.updated_at)) AS avg_processing_minutes,
    COUNT(oi.id) AS total_items
FROM order_items oi
JOIN menus m ON oi.menu_id = m.id
JOIN categories c ON m.category_id = c.id
WHERE oi.status = 'done'
AND DATE(oi.created_at) >= CURDATE() - INTERVAL 7 DAY
GROUP BY c.id, c.name
ORDER BY avg_processing_minutes DESC;

-- Busiest hours analysis
SELECT 
    HOUR(o.created_at) AS hour_of_day,
    COUNT(o.id) AS total_orders,
    SUM(o.total_price) AS total_revenue,
    AVG(o.total_price) AS avg_order_value
FROM orders o
WHERE DATE(o.created_at) >= CURDATE() - INTERVAL 30 DAY
GROUP BY HOUR(o.created_at)
ORDER BY hour_of_day;

-- Customer behavior analysis
SELECT 
    CASE 
        WHEN o.table_id IS NULL THEN 'Takeaway'
        ELSE 'Dine-in'
    END AS order_type,
    COUNT(o.id) AS total_orders,
    AVG(o.total_price) AS avg_order_value,
    AVG(oi_count.item_count) AS avg_items_per_order
FROM orders o
JOIN (
    SELECT order_id, COUNT(*) as item_count
    FROM order_items 
    GROUP BY order_id
) oi_count ON o.id = oi_count.order_id
WHERE DATE(o.created_at) >= CURDATE() - INTERVAL 30 DAY
GROUP BY CASE WHEN o.table_id IS NULL THEN 'Takeaway' ELSE 'Dine-in' END;

-- ============================================
-- 6. INVENTORY & MENU ANALYTICS
-- ============================================

-- Menu items that haven't been ordered recently
SELECT 
    m.name AS menu_name,
    c.name AS category,
    m.price,
    m.available,
    COALESCE(MAX(o.created_at), 'Never ordered') AS last_ordered
FROM menus m
JOIN categories c ON m.category_id = c.id
LEFT JOIN order_items oi ON m.id = oi.menu_id
LEFT JOIN orders o ON oi.order_id = o.id
GROUP BY m.id, m.name, c.name, m.price, m.available
HAVING MAX(o.created_at) IS NULL 
    OR MAX(o.created_at) < CURDATE() - INTERVAL 30 DAY
ORDER BY last_ordered DESC;

-- Menu profitability analysis (assuming 40% cost margin)
SELECT 
    m.name AS menu_name,
    c.name AS category,
    m.price,
    SUM(oi.quantity) AS total_sold,
    SUM(m.price * oi.quantity) AS total_revenue,
    SUM(m.price * oi.quantity * 0.6) AS estimated_profit, -- 60% profit margin
    COUNT(DISTINCT oi.order_id) AS unique_orders
FROM menus m
JOIN categories c ON m.category_id = c.id
JOIN order_items oi ON m.id = oi.menu_id
JOIN orders o ON oi.order_id = o.id
WHERE DATE(o.created_at) >= CURDATE() - INTERVAL 30 DAY
GROUP BY m.id, m.name, c.name, m.price
ORDER BY estimated_profit DESC;

-- ============================================
-- 7. USER & ROLE MANAGEMENT QUERIES
-- ============================================

-- Get users with their roles
SELECT 
    u.name AS user_name,
    u.email,
    u.is_active,
    GROUP_CONCAT(r.name) AS roles,
    u.created_at
FROM users u
LEFT JOIN model_has_roles mhr ON u.id = mhr.model_id AND mhr.model_type = 'App\\Models\\User'
LEFT JOIN roles r ON mhr.role_id = r.id
GROUP BY u.id, u.name, u.email, u.is_active, u.created_at
ORDER BY u.name;

-- Get role permissions
SELECT 
    r.name AS role_name,
    GROUP_CONCAT(p.name) AS permissions
FROM roles r
LEFT JOIN role_has_permissions rhp ON r.id = rhp.role_id
LEFT JOIN permissions p ON rhp.permission_id = p.id
GROUP BY r.id, r.name
ORDER BY r.name;

-- ============================================
-- 8. MAINTENANCE & OPTIMIZATION QUERIES
-- ============================================

-- Check database size and row counts
SELECT 
    TABLE_NAME,
    TABLE_ROWS,
    ROUND(((DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = DATABASE()
ORDER BY (DATA_LENGTH + INDEX_LENGTH) DESC;

-- Find orders without items (data integrity check)
SELECT o.id, o.customer_name, o.created_at
FROM orders o
LEFT JOIN order_items oi ON o.id = oi.order_id
WHERE oi.id IS NULL;

-- Find orphaned order items (data integrity check)
SELECT oi.id, oi.order_id, oi.menu_id
FROM order_items oi
LEFT JOIN orders o ON oi.order_id = o.id
LEFT JOIN menus m ON oi.menu_id = m.id
WHERE o.id IS NULL OR m.id IS NULL;

-- Archive old completed orders (older than 1 year)
-- Note: Run this periodically to maintain performance
/*
CREATE TABLE archived_orders LIKE orders;
CREATE TABLE archived_order_items LIKE order_items;

INSERT INTO archived_orders 
SELECT * FROM orders 
WHERE created_at < DATE_SUB(CURDATE(), INTERVAL 1 YEAR)
AND NOT EXISTS (
    SELECT 1 FROM order_items oi 
    WHERE oi.order_id = orders.id 
    AND oi.status != 'done'
);

INSERT INTO archived_order_items
SELECT oi.* FROM order_items oi
JOIN orders o ON oi.order_id = o.id
WHERE o.created_at < DATE_SUB(CURDATE(), INTERVAL 1 YEAR);
*/

-- ============================================
-- 9. REAL-TIME DASHBOARD QUERIES
-- ============================================

-- Today's summary dashboard
SELECT 
    'Today Sales' AS metric,
    CONCAT('Rp ', FORMAT(COALESCE(SUM(total_price), 0), 0)) AS value
FROM orders 
WHERE DATE(created_at) = CURDATE()

UNION ALL

SELECT 
    'Total Orders Today' AS metric,
    CAST(COUNT(*) AS CHAR) AS value
FROM orders 
WHERE DATE(created_at) = CURDATE()

UNION ALL

SELECT 
    'Average Order Value' AS metric,
    CONCAT('Rp ', FORMAT(COALESCE(AVG(total_price), 0), 0)) AS value
FROM orders 
WHERE DATE(created_at) = CURDATE()

UNION ALL

SELECT 
    'Pending Items' AS metric,
    CAST(COUNT(*) AS CHAR) AS value
FROM order_items oi
JOIN orders o ON oi.order_id = o.id
WHERE oi.status IN ('waiting', 'processing')
AND DATE(o.created_at) = CURDATE();

-- Active tables status
SELECT 
    status,
    COUNT(*) AS count,
    ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM tables), 1) AS percentage
FROM tables
GROUP BY status;

-- ============================================
-- END OF QUERY COLLECTION
-- ============================================

-- Usage Notes:
-- 1. Replace ? placeholders with actual values when using queries
-- 2. Adjust date ranges in WHERE clauses as needed
-- 3. Some queries use MySQL-specific functions (TIMESTAMPDIFF, etc.)
-- 4. For production use, consider adding LIMIT clauses for large datasets
-- 5. Always test queries in development environment first
-- 6. Create indexes for frequently queried columns to improve performance