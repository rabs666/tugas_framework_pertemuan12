# Query Builder Examples

## Database Information
- Database Name: `tugasframework`
- Table: `bbrp` in database `kuliah_wf_2025`

---

## a. Raw Query (SQL)

```sql
-- Select all data from bbrp table
SELECT * FROM kuliah_wf_2025.bbrp;

-- Select specific columns
SELECT id, column_name FROM kuliah_wf_2025.bbrp;

-- Select with WHERE condition
SELECT * FROM kuliah_wf_2025.bbrp WHERE id = 1;

-- Select with JOIN (example with another table)
SELECT bbrp.*, other_table.column_name 
FROM kuliah_wf_2025.bbrp 
LEFT JOIN kuliah_wf_2025.other_table ON bbrp.id = other_table.bbrp_id;

-- Insert data
INSERT INTO kuliah_wf_2025.bbrp (column1, column2) VALUES ('value1', 'value2');

-- Update data
UPDATE kuliah_wf_2025.bbrp SET column1 = 'new_value' WHERE id = 1;

-- Delete data
DELETE FROM kuliah_wf_2025.bbrp WHERE id = 1;
```

---

## b. Query di Laravel (Query Builder)

### Method 1: Using DB Facade with Database Name

```php
use Illuminate\Support\Facades\DB;

// Select all data
$data = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->get();

// Select specific columns
$data = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
    ->select('id', 'column_name')
    ->get();

// Select with WHERE condition
$data = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
    ->where('id', 1)
    ->first();

// Select with multiple conditions
$data = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
    ->where('column1', 'value1')
    ->where('column2', '>', 100)
    ->get();

// Select with JOIN
$data = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
    ->leftJoin('kuliah_wf_2025.other_table', 'bbrp.id', '=', 'other_table.bbrp_id')
    ->select('bbrp.*', 'other_table.column_name')
    ->get();

// Insert data
DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->insert([
    'column1' => 'value1',
    'column2' => 'value2',
    'created_at' => now(),
    'updated_at' => now()
]);

// Insert and get ID
$id = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->insertGetId([
    'column1' => 'value1',
    'column2' => 'value2'
]);

// Update data
DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
    ->where('id', 1)
    ->update([
        'column1' => 'new_value',
        'updated_at' => now()
    ]);

// Delete data
DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
    ->where('id', 1)
    ->delete();

// Count records
$count = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->count();

// Paginate results
$data = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->paginate(10);
```

### Method 2: Configure Database Connection in config/database.php

Tambahkan koneksi baru di `config/database.php`:

```php
'connections' => [
    // ... existing connections
    
    'kuliah_wf' => [
        'driver' => 'mysql',
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '3306'),
        'database' => 'kuliah_wf_2025',
        'username' => env('DB_USERNAME', 'root'),
        'password' => env('DB_PASSWORD', ''),
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'strict' => true,
        'engine' => null,
    ],
],
```

Kemudian gunakan:

```php
use Illuminate\Support\Facades\DB;

// Select all data
$data = DB::connection('kuliah_wf')->table('bbrp')->get();

// Select with conditions
$data = DB::connection('kuliah_wf')->table('bbrp')
    ->where('id', 1)
    ->first();

// Insert
DB::connection('kuliah_wf')->table('bbrp')->insert([
    'column1' => 'value1',
    'column2' => 'value2'
]);

// Update
DB::connection('kuliah_wf')->table('bbrp')
    ->where('id', 1)
    ->update(['column1' => 'new_value']);

// Delete
DB::connection('kuliah_wf')->table('bbrp')
    ->where('id', 1)
    ->delete();
```

### Method 3: Using Raw Queries in Laravel

```php
use Illuminate\Support\Facades\DB;

// Select with raw query
$data = DB::select('SELECT * FROM kuliah_wf_2025.bbrp');

// Select with parameters
$data = DB::select('SELECT * FROM kuliah_wf_2025.bbrp WHERE id = ?', [1]);

// Insert with raw query
DB::insert('INSERT INTO kuliah_wf_2025.bbrp (column1, column2) VALUES (?, ?)', ['value1', 'value2']);

// Update with raw query
DB::update('UPDATE kuliah_wf_2025.bbrp SET column1 = ? WHERE id = ?', ['new_value', 1]);

// Delete with raw query
DB::delete('DELETE FROM kuliah_wf_2025.bbrp WHERE id = ?', [1]);
```

### Method 4: Using in Controller

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BbrpController extends Controller
{
    public function index()
    {
        $data = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->get();
        return view('bbrp.index', compact('data'));
    }

    public function show($id)
    {
        $item = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
            ->where('id', $id)
            ->first();
        return view('bbrp.show', compact('item'));
    }

    public function store(Request $request)
    {
        $id = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->insertGetId([
            'column1' => $request->column1,
            'column2' => $request->column2,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        return redirect()->route('bbrp.show', $id);
    }

    public function update(Request $request, $id)
    {
        DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
            ->where('id', $id)
            ->update([
                'column1' => $request->column1,
                'column2' => $request->column2,
                'updated_at' => now()
            ]);
        
        return redirect()->route('bbrp.show', $id);
    }

    public function destroy($id)
    {
        DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
            ->where('id', $id)
            ->delete();
        
        return redirect()->route('bbrp.index');
    }
}
```

---

## Notes

- Ganti `column1`, `column2`, dll dengan nama kolom yang sesuai di tabel `bbrp` Anda
- Pastikan database `kuliah_wf_2025` dan tabel `bbrp` sudah ada
- Untuk Method 2, pastikan sudah menambahkan konfigurasi di `config/database.php`
- Gunakan `get()` untuk mengambil multiple records
- Gunakan `first()` untuk mengambil single record
- Selalu gunakan parameterized queries untuk mencegah SQL injection
