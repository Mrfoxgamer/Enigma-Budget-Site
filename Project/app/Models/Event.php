php
// filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\app\Models\Event.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'name',
        'location',
        'event_date',
        'type',
        'profit_loss',
        'idea_from',
    ];

    protected $casts = [
        'event_date' => 'date',
        'profit_loss' => 'decimal:2',
    ];
}