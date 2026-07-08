<?php

namespace Modules\Payments\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Core\Http\Controllers\Api\BaseApiController;
use Modules\Payments\Http\Resources\PaymentResource;
use Modules\Payments\Repositories\PaymentRepositoryInterface;

class PaymentController extends BaseApiController
{
    public function __construct(protected PaymentRepositoryInterface $payments) {}

    public function index(Request $request)
    {
        return api_success(PaymentResource::collection($this->payments->forPayable($request->user())));
    }
}
