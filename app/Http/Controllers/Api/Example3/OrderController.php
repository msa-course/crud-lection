<?php

namespace App\Http\Controllers\Api\Example3;

use App\Actions\Orders\CreateOrderAction;
use App\Actions\Orders\DeleteOrderAction;
use App\Actions\Orders\ListOrdersAction;
use App\Actions\Orders\UpdateOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Example3\Orders\IndexOrderRequest;
use App\Http\Requests\Api\Example3\Orders\StoreOrderRequest;
use App\Http\Requests\Api\Example3\Orders\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    private const DEMO_CONTEXT = 'example3';

    public function index(ListOrdersAction $listOrdersAction, IndexOrderRequest $request): AnonymousResourceCollection
    {
        $orders = $listOrdersAction->execute($request->status(), $request->perPage(), self::DEMO_CONTEXT);

        return OrderResource::collection($orders);
    }

    public function store(CreateOrderAction $createOrderAction, StoreOrderRequest $request): JsonResponse
    {
        $payload = $request->validated();
        $payload['demo_context'] = self::DEMO_CONTEXT;

        $order = $createOrderAction->execute($payload);

        return OrderResource::make($order)
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateOrderAction $updateOrderAction, UpdateOrderRequest $request, int $id): OrderResource
    {
        $updatedOrder = $updateOrderAction->execute($id, $request->validated(), self::DEMO_CONTEXT);

        return OrderResource::make($updatedOrder);
    }

    public function destroy(int $id, DeleteOrderAction $deleteOrderAction): JsonResponse
    {
        $deleteOrderAction->execute($id, self::DEMO_CONTEXT);

        return response()->json([
            'message' => 'Order deleted.',
        ]);
    }
}
