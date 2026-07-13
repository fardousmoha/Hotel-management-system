<?php

declare(strict_types=1);

namespace Controllers;

use Models\Room;
use Models\Booking;
use Helpers\Validator;
use Helpers\AuditLog;
use Helpers\FileUpload;
use Middleware\Auth;

class RoomController extends Controller
{
    private Room $room;

    private const STATUSES = ['available', 'booked', 'occupied', 'maintenance', 'cleaning'];

    public function __construct()
    {
        $this->room = new Room();
    }

    public function index(): void
    {
        Auth::permission('manage_rooms');

        $rooms = $this->room->query(
            "SELECT r.*, rt.name AS type_name, rc.name AS category_name,
                    (SELECT image_path FROM room_images ri
                     WHERE ri.room_id = r.id
                     ORDER BY ri.is_primary DESC, ri.sort_order ASC, ri.id ASC
                     LIMIT 1) AS primary_image
             FROM rooms r
             JOIN room_types rt ON r.room_type_id = rt.id
             JOIN room_categories rc ON rt.category_id = rc.id
             ORDER BY r.room_number ASC"
        );

        $this->view('rooms/index', [
            'pageTitle' => 'Rooms',
            'rooms'     => $rooms,
        ]);
    }

    public function create(): void
    {
        Auth::permission('manage_rooms');

        $this->view('rooms/form', [
            'pageTitle'         => 'Add Room',
            'room'              => null,
            'action'            => base_url('rooms.php?action=store'),
            'roomTypes'         => $this->getRoomTypes(),
            'amenities'         => $this->getAmenities(),
            'selectedAmenities' => [],
            'statuses'          => self::STATUSES,
            'images'            => [],
        ]);
    }

    public function store(): void
    {
        Auth::permission('manage_rooms');

        if (!$this->validateCsrf()) {
            redirect(base_url('rooms.php?action=create'));
        }

        $data = $this->getRoomData();
        $amenityIds = $this->getAmenityIds();
        $error = $this->validateRoom($data);

        if ($error !== null) {
            set_old_input(array_merge($data, ['amenities' => $amenityIds]));
            flash('error', $error);
            redirect(base_url('rooms.php?action=create'));
        }

        $id = $this->room->create($data);
        $this->syncAmenities($id, $amenityIds);
        $this->handleImageUploads($id);
        clear_old_input();
        AuditLog::log('create', 'rooms', 'Room created: ' . $data['room_number'], $id);
        flash('success', 'Room added successfully.');
        redirect(base_url('rooms.php'));
    }

    public function edit(): void
    {
        Auth::permission('manage_rooms');

        $id = (int) ($_GET['id'] ?? 0);
        $room = $this->room->findWithDetails($id);

        if (!$room) {
            flash('error', 'Room not found.');
            redirect(base_url('rooms.php'));
        }

        $selectedAmenities = array_column($this->room->getAmenities($id), 'id');
        $images = $this->room->getImages($id);

        $this->view('rooms/form', [
            'pageTitle'         => 'Edit Room',
            'room'              => $room,
            'action'            => base_url('rooms.php?action=update&id=' . $id),
            'roomTypes'         => $this->getRoomTypes(),
            'amenities'         => $this->getAmenities(),
            'selectedAmenities' => $selectedAmenities,
            'statuses'          => self::STATUSES,
            'images'            => $images,
        ]);
    }

    public function update(): void
    {
        Auth::permission('manage_rooms');

        $id = (int) ($_GET['id'] ?? 0);
        $room = $this->room->find($id);

        if (!$room) {
            flash('error', 'Room not found.');
            redirect(base_url('rooms.php'));
        }

        if (!$this->validateCsrf()) {
            redirect(base_url('rooms.php?action=edit&id=' . $id));
        }

        $data = $this->getRoomData();
        $amenityIds = $this->getAmenityIds();
        $error = $this->validateRoom($data, $id);

        if ($error !== null) {
            set_old_input(array_merge($data, ['amenities' => $amenityIds]));
            flash('error', $error);
            redirect(base_url('rooms.php?action=edit&id=' . $id));
        }

        $this->room->update($id, $data);
        $this->syncAmenities($id, $amenityIds);
        $this->handleImageUploads($id);
        clear_old_input();
        AuditLog::log('update', 'rooms', 'Room updated: ' . $data['room_number'], $id);
        flash('success', 'Room updated successfully.');
        redirect(base_url('rooms.php'));
    }

    public function delete(): void
    {
        Auth::permission('manage_rooms');

        if (!$this->validateCsrf()) {
            redirect(base_url('rooms.php'));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $room = $this->room->find($id);

        if (!$room) {
            flash('error', 'Room not found.');
            redirect(base_url('rooms.php'));
        }

        $bookingCount = (new Booking())->count('room_id = :id', ['id' => $id]);

        if ($bookingCount > 0) {
            $this->room->update($id, ['is_active' => 0]);
            AuditLog::log('update', 'rooms', 'Room deactivated (has bookings): ' . $room['room_number'], $id);
            flash('success', 'Room has bookings and was deactivated instead of deleted.');
        } else {
            $this->room->deleteAllImages($id);
            $this->room->execute('DELETE FROM room_amenities WHERE room_id = :id', ['id' => $id]);
            $this->room->delete($id);
            AuditLog::log('delete', 'rooms', 'Room deleted: ' . $room['room_number'], $id);
            flash('success', 'Room deleted successfully.');
        }

        redirect(base_url('rooms.php'));
    }

    public function deleteImage(): void
    {
        Auth::permission('manage_rooms');

        if (!$this->validateCsrf()) {
            redirect(base_url('rooms.php'));
        }

        $imageId = (int) ($_POST['image_id'] ?? 0);
        $roomId = (int) ($_POST['room_id'] ?? 0);
        $image = $this->room->findImage($imageId);

        if (!$image || (int) $image['room_id'] !== $roomId) {
            flash('error', 'Image not found.');
            redirect(base_url('rooms.php'));
        }

        $this->room->deleteImage($imageId);
        AuditLog::log('delete', 'rooms', 'Room image deleted', $roomId);
        flash('success', 'Image removed successfully.');
        redirect(base_url('rooms.php?action=edit&id=' . $roomId));
    }

    public function setPrimaryImage(): void
    {
        Auth::permission('manage_rooms');

        if (!$this->validateCsrf()) {
            redirect(base_url('rooms.php'));
        }

        $imageId = (int) ($_POST['image_id'] ?? 0);
        $roomId = (int) ($_POST['room_id'] ?? 0);
        $image = $this->room->findImage($imageId);

        if (!$image || (int) $image['room_id'] !== $roomId) {
            flash('error', 'Image not found.');
            redirect(base_url('rooms.php'));
        }

        $this->room->setPrimaryImage($imageId, $roomId);
        flash('success', 'Primary image updated.');
        redirect(base_url('rooms.php?action=edit&id=' . $roomId));
    }

    private function handleImageUploads(int $roomId): void
    {
        if (empty($_FILES['images']['name'][0])) {
            return;
        }

        $existing = $this->room->getImages($roomId);
        $hasPrimary = (bool) array_filter($existing, fn(array $img): bool => (bool) $img['is_primary']);
        $sortOrder = count($existing);
        $uploadErrors = [];

        $files = $_FILES['images'];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                $uploadErrors[] = $files['name'][$i] . ' failed to upload.';
                continue;
            }

            $file = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];

            try {
                $path = FileUpload::image($file, 'rooms');
                if ($path) {
                    $isPrimary = !$hasPrimary;
                    $this->room->addImage($roomId, $path, $isPrimary, $sortOrder++);
                    if ($isPrimary) {
                        $hasPrimary = true;
                    }
                }
            } catch (\RuntimeException $e) {
                $uploadErrors[] = $e->getMessage();
            }
        }

        if (!empty($uploadErrors)) {
            flash('error', implode(' ', $uploadErrors));
        }
    }

    private function getRoomTypes(): array
    {
        return $this->room->query(
            "SELECT id, name, base_price, capacity FROM room_types WHERE status = 'active' ORDER BY name ASC"
        );
    }

    private function getAmenities(): array
    {
        return $this->room->query(
            "SELECT id, name, icon FROM amenities WHERE status = 'active' ORDER BY name ASC"
        );
    }

    private function getRoomData(): array
    {
        return [
            'room_number'  => $this->getPost('room_number'),
            'room_type_id' => $this->getInt('room_type_id'),
            'floor'        => $this->getInt('floor', 1),
            'price'        => $this->getFloat('price'),
            'capacity'     => $this->getInt('capacity', 1),
            'description'  => $this->getPost('description') ?: null,
            'status'       => $this->getPost('status', 'available'),
            'is_active'    => 1,
        ];
    }

    private function getAmenityIds(): array
    {
        $ids = $_POST['amenities'] ?? [];
        if (!is_array($ids)) {
            return [];
        }
        return array_map('intval', $ids);
    }

    private function validateRoom(array $data, ?int $exceptId = null): ?string
    {
        $check = $data;
        if ((int) $data['room_type_id'] <= 0) {
            $check['room_type_id'] = '';
        }

        $validator = new Validator($check);
        $validator->required('room_number')
            ->required('room_type_id', 'Room type is required.')
            ->required('price')
            ->required('capacity')
            ->required('status')
            ->max('room_number', 20)
            ->numeric('price')
            ->numeric('capacity')
            ->unique('room_number', 'rooms', 'room_number', $exceptId);

        if ($validator->fails()) {
            return $validator->firstError();
        }

        if ((float) $data['price'] <= 0) {
            return 'Price must be greater than zero.';
        }

        if ((int) $data['capacity'] < 1) {
            return 'Capacity must be at least 1.';
        }

        if (!in_array($data['status'], self::STATUSES, true)) {
            return 'Invalid room status.';
        }

        return null;
    }

    private function syncAmenities(int $roomId, array $amenityIds): void
    {
        $this->room->execute('DELETE FROM room_amenities WHERE room_id = :id', ['id' => $roomId]);

        foreach ($amenityIds as $amenityId) {
            if ($amenityId > 0) {
                $this->room->execute(
                    'INSERT INTO room_amenities (room_id, amenity_id) VALUES (:room_id, :amenity_id)',
                    ['room_id' => $roomId, 'amenity_id' => $amenityId]
                );
            }
        }
    }
}
