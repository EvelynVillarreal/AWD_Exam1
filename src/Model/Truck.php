<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DateTime;

class Truck extends Model
{
    protected $table = 'trucks';

    protected $fillable = [
        'license_plate',
        'brand',
        'model',
        'year',
        'capacity_tons',
        'fuel_type',
        'driver_name',
        'last_maintenance_date',
        'status'
    ];

    public $timestamps = false;

    private const VALID_FUEL_TYPES = ['Diesel', 'Gasoline', 'Electric', 'CNG', 'Hybrid'];
    private const VALID_STATUSES   = ['Active', 'In Maintenance', 'Inactive'];

    public function computeMaintenanceStatus(): string
    {
        $lastMaint = new DateTime($this->last_maintenance_date);
        $now = new DateTime();
        $daysSince = $lastMaint->diff($now)->days;

        if ($daysSince > 365) return 'Overdue';
        if ($daysSince > 180) return 'Due Soon';

        return 'Up to Date';
    }

    public function validate(): array
    {
        $errors = [];

        if (empty($this->license_plate)) $errors[] = 'License plate is required.';
        if (empty($this->brand)) $errors[] = 'Brand is required.';
        if (empty($this->model)) $errors[] = 'Model is required.';
        if ($this->year < 1990 || $this->year > 2030) $errors[] = 'Invalid year.';
        if ($this->capacity_tons <= 0) $errors[] = 'Capacity must be greater than 0.';
        if (!in_array($this->fuel_type, self::VALID_FUEL_TYPES)) $errors[] = 'Invalid fuel type.';
        if (empty($this->driver_name)) $errors[] = 'Driver name is required.';
        if (empty($this->last_maintenance_date)) $errors[] = 'Maintenance date required.';
        if (!in_array($this->status, self::VALID_STATUSES)) $errors[] = 'Invalid status.';

        return $errors;
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['maintenance_status'] = $this->computeMaintenanceStatus();
        return $data;
    }
}