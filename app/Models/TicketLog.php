<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketLog extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'ticket_logs';

    public $incrementing = false;
    protected $keyType = 'string';

    //fillable
    protected $fillable = [
        'ticket_id',
        'action',
        'changes',
    ];
    protected $casts = [
        'changes' => 'array', 
    ];

    //cast attribute
    protected function casts(): array
    {
        return [
            'changes' => 'array',
        ];
    }

    //RELATION: ticket
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
