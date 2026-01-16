<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case USER = 'user';

    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Administrator',
            self::USER => 'User',
        };
    }

    public function permissions(): array
    {
        return match($this) {
            self::ADMIN => [
                'manage_users',
                'manage_warehouses',
                'manage_products',
                'manage_suppliers',
                'manage_customers',
                'create_quotations',
                'create_invoices',
                'create_payments',
                'delete_invoices',
                'delete_payments',
                'view_audit_trail',
                'export_reports',
            ],
            self::USER => [
                'view_dashboard',
                'create_quotations',
                'create_payments',
                'view_reports',
            ],
        };
    }
}
