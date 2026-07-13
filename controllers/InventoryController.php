<?php

declare(strict_types=1);

namespace Controllers;

use Models\Inventory as InventoryModel;
use Helpers\Session;
use Helpers\Validator;
use Helpers\AuditLog;
use Middleware\Auth;

class InventoryController extends Controller
{
    private InventoryModel $inventory;

    public function __construct()
    {
        $this->inventory = new InventoryModel();
    }

    public function index(): void
    {
        Auth::permission('manage_inventory');

        $search = sanitize_string($_GET['search'] ?? '');
        $lowStock = isset($_GET['low_stock']);

        if ($search !== '') {
            $items = $this->inventory->search($search);
        } elseif ($lowStock) {
            $items = $this->inventory->getLowStockItems();
        } else {
            $items = $this->inventory->getAllWithCategory();
        }

        $this->view('inventory/index', [
            'pageTitle' => 'Inventory',
            'items'     => $items,
            'search'    => $search,
            'lowStock'  => $lowStock,
            'lowStockCount' => count($this->inventory->getLowStockItems()),
        ]);
    }

    public function create(): void
    {
        Auth::permission('manage_inventory');

        $this->view('inventory/form', [
            'pageTitle'  => 'Add Inventory Item',
            'item'       => null,
            'categories' => $this->inventory->getCategories(),
            'action'     => base_url('inventory.php?action=store'),
        ]);
    }

    public function store(): void
    {
        Auth::permission('manage_inventory');

        if (!$this->validateCsrf()) {
            redirect(base_url('inventory.php?action=create'));
        }

        $data = $this->getItemData();
        $validator = $this->validateItem($data);

        if ($validator->fails()) {
            set_old_input($data);
            flash('error', $validator->firstError());
            redirect(base_url('inventory.php?action=create'));
        }

        $id = $this->inventory->create($data);
        clear_old_input();
        AuditLog::log('create', 'inventory', 'Inventory item created', $id);
        flash('success', 'Inventory item added successfully.');
        redirect(base_url('inventory.php'));
    }

    public function edit(): void
    {
        Auth::permission('manage_inventory');

        $id = (int) ($_GET['id'] ?? 0);
        $item = $this->inventory->find($id);

        if (!$item) {
            flash('error', 'Item not found.');
            redirect(base_url('inventory.php'));
        }

        $this->view('inventory/form', [
            'pageTitle'  => 'Edit Inventory Item',
            'item'       => $item,
            'categories' => $this->inventory->getCategories(),
            'action'     => base_url('inventory.php?action=update&id=' . $id),
        ]);
    }

    public function update(): void
    {
        Auth::permission('manage_inventory');

        $id = (int) ($_GET['id'] ?? 0);
        $item = $this->inventory->find($id);

        if (!$item) {
            flash('error', 'Item not found.');
            redirect(base_url('inventory.php'));
        }

        if (!$this->validateCsrf()) {
            redirect(base_url('inventory.php?action=edit&id=' . $id));
        }

        $data = $this->getItemData();
        $validator = $this->validateItem($data);

        if ($validator->fails()) {
            set_old_input($data);
            flash('error', $validator->firstError());
            redirect(base_url('inventory.php?action=edit&id=' . $id));
        }

        $this->inventory->update($id, $data);
        clear_old_input();
        AuditLog::log('update', 'inventory', 'Inventory item updated', $id);
        flash('success', 'Inventory item updated successfully.');
        redirect(base_url('inventory.php'));
    }

    public function suppliers(): void
    {
        Auth::permission('manage_inventory');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrf()) {
                redirect(base_url('inventory.php?action=suppliers'));
            }

            $data = [
                'name'           => $this->getPost('name'),
                'contact_person' => $this->getPost('contact_person') ?: null,
                'email'          => $this->getPost('email') ?: null,
                'phone'          => $this->getPost('phone') ?: null,
                'address'        => $this->getPost('address') ?: null,
                'status'         => $this->getPost('status', 'active'),
            ];

            $validator = new Validator($data);
            $validator->required('name');

            if ($validator->fails()) {
                flash('error', $validator->firstError());
                redirect(base_url('inventory.php?action=suppliers'));
            }

            $supplierId = $this->getInt('supplier_id');
            if ($supplierId > 0) {
                $this->inventory->updateSupplier($supplierId, $data);
                AuditLog::log('update', 'inventory', 'Supplier updated', $supplierId);
                flash('success', 'Supplier updated successfully.');
            } else {
                $id = $this->inventory->createSupplier($data);
                AuditLog::log('create', 'inventory', 'Supplier created', $id);
                flash('success', 'Supplier added successfully.');
            }

            redirect(base_url('inventory.php?action=suppliers'));
        }

        $this->view('inventory/suppliers', [
            'pageTitle' => 'Suppliers',
            'suppliers' => $this->inventory->getAllSuppliers(),
        ]);
    }

    public function purchases(): void
    {
        Auth::permission('manage_inventory');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrf()) {
                redirect(base_url('inventory.php?action=purchases'));
            }

            $action = $this->getPost('purchase_action', 'create');

            if ($action === 'receive') {
                $purchaseId = $this->getInt('purchase_id');
                if ($this->inventory->receivePurchase($purchaseId)) {
                    AuditLog::log('update', 'inventory', 'Purchase received', $purchaseId);
                    flash('success', 'Purchase marked as received. Stock updated.');
                } else {
                    flash('error', 'Unable to receive purchase.');
                }
                redirect(base_url('inventory.php?action=purchases'));
            }

            $items = [];
            $inventoryIds = $_POST['inventory_id'] ?? [];
            $quantities = $_POST['quantity'] ?? [];
            $unitCosts = $_POST['unit_cost'] ?? [];
            $totalAmount = 0.0;

            foreach ($inventoryIds as $i => $inventoryId) {
                $inventoryId = (int) $inventoryId;
                $qty = (int) ($quantities[$i] ?? 0);
                $cost = (float) ($unitCosts[$i] ?? 0);
                if ($inventoryId <= 0 || $qty <= 0) {
                    continue;
                }
                $amount = $qty * $cost;
                $totalAmount += $amount;
                $items[] = [
                    'inventory_id' => $inventoryId,
                    'quantity'     => $qty,
                    'unit_cost'    => $cost,
                    'amount'       => $amount,
                ];
            }

            if (empty($items)) {
                flash('error', 'Add at least one item to the purchase.');
                redirect(base_url('inventory.php?action=purchases'));
            }

            $purchaseId = $this->inventory->createPurchase([
                'purchase_code' => generate_code('PO'),
                'supplier_id'   => $this->getInt('supplier_id'),
                'total_amount'  => $totalAmount,
                'status'        => 'ordered',
                'order_date'    => $this->getPost('order_date') ?: date('Y-m-d'),
                'notes'         => $this->getPost('notes') ?: null,
                'created_by'    => Session::get('user_id'),
            ], $items);

            AuditLog::log('create', 'inventory', 'Purchase order created', $purchaseId);
            flash('success', 'Purchase order created successfully.');
            redirect(base_url('inventory.php?action=purchases'));
        }

        $this->view('inventory/index', [
            'pageTitle'  => 'Purchases',
            'purchases'  => $this->inventory->getAllPurchases(),
            'suppliers'  => $this->inventory->getAllSuppliers(),
            'items'      => $this->inventory->getAllWithCategory(),
            'purchaseMode' => true,
            'search'     => '',
            'lowStock'   => false,
            'lowStockCount' => 0,
        ]);
    }

    private function getItemData(): array
    {
        return [
            'category_id'   => $this->getInt('category_id'),
            'name'          => $this->getPost('name'),
            'sku'           => $this->getPost('sku') ?: null,
            'description'   => $this->getPost('description') ?: null,
            'quantity'      => $this->getInt('quantity'),
            'unit'          => $this->getPost('unit', 'piece'),
            'reorder_level' => $this->getInt('reorder_level', 10),
            'unit_cost'     => $this->getFloat('unit_cost'),
            'status'        => $this->getPost('status', 'active'),
        ];
    }

    private function validateItem(array $data): Validator
    {
        $validator = new Validator($data);
        return $validator->required('name')->required('category_id');
    }
}
