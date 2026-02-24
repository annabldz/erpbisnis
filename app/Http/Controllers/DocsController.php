<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DocsController extends Controller
{
    public function __invoke(): View
    {
        $modules = [
            ['name' => 'Items & Categories', 'description' => 'Catalog items, track stock, and classify inventory.'],
            ['name' => 'Stock Transactions', 'description' => 'Record stock in/out/adjustments with running quantities.'],
            ['name' => 'Sales Orders', 'description' => 'Quote to confirm and deduct stock once marked as confirmed.'],
            ['name' => 'Purchase Orders', 'description' => 'Place orders to vendors, receive to increment stock.'],
            ['name' => 'Contacts', 'description' => 'Manage customers and vendors in one place.'],
            ['name' => 'Departments & Employees', 'description' => 'Org structure, employee records, roles, and assignments.'],
            ['name' => 'Attendance & Leave', 'description' => 'Clock records and leave approvals with admin review.'],
            ['name' => 'Reports', 'description' => 'Stock, sales, and purchase views with filters and exports.'],
            ['name' => 'Admin Tools', 'description' => 'Imports/exports, audit log, and user role management (gated).'],
        ];

        $roles = [
            ['role' => 'User', 'can' => 'Create/edit operational records; view lists and reports allowed by modules.', 'limits' => 'No imports/exports, no restore/force delete actions.'],
            ['role' => 'Admin', 'can' => 'Approve leave, manage most CRUD, view reports.', 'limits' => 'Cannot restore/force delete or change roles.'],
            ['role' => 'Superadmin', 'can' => 'Full access including imports/exports, restores, force deletes, and user role changes.', 'limits' => 'Destructive actions are irreversible.'],
        ];

        $exports = [
            ['name' => 'Items, Categories, Contacts, Employees, Departments', 'formats' => 'Excel', 'access' => 'Admin Tools → Import/Export (superadmin)', 'notes' => 'Includes import templates and bulk upsert support.'],
            ['name' => 'Stock Transactions / Sales Orders / Purchase Orders', 'formats' => 'Excel with filters', 'access' => 'Reports area', 'notes' => 'Filtered by date/status/item/contact; matches screen filters.'],
            ['name' => 'Dashboard snapshot', 'formats' => 'PDF (planned)', 'access' => 'Dashboard', 'notes' => 'One-click export of KPIs and charts.'],
        ];

        return view('docs.index', compact('modules', 'roles', 'exports'));
    }
}
