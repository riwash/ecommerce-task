<?php

namespace App\Http\Controllers\Api;

use Throwable;
use Illuminate\Http\Request;
use App\Services\OrderService;
use App\Models\Ecommerce\Order;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ecommerce\OrderRequest;
use App\Http\Resources\Ecommerce\OrderResource;
use App\Http\Requests\Ecommerce\OrderStatusRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;


class OrderController extends Controller
{
    public function __construct(private OrderService $service) {}

    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->when($request->status, fn($q) => $q->where('order_status', $request->status))
            ->latest()
            ->paginate(10);

        return OrderResource::collection($orders);
    }

    public function store(OrderRequest $request)
    {
        try {
            $total = $this->service->calculateTotal($request->order_items);

            $order = $request->user()->orders()->create([
                'customer_name' => $request->customer_name,
                'order_items'   => $request->order_items,
                'total_amount' => $total
            ]);

            return new OrderResource($order);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Failed to store order',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    public function show($id)
    {
        try {
            $order = Order::findOrFail($id);

            return new OrderResource($order);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 422);
        }
    }
    public function update(OrderRequest $request, Order $order)
    {
        try {

            $total = $this->service->calculateTotal($request->order_items);

            $order->update([
                'customer_name' => $request->customer_name,
                'order_items'   => $request->order_items,
                'total_amount' => $total
            ]);

            return new OrderResource($order);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Failed to update order',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->json(['message' => 'Order deleted']);
    }

    public function updateStatus(OrderStatusRequest $request, $id)
    {
        try {
            // Find order by ID
            $order = Order::findOrFail($id); // throws ModelNotFoundException if not found

            // Validate status transition
            $this->service->validateStatusTransition($order, $request->status);

            // Update order status
            $order->update(['order_status' => $request->status]);

            return new OrderResource($order);
        } catch (ModelNotFoundException $e) {
            // Order not found
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        } catch (Throwable $e) {
            // Any other error
            return response()->json([
                'message' => 'Error updating order status',
                'error'   => $e->getMessage()
            ], 422);
        }
    }
}
