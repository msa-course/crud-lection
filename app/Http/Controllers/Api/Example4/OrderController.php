<?php

namespace App\Http\Controllers\Api\Example4;

use App\Actions\Orders\CreateOrderWithOutboxAction;
use App\Actions\Orders\DeleteOrderAction;
use App\Actions\Orders\ListOrdersAction;
use App\Actions\Orders\UpdateOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Example4\Orders\IndexOrderRequest;
use App\Http\Requests\Api\Example4\Orders\StoreOrderRequest;
use App\Http\Requests\Api\Example4\Orders\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    private const DEMO_CONTEXT = 'example4';

    public function index(ListOrdersAction $listOrdersAction, IndexOrderRequest $request): AnonymousResourceCollection
    {
        $orders = $listOrdersAction->execute($request->status(), $request->perPage(), self::DEMO_CONTEXT);

        return OrderResource::collection($orders);
    }

    public function store(CreateOrderWithOutboxAction $action, StoreOrderRequest $request): JsonResponse
    {
        $order = $action->execute($request->validated());

        return OrderResource::make($order)
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateOrderAction $action, UpdateOrderRequest $request, int $id): OrderResource
    {
        $updatedOrder = $action->execute($id, $request->validated(), self::DEMO_CONTEXT);

        return OrderResource::make($updatedOrder);
    }

    public function destroy(DeleteOrderAction $action, int $id): JsonResponse
    {
        $action->execute($id, self::DEMO_CONTEXT);

        return response()->json([
            'message' => 'Order deleted.',
        ]);
    }
}
