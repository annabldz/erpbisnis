<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Superadmin',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Staff',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ]
        );

        $categories = collect(['Stationery', 'Electronics', 'Furniture', 'Food', 'Supplies'])
            ->map(fn ($name) => Category::firstOrCreate(['name' => $name]));

        $items = collect([
            ['name' => 'Notebook A5', 'sku' => 'NB-A5', 'category' => 'Stationery', 'unit' => 'pcs', 'price' => 2.50, 'stock' => 50],
            ['name' => 'Ball Pen', 'sku' => 'BP-01', 'category' => 'Stationery', 'unit' => 'box', 'price' => 5.00, 'stock' => 100],
            ['name' => 'Stapler', 'sku' => 'ST-10', 'category' => 'Stationery', 'unit' => 'pcs', 'price' => 8.00, 'stock' => 20],
            ['name' => 'Laptop 14"', 'sku' => 'LP-14', 'category' => 'Electronics', 'unit' => 'pcs', 'price' => 550.00, 'stock' => 8],
            ['name' => 'Projector', 'sku' => 'PJ-01', 'category' => 'Electronics', 'unit' => 'pcs', 'price' => 320.00, 'stock' => 5],
            ['name' => 'Office Chair', 'sku' => 'CH-01', 'category' => 'Furniture', 'unit' => 'pcs', 'price' => 75.00, 'stock' => 15],
            ['name' => 'Desk', 'sku' => 'DK-01', 'category' => 'Furniture', 'unit' => 'pcs', 'price' => 120.00, 'stock' => 10],
            ['name' => 'Whiteboard', 'sku' => 'WB-01', 'category' => 'Supplies', 'unit' => 'pcs', 'price' => 45.00, 'stock' => 12],
            ['name' => 'Marker Set', 'sku' => 'MK-SET', 'category' => 'Supplies', 'unit' => 'set', 'price' => 6.00, 'stock' => 30],
            ['name' => 'Paper Ream', 'sku' => 'PR-A4', 'category' => 'Supplies', 'unit' => 'ream', 'price' => 4.50, 'stock' => 60],
            ['name' => 'Snacks Pack', 'sku' => 'SN-01', 'category' => 'Food', 'unit' => 'pack', 'price' => 12.00, 'stock' => 25],
            ['name' => 'Bottled Water', 'sku' => 'WT-500', 'category' => 'Food', 'unit' => 'box', 'price' => 9.00, 'stock' => 40],
            ['name' => 'HDMI Cable', 'sku' => 'HD-01', 'category' => 'Electronics', 'unit' => 'pcs', 'price' => 7.00, 'stock' => 35],
            ['name' => 'USB Drive 32GB', 'sku' => 'USB-32', 'category' => 'Electronics', 'unit' => 'pcs', 'price' => 10.00, 'stock' => 50],
            ['name' => 'Cleaning Kit', 'sku' => 'CK-01', 'category' => 'Supplies', 'unit' => 'set', 'price' => 15.00, 'stock' => 18],
        ])->map(function ($item) use ($categories) {
            $category = $categories->firstWhere('name', $item['category']);
            return Item::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'name' => $item['name'],
                    'category_id' => $category->id,
                    'unit' => $item['unit'],
                    'price' => $item['price'],
                    'stock_quantity' => $item['stock'],
                    'status' => 'active',
                ]
            );
        });

        $customers = collect([
            ['name' => 'Alpha School', 'type' => 'customer'],
            ['name' => 'Beta College', 'type' => 'customer'],
            ['name' => 'Gamma Supplies', 'type' => 'customer'],
            ['name' => 'Delta Tutors', 'type' => 'customer'],
            ['name' => 'Epsilon Center', 'type' => 'customer'],
        ])->map(fn ($c) => Contact::updateOrCreate(
            ['name' => $c['name']],
            [
                'type' => $c['type'],
                'email' => Str::slug($c['name']) . '@example.com',
                'phone' => '0800-'.rand(100000,999999),
                'status' => 'active',
            ]
        ));

        $suppliers = collect([
            ['name' => 'Supply Hub', 'type' => 'supplier'],
            ['name' => 'OfficePro', 'type' => 'supplier'],
            ['name' => 'TechSource', 'type' => 'supplier'],
            ['name' => 'FurniCo', 'type' => 'supplier'],
            ['name' => 'FoodMart', 'type' => 'supplier'],
        ])->map(fn ($c) => Contact::updateOrCreate(
            ['name' => $c['name']],
            [
                'type' => $c['type'],
                'email' => Str::slug($c['name']) . '@example.com',
                'phone' => '0900-'.rand(100000,999999),
                'status' => 'active',
            ]
        ));

        $departments = collect(['Administration', 'Sales', 'HR', 'IT'])
            ->map(fn ($name) => Department::firstOrCreate(['name' => $name]));

        $employeeData = [
            ['name' => 'Alice', 'dept' => 'Administration'],
            ['name' => 'Bob', 'dept' => 'Sales'],
            ['name' => 'Carol', 'dept' => 'Sales'],
            ['name' => 'Dave', 'dept' => 'HR'],
            ['name' => 'Eve', 'dept' => 'IT'],
            ['name' => 'Frank', 'dept' => 'IT'],
            ['name' => 'Grace', 'dept' => 'Administration'],
            ['name' => 'Heidi', 'dept' => 'Sales'],
        ];

        $employees = collect($employeeData)->map(function ($emp) use ($departments) {
            $dept = $departments->firstWhere('name', $emp['dept']);
            return Employee::updateOrCreate(
                ['name' => $emp['name']],
                [
                    'department_id' => $dept?->id,
                    'email' => Str::lower($emp['name']).'@example.com',
                    'phone' => '0700-'.rand(100000,999999),
                    'position' => 'Staff',
                    'hire_date' => now()->subMonths(rand(1, 24)),
                    'salary' => rand(400, 900),
                    'status' => 'active',
                ]
            );
        });

        foreach ($employees->take(3) as $emp) {
            Attendance::updateOrCreate(
                ['employee_id' => $emp->id, 'date' => now()->toDateString()],
                ['status' => 'present', 'note' => 'Seeded']
            );
        }

        $customer = $customers->first();
        $supplier = $suppliers->first();

        $so = SalesOrder::create([
            'order_no' => 'SO-1001',
            'date' => now()->subDays(5),
            'customer_id' => $customer->id,
            'status' => 'draft',
            'total' => 0,
        ]);
        $soLines = [
            ['item_id' => $items[0]->id, 'qty' => 5, 'price' => 2.50],
            ['item_id' => $items[1]->id, 'qty' => 2, 'price' => 5.00],
        ];
        $total = 0;
        foreach ($soLines as $line) {
            $line['line_total'] = $line['qty'] * $line['price'];
            $so->lines()->create($line);
            $total += $line['line_total'];
        }
        $so->update(['total' => $total]);

        $po = PurchaseOrder::create([
            'po_no' => 'PO-2001',
            'date' => now()->subDays(7),
            'supplier_id' => $supplier->id,
            'status' => 'draft',
            'total' => 0,
        ]);
        $poLines = [
            ['item_id' => $items[2]->id, 'qty' => 10, 'cost' => 6.00],
            ['item_id' => $items[3]->id, 'qty' => 3, 'cost' => 500.00],
        ];
        $ptotal = 0;
        foreach ($poLines as $line) {
            $line['line_total'] = $line['qty'] * $line['cost'];
            $po->lines()->create($line);
            $ptotal += $line['line_total'];
        }
        $po->update(['total' => $ptotal]);
    }
}
