<?php

namespace Modules\Payments\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\Core\Support\Concerns\LogsSystemActivity;

class Payment extends Model
{
    use LogsSystemActivity;

    protected $fillable = [
        'payable_type',
        'payable_id',
        'gateway',
        'status',
        'amount',
        'currency',
        'transaction_id',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'amount' => 'integer',
    ];

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }
}
