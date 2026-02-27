<?php

namespace Alouspike\CmiPayment\Models;

use Illuminate\Database\Eloquent\Model;

class CmiTransaction extends Model
{
    protected $fillable = [
        'oid',
        'amount',
        'currency',
        'status',
        'proc_return_code',
        'auth_code',
        'trans_id',
        'hash_params',
        'client_ip',
        'card_brand',
        'masked_pan',
        'raw_request',
        'raw_response',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->setTable(config('cmi.table_name', 'cmi_transactions'));
    }

    protected $casts = [
        'raw_request' => 'array',
        'raw_response' => 'array',
        'amount' => 'decimal:2',
    ];

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isDeclined(): bool
    {
        return $this->status === 'declined';
    }

    public function isError(): bool
    {
        return $this->status === 'error';
    }

    public function scopeByOrderId($query, string $orderId)
    {
        return $query->where('oid', $orderId);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeDeclined($query)
    {
        return $query->where('status', 'declined');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
