<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddPositionRequest;
use App\Http\Requests\AddRequest;
use App\Http\Resources\OrderDetailResource;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WorkShift;
use App\Models\ShiftWorker;
use App\Models\StatusOrder;
use App\Models\Table;
use App\Models\Menu;
use App\Models\OrderMenu;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function or_create(Request $request)
    {
        $workShift = WorkShift::findOrFail($request->work_shift_id);
        if (!$workShift->active) {
            return response()->json([
                'error' => 'Смена не активна или не существует'
            ], 403);
        }
        $validated = $request->validate([
            'work_shift_id' => 'required|exists:work_shifts,id',
            'table_id' => 'required|exists:tables,id',
            'number_of_person' => 'required|integer|min:1'
        ]);

        $table = Table::find($request->table_id);
        $shiftWorker = ShiftWorker::where('work_shift_id', $request->work_shift_id)
            ->where('user_id', auth()->id())
            ->first();

        $order = Order::create([
            'table_id' => $request->table_id,
            'number_of_person' => $request->number_of_person,
            'shift_worker_id' => $shiftWorker->id ?? null,
            'status_order_id' => StatusOrder::where('code', 'taken')->first()->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $order->setRelation('table', $table);
        $order->setRelation('shiftWorker', $shiftWorker);
        $order->setRelation('statusOrder', StatusOrder::where('code', 'taken')->first());
        $order->setRelation('user', $shiftWorker->user ?? null);

        return new OrderResource($order);
    }
    
    public function or_check($id)
    {
        $order = Order::FindOrFail($id);
        return new OrderDetailResource($order);
    }
    public function or_change(WorkShift $id)
    {
        return 'заказ изменён';
    }
    public function or_delete($orderId, $id)
    {
        $order = Order::with(['workShift', 'status', 'user'])->find($orderId);
        if (!$order) {
            return response()->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Order not found'
                ]
            ], 404);
        }

        if (!$order->workShift->active) {
            return response()->json([
                'error' => [
                    'code' => 403,
                    'message' => 'Forbidden! You cannot change the order status of a closed shift!'
                ]
            ], 403);
        }

        $currentUser = auth()->user();
        if (!$order->user || $order->user->id !== $currentUser->id) {
            return response()->json([
                'error' => [
                    'code' => 403,
                    'message' => 'Forbidden! You did not accept this order!'
                ]
            ], 403);
        }

        $allowedStatuses = ['taken', 'preparing'];
        if (!in_array($order->status->code, $allowedStatuses)) {
            return response()->json([
                'error' => [
                    'code' => 403,
                    'message' => 'Forbidden! Cannot modify an order with this status'
                ]
            ], 403);
        }

        $orderMenu = OrderMenu::where('id', $id)
            ->where('order_id', $orderId)
            ->first();

        if (!$orderMenu) {
            return response()->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Position not found in this order'
                ]
            ], 404);
        }

        $orderMenu->delete();

        return response()->json([
            'data' => [
                'message' => 'Position successfully deleted',
                'order_id' => $orderId,
                'deleted_position_id' => $id
            ]
        ]);
    }

    public function or_position(AddPositionRequest $request, $orderId)
    {
        $order = Order::with(['workShift', 'status'])->find($orderId);
        if (!$order) {
            return response()->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Order not found'
                ]
            ], 404);
        }
        
        $workShift = $order->workShift;
        if (!$workShift->active) {
            return response()->json([
                'error' => [
                    'code' => 403,
                    'message' => 'Forbidden! You cannot change the order status of a closed shift!'
                ]
            ], 403);
        }

        $currentUser = auth()->user();
        if (!$order->user || $order->user->id !== $currentUser->id) {
            return response()->json([
                'error' => [
                    'code' => 403,
                    'message' => 'Forbidden! You did not accept this order!'
                ]
            ], 403);
        }

        $allowedStatuses = ['taken', 'preparing'];
        if (!in_array($order->status->code, $allowedStatuses)) {
            return response()->json([
                'error' => [
                    'code' => 403,
                    'message' => 'Forbidden! Cannot be added to an order with this status'
                ]
            ], 403);
        }

        $menuItem = Menu::find($request->menu_id);
        if (!$menuItem) {
            return response()->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Menu item not found'
                ]
            ], 404);
        }

        if ($request->count < 1 || $request->count > 10) {
            return response()->json([
                'error' => [
                    'code' => 422,
                    'message' => 'Count must be between 1 and 10'
                ]
            ], 422);
        }

        $orderMenu = new OrderMenu([
            'order_id' => $order->id,
            'menu_id' => $request->menu_id,
            'count' => $request->count
        ]);

        $orderMenu->save();

        $order->load('positions.menu', 'table', 'user', 'status');

        return new OrderDetailResource($order);
    }
    public function or_take()
    {
        return 'просмотр заказов текущей смены';
    }
}
