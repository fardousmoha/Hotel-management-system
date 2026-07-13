<?php

declare(strict_types=1);

namespace Controllers;

use Models\Employee;
use Helpers\Validator;
use Helpers\AuditLog;
use Middleware\Auth;

class EmployeeController extends Controller
{
    private Employee $employee;

    public function __construct()
    {
        $this->employee = new Employee();
    }

    public function index(): void
    {
        Auth::permission('manage_employees');

        $search = sanitize_string($_GET['search'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = app_config('per_page', 15);

        if ($search !== '') {
            $employees = $this->employee->search($search);
            $pagination = null;
        } else {
            $all = $this->employee->getAllWithDepartment();
            $total = count($all);
            $offset = ($page - 1) * $perPage;
            $employees = array_slice($all, $offset, $perPage);
            $pagination = [
                'data'         => $employees,
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) ceil($total / $perPage),
            ];
        }

        $this->view('employees/index', [
            'pageTitle'  => 'Employees',
            'employees'  => $employees,
            'search'     => $search,
            'pagination' => $pagination,
        ]);
    }

    public function create(): void
    {
        Auth::permission('manage_employees');

        $this->view('employees/form', [
            'pageTitle'   => 'Add Employee',
            'employee'    => null,
            'departments' => $this->employee->getDepartments(),
            'action'      => base_url('employees.php?action=store'),
        ]);
    }

    public function store(): void
    {
        Auth::permission('manage_employees');

        if (!$this->validateCsrf()) {
            redirect(base_url('employees.php?action=create'));
        }

        $data = $this->getEmployeeData();
        $validator = $this->validateEmployee($data);

        if ($validator->fails()) {
            set_old_input($data);
            flash('error', $validator->firstError());
            redirect(base_url('employees.php?action=create'));
        }

        if (empty($data['employee_code'])) {
            $data['employee_code'] = $this->employee->generateEmployeeCode();
        }

        $id = $this->employee->create($data);
        clear_old_input();
        AuditLog::log('create', 'employees', 'Employee created', $id);
        flash('success', 'Employee added successfully.');
        redirect(base_url('employees.php?action=view&id=' . $id));
    }

    public function edit(): void
    {
        Auth::permission('manage_employees');

        $id = (int) ($_GET['id'] ?? 0);
        $employee = $this->employee->find($id);

        if (!$employee) {
            flash('error', 'Employee not found.');
            redirect(base_url('employees.php'));
        }

        $this->view('employees/form', [
            'pageTitle'   => 'Edit Employee',
            'employee'    => $employee,
            'departments' => $this->employee->getDepartments(),
            'action'      => base_url('employees.php?action=update&id=' . $id),
        ]);
    }

    public function update(): void
    {
        Auth::permission('manage_employees');

        $id = (int) ($_GET['id'] ?? 0);
        $employee = $this->employee->find($id);

        if (!$employee) {
            flash('error', 'Employee not found.');
            redirect(base_url('employees.php'));
        }

        if (!$this->validateCsrf()) {
            redirect(base_url('employees.php?action=edit&id=' . $id));
        }

        $data = $this->getEmployeeData();
        $validator = $this->validateEmployee($data);

        if ($validator->fails()) {
            set_old_input($data);
            flash('error', $validator->firstError());
            redirect(base_url('employees.php?action=edit&id=' . $id));
        }

        $this->employee->update($id, $data);
        clear_old_input();
        AuditLog::log('update', 'employees', 'Employee updated', $id);
        flash('success', 'Employee updated successfully.');
        redirect(base_url('employees.php?action=view&id=' . $id));
    }

    public function delete(): void
    {
        Auth::permission('manage_employees');

        if (!$this->validateCsrf()) {
            redirect(base_url('employees.php'));
        }

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $employee = $this->employee->find($id);

        if (!$employee) {
            flash('error', 'Employee not found.');
            redirect(base_url('employees.php'));
        }

        $this->employee->update($id, ['status' => 'terminated', 'termination_date' => date('Y-m-d')]);
        AuditLog::log('update', 'employees', 'Employee terminated', $id);
        flash('success', 'Employee terminated successfully.');
        redirect(base_url('employees.php'));
    }

    public function show(): void
    {
        Auth::permission('manage_employees');

        $id = (int) ($_GET['id'] ?? 0);
        $employee = $this->employee->find($id);

        if (!$employee) {
            flash('error', 'Employee not found.');
            redirect(base_url('employees.php'));
        }

        $department = null;
        if ($employee['department_id']) {
            $department = $this->employee->queryOne(
                "SELECT name FROM departments WHERE id = :id",
                ['id' => $employee['department_id']]
            );
        }

        $month = sanitize_string($_GET['month'] ?? date('Y-m'));
        $attendance = $this->employee->getAttendance($id, $month);
        $attendanceSummary = $this->employee->getAttendanceSummary($id, $month);

        $this->view('employees/view', [
            'pageTitle'         => $this->employee->getFullName($employee),
            'employee'          => $employee,
            'department'        => $department,
            'attendance'        => $attendance,
            'attendanceSummary' => $attendanceSummary,
            'month'             => $month,
        ]);
    }

    public function attendance(): void
    {
        Auth::permission('manage_employees');

        $date = sanitize_string($_GET['date'] ?? date('Y-m-d'));
        $employees = $this->employee->getAllWithDepartment();
        $records = $this->employee->getAttendanceByDate($date);
        $recordMap = [];
        foreach ($records as $record) {
            $recordMap[$record['employee_id']] = $record;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrf()) {
                redirect(base_url('employees.php?action=attendance&date=' . $date));
            }

            $employeeId = $this->getInt('employee_id');
            $this->employee->recordAttendance([
                'employee_id' => $employeeId,
                'date'        => $date,
                'check_in'    => $this->getPost('check_in') ?: null,
                'check_out'   => $this->getPost('check_out') ?: null,
                'status'      => $this->getPost('status', 'present'),
                'notes'       => $this->getPost('notes') ?: null,
            ]);

            AuditLog::log('update', 'employees', 'Attendance recorded', $employeeId);
            flash('success', 'Attendance saved successfully.');
            redirect(base_url('employees.php?action=attendance&date=' . $date));
        }

        $this->view('employees/index', [
            'pageTitle'   => 'Attendance',
            'employees'   => $employees,
            'recordMap'   => $recordMap,
            'date'        => $date,
            'attendanceMode' => true,
            'search'      => '',
            'pagination'  => null,
        ]);
    }

    private function getEmployeeData(): array
    {
        return [
            'department_id'      => $this->getInt('department_id') ?: null,
            'employee_code'      => $this->getPost('employee_code') ?: null,
            'first_name'         => $this->getPost('first_name'),
            'last_name'          => $this->getPost('last_name'),
            'email'              => $this->getPost('email') ?: null,
            'phone'              => $this->getPost('phone'),
            'gender'             => $this->getPost('gender', 'male'),
            'date_of_birth'      => $this->getPost('date_of_birth') ?: null,
            'address'            => $this->getPost('address') ?: null,
            'position'           => $this->getPost('position') ?: null,
            'salary'             => $this->getFloat('salary'),
            'hire_date'          => $this->getPost('hire_date') ?: date('Y-m-d'),
            'emergency_contact'  => $this->getPost('emergency_contact') ?: null,
            'status'             => $this->getPost('status', 'active'),
        ];
    }

    private function validateEmployee(array $data): Validator
    {
        $validator = new Validator($data);
        $validator->required('first_name')
            ->required('last_name')
            ->required('phone')
            ->required('hire_date')
            ->max('first_name', 100)
            ->max('last_name', 100)
            ->max('phone', 20);

        if (!empty($data['email'])) {
            $validator->email('email');
        }

        return $validator;
    }
}
