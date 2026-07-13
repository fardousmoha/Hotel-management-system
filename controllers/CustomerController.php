<?php

declare(strict_types=1);

namespace Controllers;

use Models\Customer;
use Models\Booking;
use Helpers\Validator;
use Helpers\AuditLog;
use Middleware\Auth;

class CustomerController extends Controller
{
    private Customer $customer;

    public function __construct()
    {
        $this->customer = new Customer();
    }

    public function index(): void
    {
        Auth::permission('manage_customers');

        $search = sanitize_string($_GET['search'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = app_config('per_page', 15);

        if ($search !== '') {
            $customers = $this->customer->search($search);
            $pagination = null;
        } else {
            $result = $this->customer->paginate($page, $perPage, '1=1', [], 'first_name ASC');
            $customers = $result['data'];
            $pagination = $result;
        }

        $this->view('customers/index', [
            'pageTitle'  => 'Customers',
            'customers'  => $customers,
            'search'     => $search,
            'pagination' => $pagination,
        ]);
    }

    public function create(): void
    {
        Auth::permission('manage_customers');

        $this->view('customers/form', [
            'pageTitle' => 'Add Customer',
            'customer'  => null,
            'action'    => base_url('customers.php?action=store'),
        ]);
    }

    public function store(): void
    {
        Auth::permission('manage_customers');

        if (!$this->validateCsrf()) {
            redirect(base_url('customers.php?action=create'));
        }

        $data = $this->getCustomerData();
        $validator = $this->validateCustomer($data);

        if ($validator->fails()) {
            set_old_input($data);
            flash('error', $validator->firstError());
            redirect(base_url('customers.php?action=create'));
        }

        $id = $this->customer->create($data);
        clear_old_input();
        AuditLog::log('create', 'customers', 'Customer created', $id);
        flash('success', 'Customer added successfully.');
        redirect(base_url('customers.php?action=view&id=' . $id));
    }

    public function edit(): void
    {
        Auth::permission('manage_customers');

        $id = (int) ($_GET['id'] ?? 0);
        $customer = $this->customer->find($id);

        if (!$customer) {
            flash('error', 'Customer not found.');
            redirect(base_url('customers.php'));
        }

        $this->view('customers/form', [
            'pageTitle' => 'Edit Customer',
            'customer'  => $customer,
            'action'    => base_url('customers.php?action=update&id=' . $id),
        ]);
    }

    public function update(): void
    {
        Auth::permission('manage_customers');

        $id = (int) ($_GET['id'] ?? 0);
        $customer = $this->customer->find($id);

        if (!$customer) {
            flash('error', 'Customer not found.');
            redirect(base_url('customers.php'));
        }

        if (!$this->validateCsrf()) {
            redirect(base_url('customers.php?action=edit&id=' . $id));
        }

        $data = $this->getCustomerData();
        $validator = $this->validateCustomer($data, $id);

        if ($validator->fails()) {
            set_old_input($data);
            flash('error', $validator->firstError());
            redirect(base_url('customers.php?action=edit&id=' . $id));
        }

        $this->customer->update($id, $data);
        clear_old_input();
        AuditLog::log('update', 'customers', 'Customer updated', $id);
        flash('success', 'Customer updated successfully.');
        redirect(base_url('customers.php?action=view&id=' . $id));
    }

    public function delete(): void
    {
        Auth::permission('manage_customers');

        if (!$this->validateCsrf()) {
            redirect(base_url('customers.php'));
        }

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $customer = $this->customer->find($id);

        if (!$customer) {
            flash('error', 'Customer not found.');
            redirect(base_url('customers.php'));
        }

        $bookingCount = (new Booking())->count('customer_id = :id', ['id' => $id]);
        if ($bookingCount > 0) {
            $this->customer->update($id, ['status' => 'inactive']);
            AuditLog::log('update', 'customers', 'Customer deactivated (has bookings)', $id);
            flash('success', 'Customer has bookings and was deactivated instead of deleted.');
        } else {
            $this->customer->delete($id);
            AuditLog::log('delete', 'customers', 'Customer deleted', $id);
            flash('success', 'Customer deleted successfully.');
        }

        redirect(base_url('customers.php'));
    }

    public function show(): void
    {
        Auth::permission('manage_customers');

        $id = (int) ($_GET['id'] ?? 0);
        $customer = $this->customer->find($id);

        if (!$customer) {
            flash('error', 'Customer not found.');
            redirect(base_url('customers.php'));
        }

        $bookings = $this->customer->getBookingHistory($id);

        $this->view('customers/view', [
            'pageTitle' => $this->customer->getFullName($customer),
            'customer'  => $customer,
            'bookings'  => $bookings,
        ]);
    }

    private function getCustomerData(): array
    {
        return [
            'first_name'               => $this->getPost('first_name'),
            'last_name'                => $this->getPost('last_name'),
            'gender'                   => $this->getPost('gender', 'male'),
            'email'                    => $this->getPost('email') ?: null,
            'phone'                    => $this->getPost('phone'),
            'national_id'              => $this->getPost('national_id') ?: null,
            'passport_number'          => $this->getPost('passport_number') ?: null,
            'address'                  => $this->getPost('address') ?: null,
            'city'                     => $this->getPost('city') ?: null,
            'country'                  => $this->getPost('country') ?: null,
            'emergency_contact_name'   => $this->getPost('emergency_contact_name') ?: null,
            'emergency_contact_phone'  => $this->getPost('emergency_contact_phone') ?: null,
            'notes'                    => $this->getPost('notes') ?: null,
            'status'                   => $this->getPost('status', 'active'),
        ];
    }

    private function validateCustomer(array $data, ?int $exceptId = null): Validator
    {
        $validator = new Validator($data);
        $validator->required('first_name')
            ->required('last_name')
            ->required('phone')
            ->max('first_name', 100)
            ->max('last_name', 100)
            ->max('phone', 20);

        if (!empty($data['email'])) {
            $validator->email('email');
        }

        return $validator;
    }
}
