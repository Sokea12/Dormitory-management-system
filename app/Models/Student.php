<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function roomAssignment()
    {
        return $this->hasOne(RoomAssignment::class);
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
