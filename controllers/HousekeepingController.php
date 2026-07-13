<?php

declare(strict_types=1);

namespace Controllers;

use Models\Housekeeping;
use Models\Room;
use Helpers\Session;
use Helpers\Validator;
use Helpers\AuditLog;
use Middleware\Auth;

class HousekeepingController extends Controller
{
    private Housekeeping $housekeeping;
    private Room $room;

    public function __construct()
    {
        $this->housekeeping = new Housekeeping();
        $this->room = new Room();
    }

    public function index(): void
    {
        Auth::check();
        Auth::permission('manage_housekeeping');

        $tasks = $this->housekeeping->getAllTasks();
        $maintenance = $this->housekeeping->getAllMaintenance();
        $staff = $this->housekeeping->getHousekeepingStaff();

        $this->view('housekeeping/index', [
            'pageTitle'   => 'Housekeeping',
            'tasks'       => $tasks,
            'maintenance' => $maintenance,
            'staff'       => $staff,
        ]);
    }

    public function create(): void
    {
        Auth::check();
        Auth::permission('manage_housekeeping');

        $rooms = $this->room->getAllWithDetails();
        $staff = $this->housekeeping->getHousekeepingStaff();

        $this->view('housekeeping/form', [
            'pageTitle' => 'New Housekeeping Task',
            'rooms'     => $rooms,
            'staff'     => $staff,
        ]);
    }

    public function store(): void
    {
        Auth::check();
        Auth::permission('manage_housekeeping');

        if (!$this->validateCsrf()) {
            redirect(base_url('housekeeping.php?action=create'));
        }

        $roomId = $this->getInt('room_id');
        $validator = new Validator([
            'room_id'        => (string) $roomId,
            'scheduled_date' => $this->getPost('scheduled_date'),
        ]);
        $validator->required('room_id')->required('scheduled_date')->date('scheduled_date');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(base_url('housekeeping.php?action=create'));
        }

        $assignedTo = $this->getInt('assigned_to') ?: null;
        $status = $assignedTo ? 'in_progress' : 'pending';

        $taskId = $this->housekeeping->createTask([
            'room_id'        => $roomId,
            'assigned_to'    => $assignedTo,
            'task_type'      => $this->getPost('task_type', 'cleaning'),
            'priority'       => $this->getPost('priority', 'medium'),
            'status'         => $status,
            'scheduled_date' => $this->getPost('scheduled_date'),
            'notes'          => $this->getPost('notes') ?: null,
            'created_by'     => Session::get('user_id'),
        ]);

        $this->room->updateStatus($roomId, 'cleaning');

        AuditLog::log('create', 'housekeeping', 'Housekeeping task created', $taskId);
        flash('success', 'Task created successfully.');
        redirect(base_url('housekeeping.php'));
    }

    public function assign(int $id): void
    {
        Auth::check();
        Auth::permission('manage_housekeeping');

        if (!$this->validateCsrf()) {
            redirect(base_url('housekeeping.php'));
        }

        $employeeId = $this->getInt('assigned_to');
        if ($employeeId <= 0) {
            flash('error', 'Please select a staff member.');
            redirect(base_url('housekeeping.php'));
        }

        $this->housekeeping->assignStaff($id, $employeeId);
        AuditLog::log('update', 'housekeeping', 'Staff assigned to task', $id);
        flash('success', 'Staff assigned successfully.');
        redirect(base_url('housekeeping.php'));
    }

    public function complete(int $id): void
    {
        Auth::check();
        Auth::permission('manage_housekeeping');

        if (!$this->validateCsrf()) {
            redirect(base_url('housekeeping.php'));
        }

        $this->housekeeping->completeTask($id);
        AuditLog::log('update', 'housekeeping', 'Task marked as completed', $id);
        flash('success', 'Task completed. Room is now available.');
        redirect(base_url('housekeeping.php'));
    }

    public function maintenance(): void
    {
        Auth::check();
        Auth::permission('manage_housekeeping');

        $rooms = $this->room->getAllWithDetails();
        $staff = $this->housekeeping->getMaintenanceStaff();

        $this->view('housekeeping/form', [
            'pageTitle'   => 'Report Maintenance',
            'rooms'       => $rooms,
            'staff'       => $staff,
            'isMaintenance' => true,
        ]);
    }

    public function storeMaintenance(): void
    {
        Auth::check();
        Auth::permission('manage_housekeeping');

        if (!$this->validateCsrf()) {
            redirect(base_url('housekeeping.php?action=maintenance'));
        }

        $title = $this->getPost('title');
        $validator = new Validator(['title' => $title]);
        $validator->required('title');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            redirect(base_url('housekeeping.php?action=maintenance'));
        }

        $roomId = $this->getInt('room_id') ?: null;

        $id = $this->housekeeping->createMaintenance([
            'room_id'      => $roomId,
            'title'        => $title,
            'description'  => $this->getPost('description') ?: null,
            'priority'     => $this->getPost('priority', 'medium'),
            'status'       => 'pending',
            'assigned_to'  => $this->getInt('assigned_to') ?: null,
            'reported_by'  => Session::get('user_id'),
            'cost'         => $this->getFloat('cost'),
        ]);

        AuditLog::log('create', 'housekeeping', "Maintenance request: {$title}", $id);
        flash('success', 'Maintenance request submitted.');
        redirect(base_url('housekeeping.php'));
    }

    public function completeMaintenance(int $id): void
    {
        Auth::check();
        Auth::permission('manage_housekeeping');

        if (!$this->validateCsrf()) {
            redirect(base_url('housekeeping.php'));
        }

        $this->housekeeping->completeMaintenance($id);
        AuditLog::log('update', 'housekeeping', 'Maintenance completed', $id);
        flash('success', 'Maintenance marked as completed.');
        redirect(base_url('housekeeping.php'));
    }
}
