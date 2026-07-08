<?php

namespace Modules\Payments\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Repositories\EloquentBaseRepository;
use Modules\Payments\Models\Payment;

class EloquentPaymentRepository extends EloquentBaseRepository implements PaymentRepositoryInterface
{
    public function __construct(Payment $model)
    {
        parent::__construct($model);
    }

    public function forPayable(Model $payable): Collection
    {
        return $this->model->newQuery()
            ->where('payable_type', $payable->getMorphClass())
            ->where('payable_id', $payable->getKey())
            ->latest()
            ->get();
    }
}
