<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Creates the 'AI-Admin' role with the view / list / details / export permissions of the business modules.
 *
 * User, Role, Master Module, Master Permission, User Login Activity, Company Domains, HR and all HRM modules are excluded on purpose.
 *
 * The list is explicit on purpose: a permission added later is never granted until it is listed here.
 * Permissions that unlock write actions despite a neutral name (e.g. sales-support-full-access,
 * vehicle-selling-price, bank-info, can-change-status) are left out.
 *
 * Idempotent. Re-running resets the role to exactly this list.
 * Run with: php artisan db:seed --class=AiAdminRoleSeeder
 */
class AiAdminRoleSeeder extends Seeder
{
    public const ROLE_NAME = 'AI-Admin';

    public const VIEW_PERMISSIONS = [
        // Sales
        'sales-view',
        'daily-leads-list',
        'daily-leads-view',
        'view-all-bookings',
        'sale-team-dashboard',
        'gp-dashboard',
        'leads-view-only',
        'sales-team-dashboard',

        // Procurement
        'Procurement-view',
        'Procurement-list',
        'Procurement-view-detail',
        'parts-procurement-dashboard-view',
        'view-all-department-pos',
        'vendor-accounts',
        'purchased-order-transition-view',
        'view-purchased-order-single-page',

        // Marketing
        'Calls-view',
        'variants-view',
        'variants-list',
        'variants-list-missing',
        'variants-details-view',
        'leads-summary-dashboard',
        'leads-working-analysis',

        // Demand Planning
        'demand-list',
        'demand-view',
        'LOI-list',
        'LOI-view',
        'LOI-download',
        'supplier-inventory-list',
        'demand-planning-supplier-list',
        'inventory-log-details',
        'dp-dashboard',

        // Warehouse
        'warehouse-view',
        'View-daily-movemnets',
        'view-po-details',

        // Stocks
        'master-view',
        'variant-view',
        'colour-view',
        'vendor-view',
        'stock-full-view',
        'estimated-arrival-view',
        'ETA-timer-view',
        'stock-status-view',
        'view-so',
        'so-remarks',
        'view-po',
        'grn-view',
        'inspection-view',
        'aging-view',
        'gdn-view',
        'reservation-view',
        'vehicles-detail-view',
        'conversion-view',
        'vin-view',
        'enginee-view',
        'py-mm-yyyy-view',
        'territory-view',
        'warehousest-view',
        'warehouse-remarks-view',
        'colours-view',
        'document-view',
        'bl-view',
        'price-view',
        'vehicles-picture-list',
        'vehicles-picture-view',
        'list-color-code',
        'stock-export-option',
        'selling-price-stock-report-view',
        'cost-price-link-stock-report',
        'view-netsuite-price',

        // Suppliers
        'addon-supplier-list',
        'addon-supplier-view',

        // Warranty
        'warranty-list',
        'warranty-view',
        'warranty-brand-list',
        'warranty-purchase-price-histories-list',
        'warranty-selling-price-histories-list',
        'warranty-sales-view',

        // Master Addons
        'master-addons-list',

        // Addons
        'addon-view',

        // Addon Purchase Prices
        'addon-least-purchase-price-view',

        // Addon Selling Prices
        'addon-selling-price-view',
        'view-addon-selling-price-history',

        // Supplier Addons
        'supplier-addon-price',
        'supplier-addon-purchase-price-history',
        'supplier-addon-purchase-price-view',
        'view-addon-supplier-info',

        // Accessories
        'accessories-list',

        // Spare Parts
        'spare-parts-list',

        // Kit
        'kit-list',
        'view-addon-kit-item-purchase-price',

        // Master Brand
        'view-brand-list',
        'master-brand-list',

        // Master Model Line
        'view-model-lines-list',

        // Master Model
        'list-master-models',

        // Customer
        'list-customer',

        // Work Order - Export EXW
        'list-export-exw-wo',
        'export-exw-wo-details',
        'view-current-user-export-exw-wo-list',
        'current-user-export-exw-wo-details',

        // Work Order - Export CNF
        'list-export-cnf-wo',
        'export-cnf-wo-details',
        'view-current-user-export-cnf-wo-list',
        'current-user-export-cnf-wo-details',

        // Work Order - Local Sale
        'list-export-local-sale-wo',
        'local-sale-wo-details',
        'view-current-user-local-sale-wo-list',
        'current-user-local-sale-wo-details',

        // Work Order - LTO
        'list-lto-wo',
        'lto-wo-details',

        // Finance
        'view-bank-accounts',
        'view-available-funds',

        // LOI - Country Restriction Criterias
        'loi-restricted-country-list',

        // LOI - Expiry Conditions
        'list-loi-expiry-conditions',

        // Work Order
        'view-finance-approval-history',
        'view-coo-approval-history',
        'view-doc-status-log',
        'view-wo-status-log',
        'view-modification-status-log',
        'view-vehicle-pdi-log',
        'wo-vehicle-delivery-status-log',
        'can-view-modal-year',
        'view-vehicle-penalty-report',
        'can-view-vehicle-claims',
        'can-view-claim-log',
        'work-order-export',

        // PFI -Demand Planning
        'PFI-list',
        'export-pfi-items',

        // Master Model Descriptions
        'view-model-description-list',

        // Master Charges
        'master-charges-list',

        // Master Grades
        'master-grade-list',
    ];

    public function run(): void
    {
        $permissions = Permission::where('guard_name', 'web')->whereIn('name', self::VIEW_PERMISSIONS)->get();

        $role = Role::firstOrCreate(['name' => self::ROLE_NAME, 'guard_name' => 'web']);
        $role->syncPermissions($permissions);

        $missing = array_diff(self::VIEW_PERMISSIONS, $permissions->pluck('name')->all());
        if ($missing) {
            $this->command?->warn('Not in this database, skipped: ' . implode(', ', $missing));
        }

        $this->command?->info(self::ROLE_NAME . " role now has {$permissions->count()} view-only permissions.");
    }
}
