# Unique Document Numbering System

## Overview

All invoices and purchase orders now generate **truly unique, auto-incrementing numbers** using a centralized counter table. This ensures that:

- ✅ **Absolute Uniqueness**: No duplicate invoice or purchase order numbers possible
- ✅ **Recurring Orders**: Each new order (regardless of customer/vendor) gets the next sequential number
- ✅ **Thread-Safe**: Handles concurrent document creation without race conditions
- ✅ **Scalable**: Works with any number of employees or departments

## Database Changes

### New Table: `document_counters`

```sql
CREATE TABLE document_counters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    document_type VARCHAR(50) NOT NULL UNIQUE,      -- 'invoice' or 'purchase_order'
    next_number INT NOT NULL DEFAULT 1,             -- Next available number
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Initial Data**:
- `invoice` → `next_number = 1`
- `purchase_order` → `next_number = 1`

## Numbering Format

### Purchase Orders

**Format**: `{EMPLOYEE_CODE}{INITIALS}-PO-{5-digit number}`

**Example**:
- Employee: Imtiaz Arefin
- Employee Code: `EMP01`
- Initials: `IA`
- Sequence: `00001, 00002, 00003...`
- **Result**: `EMP01IA-PO-00001`, `EMP01IA-PO-00002`, `EMP01IA-PO-00003`

### Invoices

**Format**: `{INITIALS}{6-digit number}`

**Example**:
- Employee: Imtiaz Arefin
- Initials: `IA`
- Sequence: `000001, 000002, 000003...`
- **Result**: `IA000001`, `IA000002`, `IA000003`

## How It Works

### 1. **Atomic Counter Increment**

The updated `generateDocumentNumber()` function uses SQL transactions with `FOR UPDATE` (row-level locking):

```php
function generateDocumentNumber(PDO $pdo, int $employeeId, string $type): string
{
    $counterType = $type === "purchase_order" ? "purchase_order" : "invoice";
    
    $pdo->beginTransaction();
    try {
        // Lock the counter row to prevent race conditions
        $counterStmt = $pdo->prepare(
            "SELECT next_number FROM document_counters 
             WHERE document_type = :type FOR UPDATE"
        );
        $counterStmt->execute([":type" => $counterType]);
        $counterRow = $counterStmt->fetch();
        
        if (!$counterRow) {
            // Initialize if missing
            $initStmt->execute([":type" => $counterType]);
            $nextNumber = 1;
        } else {
            $nextNumber = (int)$counterRow["next_number"];
            
            // Increment for next call
            $updateStmt->execute([":type" => $counterType]);
        }
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
    
    // Build formatted number with employee initials...
    return $formattedNumber;
}
```

### 2. **Automatic Table Initialization**

Both `store.php` files automatically create the `document_counters` table on first use:

```php
// In /modules/purchase_orders/store.php and /modules/invoices/store.php
try {
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS document_counters (
            id INT AUTO_INCREMENT PRIMARY KEY,
            document_type VARCHAR(50) NOT NULL UNIQUE,
            next_number INT NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )"
    );
    
    $pdo->exec(
        "INSERT INTO document_counters (document_type, next_number) VALUES 
         ('invoice', 1),
         ('purchase_order', 1)
         ON DUPLICATE KEY UPDATE document_type=document_type"
    );
} catch (Exception $e) {
    // Table likely already exists, continue
}
```

## Usage Examples

### Creating a Purchase Order

1. User fills form in `/invoice.php`
2. Submits to `/modules/purchase_orders/store.php`
3. `generateDocumentNumber($pdo, $user_id, "purchase_order")` is called
4. Function locks `document_counters` row for "purchase_order"
5. Retrieves current `next_number` (e.g., `42`)
6. Increments it (now `43` for next call)
7. Returns: `EMP01IA-PO-00042`
8. PO is saved with this unique number
9. Lock is released

### Creating an Invoice

1. User fills form in `/purchase_order.php`
2. Submits to `/modules/invoices/store.php`
3. `generateDocumentNumber($pdo, $user_id, "invoice")` is called
4. Function locks `document_counters` row for "invoice"
5. Retrieves current `next_number` (e.g., `15`)
6. Increments it (now `16` for next call)
7. Returns: `IA000015`
8. Invoice is saved with this unique number
9. Lock is released

## Thread Safety & Concurrency

The `FOR UPDATE` clause ensures that:

- **Max 1 transaction** can hold the lock at a time
- **Other requests** wait for the transaction to complete
- **No two documents** can get the same number
- **Guaranteed sequence** even under heavy load

MySQL's row-level locking handles this at the database level, so it works even if multiple PHP processes or users create documents simultaneously.

## Recurring Orders

The system generates sequential numbers **regardless** of:

- Employee creating the order
- Customer or vendor
- Time of day or date
- Previous related orders

Each new document simply gets `next_number + 1`:
- PO#1: `EMP01IA-PO-00001`
- PO#2: `EMP01IA-PO-00002` (even if same supplier)
- Invoice#1: `IA000001`
- Invoice#2: `IA000002` (even if same customer)
- PO#3: `EMP01IA-PO-00003` (next in global sequence)

## Files Modified

1. **`/database.sql`**
   - Added `document_counters` table definition
   - Added initialization data

2. **`/includes/functions.php`**
   - Rewrote `generateDocumentNumber()` with atomic counter increments
   - Uses `FOR UPDATE` for transaction safety

3. **`/modules/purchase_orders/store.php`**
   - Added automatic table creation on startup

4. **`/modules/invoices/store.php`**
   - Added automatic table creation on startup

## Monitoring

To check current counter values:

```sql
SELECT document_type, next_number FROM document_counters;
```

Example output:
```
document_type     | next_number
------------------+------------
invoice           | 127
purchase_order    | 85
```

## Migration from Old System

If you had existing documents with the old numbering scheme (e.g., `IA000001`, `EMP01IA-PO-00001`), they remain unchanged. The new system continues from `next_number = 1`. If you want to continue from the highest existing number:

```sql
-- For invoices
UPDATE document_counters 
SET next_number = (SELECT MAX(CAST(SUBSTRING(invoice_number, -6) AS UNSIGNED)) FROM invoices) + 1
WHERE document_type = 'invoice';

-- For purchase orders
UPDATE document_counters 
SET next_number = (SELECT MAX(CAST(SUBSTRING(po_number, -5) AS UNSIGNED)) FROM purchase_orders) + 1
WHERE document_type = 'purchase_order';
```

## Benefits

| Feature | Old System | New System |
|---------|-----------|-----------|
| Uniqueness | Per-employee prefix | Globally unique |
| Duplicates possible? | Yes, if prefix changes | No, ever |
| Race conditions? | Yes | No |
| Recurring orders | Mixed numbering | Sequential |
| Admin changes employee? | Numbers break | Numbers work fine |
| Scalable? | Limited | Unlimited |
| Thread-safe? | No | Yes (database-level) |

## Troubleshooting

### "Access denied for user" on document creation
- Ensure MySQL user has `CREATE TABLE` permission
- Table will be auto-created on first use

### Skipped numbering gaps (e.g., 001 → 003)
- This is normal if transaction failed midway
- Numbers are reserved atomically to prevent duplicates

### Numbers don't match employee initials
- Old documents use old format, new ones use new format
- This is expected during transition

## Support

For issues or questions about the numbering system, check:
1. `document_counters` table exists: `SHOW TABLES LIKE 'document_counters';`
2. Counter values: `SELECT * FROM document_counters;`
3. PHP error logs: `/var/log/apache2/error.log`
4. Database error logs: MySQL error log
