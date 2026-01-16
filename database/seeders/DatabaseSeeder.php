<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\SupplierDelivery;
use App\Models\SupplierDeliveryItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@erp-lite.test',
            'password' => Hash::make('password'),
            'role' => UserRole::ADMIN,
            'is_active' => true,
        ]);

        // Create regular user
        User::create([
            'name' => 'Regular User',
            'email' => 'user@erp-lite.test',
            'password' => Hash::make('password'),
            'role' => UserRole::USER,
            'is_active' => true,
        ]);

        $this->command->info('✓ Users created successfully');

        // Create warehouses
        $warehouses = [
            ['code' => 'WH-001', 'name' => 'Main Warehouse', 'contact_person' => 'John Doe', 'phone' => '+1234567890', 'address' => '123 Main St, City, State 12345', 'is_active' => true],
            ['code' => 'WH-002', 'name' => 'North Branch', 'contact_person' => 'Jane Smith', 'phone' => '+1234567891', 'address' => '456 North Ave, City, State 12345', 'is_active' => true],
            ['code' => 'WH-003', 'name' => 'South Branch', 'contact_person' => 'Bob Johnson', 'phone' => '+1234567892', 'address' => '789 South Blvd, City, State 12345', 'is_active' => true],
            ['code' => 'WH-004', 'name' => 'East Branch', 'contact_person' => 'Alice Brown', 'phone' => '+1234567893', 'address' => '321 East Rd, City, State 12345', 'is_active' => true],
            ['code' => 'WH-005', 'name' => 'West Branch', 'contact_person' => 'Charlie Davis', 'phone' => '+1234567894', 'address' => '654 West St, City, State 12345', 'is_active' => false],
        ];

        foreach ($warehouses as $warehouse) {
            Warehouse::create($warehouse);
        }

        $this->command->info('✓ Warehouses created successfully');

        // Create suppliers
        $suppliers = [
            ['name' => 'Tech Supplies Inc', 'contact_person' => 'Michael Lee', 'email' => 'michael@techsupplies.com', 'phone' => '+1234567895', 'address' => '100 Tech Park, Silicon Valley, CA 94025', 'is_active' => true],
            ['name' => 'Hardware Solutions', 'contact_person' => 'Sarah Wilson', 'email' => 'sarah@hardwaresol.com', 'phone' => '+1234567896', 'address' => '200 Industrial Way, Austin, TX 78701', 'is_active' => true],
            ['name' => 'Global Electronics', 'contact_person' => 'David Chen', 'email' => 'david@globalelec.com', 'phone' => '+1234567897', 'address' => '300 Commerce Dr, New York, NY 10001', 'is_active' => true],
            ['name' => 'Premium Parts Ltd', 'contact_person' => 'Emily Taylor', 'email' => 'emily@premiumparts.com', 'phone' => '+1234567898', 'address' => '400 Supply Chain Ln, Chicago, IL 60601', 'is_active' => true],
            ['name' => 'Budget Components', 'contact_person' => 'Tom Anderson', 'email' => 'tom@budgetcomp.com', 'phone' => '+1234567899', 'address' => '500 Discount Ave, Detroit, MI 48201', 'is_active' => false],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        $this->command->info('✓ Suppliers created successfully');

        // Create customers
        $customers = [
            ['name' => 'ABC Corporation', 'contact_person' => 'Robert Martin', 'email' => 'robert@abccorp.com', 'phone' => '+1234567900', 'address' => '1000 Business Blvd, Boston, MA 02101', 'credit_limit' => 50000.00, 'is_active' => true],
            ['name' => 'XYZ Enterprises', 'contact_person' => 'Linda Garcia', 'email' => 'linda@xyzent.com', 'phone' => '+1234567901', 'address' => '2000 Enterprise Way, Seattle, WA 98101', 'credit_limit' => 75000.00, 'is_active' => true],
            ['name' => 'Tech Innovators LLC', 'contact_person' => 'James Rodriguez', 'email' => 'james@techinno.com', 'phone' => '+1234567902', 'address' => '3000 Innovation Dr, San Francisco, CA 94102', 'credit_limit' => 100000.00, 'is_active' => true],
            ['name' => 'Retail Solutions Inc', 'contact_person' => 'Patricia Martinez', 'email' => 'patricia@retailsol.com', 'phone' => '+1234567903', 'address' => '4000 Retail Plaza, Miami, FL 33101', 'credit_limit' => 25000.00, 'is_active' => true],
            ['name' => 'Manufacturing Co', 'contact_person' => 'Christopher Lee', 'email' => 'chris@mfgco.com', 'phone' => '+1234567904', 'address' => '5000 Factory Rd, Pittsburgh, PA 15201', 'credit_limit' => 150000.00, 'is_active' => true],
            ['name' => 'Small Business Solutions', 'contact_person' => 'Jennifer White', 'email' => 'jen@smallbiz.com', 'phone' => '+1234567905', 'address' => '6000 Small St, Portland, OR 97201', 'credit_limit' => 10000.00, 'is_active' => true],
            ['name' => 'Enterprise Systems', 'contact_person' => 'Daniel Harris', 'email' => 'daniel@entsys.com', 'phone' => '+1234567906', 'address' => '7000 System Ave, Denver, CO 80201', 'credit_limit' => 200000.00, 'is_active' => true],
            ['name' => 'Global Trading Partners', 'contact_person' => 'Mary Thompson', 'email' => 'mary@globaltrading.com', 'phone' => '+1234567907', 'address' => '8000 Trade Center, Atlanta, GA 30301', 'credit_limit' => 80000.00, 'is_active' => false],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        $this->command->info('✓ Customers created successfully');

        // Create products
        $products = [
            ['sku' => 'ELEC-001', 'part_number' => 'PN-12345', 'name' => 'Desktop Computer i7', 'brand' => 'Dell', 'category' => 'Electronics', 'description' => 'High-performance desktop computer', 'unit_price' => 1299.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            ['sku' => 'ELEC-002', 'part_number' => 'PN-12346', 'name' => 'Laptop 15 inch', 'brand' => 'HP', 'category' => 'Electronics', 'description' => 'Business laptop', 'unit_price' => 899.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            ['sku' => 'ELEC-003', 'part_number' => 'PN-12347', 'name' => 'LED Monitor 27 inch', 'brand' => 'Samsung', 'category' => 'Electronics', 'description' => '4K Ultra HD monitor', 'unit_price' => 349.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            ['sku' => 'ELEC-004', 'part_number' => 'PN-12348', 'name' => 'Wireless Keyboard', 'brand' => 'Logitech', 'category' => 'Electronics', 'description' => 'Bluetooth keyboard', 'unit_price' => 49.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            ['sku' => 'ELEC-005', 'part_number' => 'PN-12349', 'name' => 'Optical Mouse', 'brand' => 'Logitech', 'category' => 'Electronics', 'description' => 'Wireless optical mouse', 'unit_price' => 29.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            
            ['sku' => 'HW-001', 'part_number' => 'PN-23456', 'name' => 'Network Cable Cat6', 'brand' => 'Generic', 'category' => 'Hardware', 'description' => 'Category 6 ethernet cable', 'unit_price' => 0.99, 'unit_of_measure' => 'meter', 'is_active' => true],
            ['sku' => 'HW-002', 'part_number' => 'PN-23457', 'name' => 'Power Strip 6 Outlet', 'brand' => 'Belkin', 'category' => 'Hardware', 'description' => 'Surge protector power strip', 'unit_price' => 24.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            ['sku' => 'HW-003', 'part_number' => 'PN-23458', 'name' => 'HDMI Cable 2m', 'brand' => 'AmazonBasics', 'category' => 'Hardware', 'description' => 'High-speed HDMI cable', 'unit_price' => 12.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            ['sku' => 'HW-004', 'part_number' => 'PN-23459', 'name' => 'USB-C Hub', 'brand' => 'Anker', 'category' => 'Hardware', 'description' => '7-in-1 USB-C hub', 'unit_price' => 39.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            ['sku' => 'HW-005', 'part_number' => 'PN-23460', 'name' => 'External SSD 1TB', 'brand' => 'Samsung', 'category' => 'Hardware', 'description' => 'Portable solid state drive', 'unit_price' => 129.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            
            ['sku' => 'SW-001', 'part_number' => 'PN-34567', 'name' => 'Windows 11 Pro License', 'brand' => 'Microsoft', 'category' => 'Software', 'description' => 'Operating system license', 'unit_price' => 199.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            ['sku' => 'SW-002', 'part_number' => 'PN-34568', 'name' => 'Office 365 Annual', 'brand' => 'Microsoft', 'category' => 'Software', 'description' => 'Office productivity suite', 'unit_price' => 99.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            ['sku' => 'SW-003', 'part_number' => 'PN-34569', 'name' => 'Antivirus Enterprise', 'brand' => 'Norton', 'category' => 'Software', 'description' => 'Enterprise antivirus solution', 'unit_price' => 49.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            
            ['sku' => 'OTH-001', 'part_number' => 'PN-45678', 'name' => 'Desk Organizer', 'brand' => 'Generic', 'category' => 'Other', 'description' => 'Office desk organizer', 'unit_price' => 19.99, 'unit_of_measure' => 'pcs', 'is_active' => true],
            ['sku' => 'OTH-002', 'part_number' => 'PN-45679', 'name' => 'Printer Paper A4', 'brand' => 'HP', 'category' => 'Other', 'description' => '500 sheets per ream', 'unit_price' => 5.99, 'unit_of_measure' => 'box', 'is_active' => true],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('✓ Products created successfully');

        // Create inventory (assign products to warehouses with initial stock)
        $warehouseIds = Warehouse::where('is_active', true)->pluck('id')->toArray();
        $productIds = Product::where('is_active', true)->pluck('id')->toArray();

        foreach ($warehouseIds as $warehouseId) {
            foreach ($productIds as $index => $productId) {
                // Not all products in all warehouses
                if ($index % 2 === 0 || $warehouseId === 1) {
                    Inventory::create([
                        'product_id' => $productId,
                        'warehouse_id' => $warehouseId,
                        'quantity_on_hand' => rand(10, 100),
                    ]);
                }
            }
        }

        $this->command->info('✓ Inventory created successfully');

        // Create some deliveries
        $supplierIds = Supplier::where('is_active', true)->pluck('id')->toArray();
        
        for ($i = 1; $i <= 5; $i++) {
            $warehouse = Warehouse::find($warehouseIds[array_rand($warehouseIds)]);
            $supplier = Supplier::find($supplierIds[array_rand($supplierIds)]);
            
            $delivery = SupplierDelivery::create([
                'delivery_number' => 'DEL-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'supplier_id' => $supplier->id,
                'warehouse_id' => $warehouse->id,
                'delivery_date' => now()->subDays(rand(1, 30)),
                'status' => $i <= 3 ? 'confirmed' : 'pending',
                'notes' => $i % 2 === 0 ? 'Urgent delivery' : null,
            ]);

            // Add delivery items
            $numItems = rand(2, 5);
            $products = Product::where('is_active', true)->inRandomOrder()->limit($numItems)->get();
            
            foreach ($products as $product) {
                $quantity = rand(5, 50);
                $unitPrice = $product->unit_price * (1 - (rand(0, 20) / 100)); // Random discount
                
                SupplierDeliveryItem::create([
                    'delivery_id' => $delivery->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_cost' => $unitPrice,
                ]);
            }
        }

        $this->command->info('✓ Deliveries created successfully');
        $this->command->info('');
        $this->command->info('Database seeded successfully!');
        $this->command->info('  Admin: admin@erp-lite.test / password');
        $this->command->info('  User: user@erp-lite.test / password');
    }
}

