<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\StockTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Imports\HeadingRowImport;

class ImportExportController extends Controller
{
    private const IMPORTABLE = ['items', 'categories', 'contacts', 'employees', 'departments'];
    private const EXPORTABLE = ['items', 'categories', 'contacts', 'employees', 'departments', 'stock-transactions', 'sales-orders', 'purchase-orders'];

    public function index(): View
    {
        Gate::authorize('import-export');

        $templates = collect(self::IMPORTABLE)->mapWithKeys(fn ($entity) => [$entity => $this->templateHeaders($entity)]);

        return view('admin.import-export', [
            'exportEntities' => self::EXPORTABLE,
            'importEntities' => self::IMPORTABLE,
            'templates' => $templates,
        ]);
    }

    public function export(Request $request, string $entity)
    {
        Gate::authorize('import-export');
        $this->guardExportable($entity);

        $format = $request->string('format')->toString() ?: 'excel';
        [$rows, $headings] = $this->exportData($entity, $request);

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.table', [
                'title' => ucwords(str_replace('-', ' ', $entity)).' Export',
                'headings' => $headings,
                'rows' => $rows,
            ])->setPaper('a4', 'landscape');

            $this->logAction('export', $entity, null, ['format' => 'pdf']);

            return $pdf->download($entity.'-'.now()->format('Ymd_His').'.pdf');
        }

        $filename = $entity.'-'.now()->format('Ymd_His').'.xlsx';

        $export = new class($rows, $headings) implements FromCollection, WithHeadings {
            public function __construct(private $rows, private $headings) {}
            public function collection() { return $this->rows; }
            public function headings(): array { return $this->headings; }
        };

        $this->logAction('export', $entity, null, ['format' => 'excel']);

        return Excel::download($export, $filename);
    }

    public function import(Request $request, string $entity): RedirectResponse
    {
        Gate::authorize('import-export');
        $this->guardImportable($entity);

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx'],
        ]);

        $collection = Excel::toCollection(new HeadingRowImport, $request->file('file'))->first();
        if (! $collection || $collection->isEmpty()) {
            return back()->with('error', 'No rows found in file');
        }

        $expected = $this->templateHeaders($entity);
        $rows = $collection->map(fn ($row) => collect($row)->mapWithKeys(fn ($value, $key) => [trim(strtolower($key)) => $value]));

        $errors = [];
        $imported = 0;
        $skipped = 0;

        DB::transaction(function () use ($rows, $entity, $expected, &$errors, &$imported, &$skipped) {
            foreach ($rows as $index => $row) {
                $missingHeaders = collect($expected)->diff($row->keys());
                if ($missingHeaders->isNotEmpty()) {
                    $errors[] = "Row ".($index + 2).": Missing headers " . $missingHeaders->implode(', ');
                    $skipped++;
                    continue;
                }

                try {
                    $imported += $this->upsertRow($entity, $row) ? 1 : 0;
                } catch (\Throwable $e) {
                    $errors[] = "Row ".($index + 2).": " . $e->getMessage();
                    $skipped++;
                }
            }
        });

        $this->logAction('import', $entity, null, [
            'imported' => $imported,
            'skipped' => $skipped,
            'errors' => array_slice($errors, 0, 5),
        ]);

        return back()->with('success', "Imported {$imported} rows, skipped {$skipped}")
            ->with('import_errors', array_slice($errors, 0, 10));
    }

    private function guardImportable(string $entity): void
    {
        if (! in_array($entity, self::IMPORTABLE, true)) {
            abort(404);
        }
    }

    private function guardExportable(string $entity): void
    {
        if (! in_array($entity, self::EXPORTABLE, true)) {
            abort(404);
        }
    }

    private function templateHeaders(string $entity): array
    {
        return match ($entity) {
            'items' => ['sku', 'name', 'category', 'unit', 'price', 'stock_quantity', 'status'],
            'categories' => ['name'],
            'contacts' => ['type', 'name', 'email', 'phone', 'address', 'status'],
            'employees' => ['name', 'email', 'phone', 'department', 'position', 'hire_date', 'salary', 'status'],
            'departments' => ['name'],
            'stock-transactions' => ['date', 'item', 'type', 'qty', 'note'],
            'sales-orders' => ['order_no', 'date', 'customer', 'status', 'total', 'lines'],
            'purchase-orders' => ['po_no', 'date', 'supplier', 'status', 'total', 'lines'],
            default => [],
        };
    }

    private function exportData(string $entity, Request $request): array
    {
        $from = $request->date('from');
        $to = $request->date('to');
        $status = $request->string('status')->toString();
        $customerId = $request->integer('customer_id');
        $supplierId = $request->integer('supplier_id');
        $itemId = $request->integer('item_id');

        return match ($entity) {
            'items' => [
                Item::with('category')->get()->map(fn ($item) => [
                    'sku' => $item->sku,
                    'name' => $item->name,
                    'category' => $item->category?->name,
                    'unit' => $item->unit,
                    'price' => $item->price,
                    'stock_quantity' => $item->stock_quantity,
                    'status' => $item->status,
                ]),
                $this->templateHeaders($entity),
            ],
            'categories' => [Category::all(['name']), $this->templateHeaders($entity)],
            'contacts' => [
                Contact::all()->map(fn ($c) => [
                    'type' => $c->type,
                    'name' => $c->name,
                    'email' => $c->email,
                    'phone' => $c->phone,
                    'address' => $c->address,
                    'status' => $c->status,
                ]),
                $this->templateHeaders($entity),
            ],
            'employees' => [
                Employee::with('department')->get()->map(fn ($e) => [
                    'name' => $e->name,
                    'email' => $e->email,
                    'phone' => $e->phone,
                    'department' => $e->department?->name,
                    'position' => $e->position,
                    'hire_date' => optional($e->hire_date)->toDateString(),
                    'salary' => $e->salary,
                    'status' => $e->status,
                ]),
                $this->templateHeaders($entity),
            ],
            'departments' => [Department::all(['name']), $this->templateHeaders($entity)],
            'stock-transactions' => [
                StockTransaction::with('item')
                    ->when($itemId, fn ($q) => $q->where('item_id', $itemId))
                    ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
                    ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
                    ->orderByDesc('date')
                    ->get()
                    ->map(fn ($t) => [
                    'date' => optional($t->date)->toDateString(),
                    'item' => $t->item?->name,
                    'type' => $t->type,
                    'qty' => $t->qty,
                    'note' => $t->note,
                ]),
                $this->templateHeaders($entity),
            ],
            'sales-orders' => [
                SalesOrder::with('customer', 'lines')
                    ->when($customerId, fn ($q) => $q->where('customer_id', $customerId))
                    ->when($status, fn ($q) => $q->where('status', $status))
                    ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
                    ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
                    ->orderByDesc('date')
                    ->get()
                    ->map(fn ($o) => [
                    'order_no' => $o->order_no,
                    'date' => optional($o->date)->toDateString(),
                    'customer' => $o->customer?->name,
                    'status' => $o->status,
                    'total' => $o->total,
                    'lines' => $o->lines?->count() ?? 0,
                ]),
                $this->templateHeaders($entity),
            ],
            'purchase-orders' => [
                PurchaseOrder::with('supplier', 'lines')
                    ->when($supplierId, fn ($q) => $q->where('supplier_id', $supplierId))
                    ->when($status, fn ($q) => $q->where('status', $status))
                    ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
                    ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
                    ->orderByDesc('date')
                    ->get()
                    ->map(fn ($o) => [
                    'po_no' => $o->po_no,
                    'date' => optional($o->date)->toDateString(),
                    'supplier' => $o->supplier?->name,
                    'status' => $o->status,
                    'total' => $o->total,
                    'lines' => $o->lines?->count() ?? 0,
                ]),
                $this->templateHeaders($entity),
            ],
            default => [collect(), []],
        };
    }

    private function upsertRow(string $entity, $row): bool
    {
        return match ($entity) {
            'items' => $this->upsertItem($row),
            'categories' => $this->upsertCategory($row),
            'contacts' => $this->upsertContact($row),
            'employees' => $this->upsertEmployee($row),
            'departments' => $this->upsertDepartment($row),
            default => false,
        };
    }

    private function upsertCategory($row): bool
    {
        Category::withTrashed()->updateOrCreate(['name' => $row['name']], ['deleted_at' => null]);
        return true;
    }

    private function upsertDepartment($row): bool
    {
        Department::withTrashed()->updateOrCreate(['name' => $row['name']], ['deleted_at' => null]);
        return true;
    }

    private function upsertItem($row): bool
    {
        $category = Category::firstOrCreate(['name' => $row['category']]);
        Item::withTrashed()->updateOrCreate(
            ['sku' => $row['sku']],
            [
                'name' => $row['name'],
                'category_id' => $category->id,
                'unit' => $row['unit'] ?? null,
                'price' => (float) ($row['price'] ?? 0),
                'stock_quantity' => (int) ($row['stock_quantity'] ?? 0),
                'status' => $row['status'] ?? 'active',
                'deleted_at' => null,
            ]
        );
        return true;
    }

    private function upsertContact($row): bool
    {
        $lookup = $row['email'] ?: $row['name'].($row['phone'] ?? '');
        Contact::withTrashed()->updateOrCreate(
            ['email' => $row['email'], 'name' => $row['name']],
            [
                'type' => $row['type'] ?? 'customer',
                'phone' => $row['phone'] ?? null,
                'address' => $row['address'] ?? null,
                'status' => $row['status'] ?? 'active',
                'deleted_at' => null,
            ]
        );
        return true;
    }

    private function upsertEmployee($row): bool
    {
        $department = null;
        if (!empty($row['department'])) {
            $department = Department::firstOrCreate(['name' => $row['department']]);
        }

        Employee::withTrashed()->updateOrCreate(
            ['email' => $row['email'] ?? null, 'name' => $row['name']],
            [
                'department_id' => $department?->id,
                'phone' => $row['phone'] ?? null,
                'position' => $row['position'] ?? null,
                'hire_date' => $row['hire_date'] ?? null,
                'salary' => $row['salary'] ?? 0,
                'status' => $row['status'] ?? 'active',
                'deleted_at' => null,
            ]
        );
        return true;
    }
}
