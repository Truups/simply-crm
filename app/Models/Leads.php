<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\LeadsStatus;
use App\Enums\Source;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Leads extends Model
{
    use HasFactory;
    protected $fillable = [
        'lead',
        'company_name',
        'email',
        'phone',
        'source',
        'status',
        'assigned_to',
        'customer_code',
        'description'
    ];

    protected function casts(): array
    {
        return [
            'status' => LeadsStatus::class,
            'source' => Source::class
        ];
    }

    public function assignedTo(): BelongsTo {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function customerLeads(): BelongsTo{
        return $this->belongsTo(Customer::class, 'customer_code');
    }
}
