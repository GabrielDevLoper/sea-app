<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerStatusUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'old_situation',
        'new_situation',
        'reason',
        'updated_by_user_id',
        'is_api_sync',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function updatingUser()
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }
}
