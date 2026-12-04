<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomSchedule extends Model
{
    protected $fillable = [
        'room_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'mata_kuliah',
        'kegiatan',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
