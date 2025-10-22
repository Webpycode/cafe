<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserAddRequest;
use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\WorkShiftRequest;
use App\Http\Resources\OrderDetailResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\WorkShift;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\ApiException;
use Illuminate\Support\Facades\Validator;
use App\Models\ShiftWorker;

class UserController extends Controller
{
    public function index()
    {
        return UserResource::collection(User::all());
    }
    public function show(User $user)
    {
        return $user;
    }
    public function store(UserAddRequest $userRequest)
    {
        $user = User::create([
            'photo_file' => $userRequest->photo_file ? $userRequest->photo_file->store('photos'): null, ] + $userRequest->all()
        );
        return response()->json([
            'data'=>[
                'id'=>$user->id,
                'status' =>'created'
            ]
        ])->setStatusCode(201,'Created');
    }
    public function store_ws(Request $request)
    {
        $workShift = WorkShift::all();

        $formattedData = $workShift->map(function ($shift) {
            return [
                'id' => $shift->id,
                'start' => $shift->start,
                'end' => $shift->end,
                'active' => $shift->active,
            ];
        });

        return response()->json([
            'data' => $formattedData
        ]);
    }
    public function ws_open($workShiftId)
    {
        $workShift = WorkShift::find($workShiftId);
        if (!$workShift) {
            return response()->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Workshift not found'
                ]
            ], 404);
        }
        $activeShift = WorkShift::where('active', true)->first();
        if ($activeShift && $activeShift->id != $workShiftId) {
            return response()->json([
                'error' => [
                    'code' => 403,
                    'message' => 'Another workshift is open'
                ]
            ], 403);
        }

        if ($workShift->active) {
            return response()->json([
                'error' => [
                    'code' => 403,
                    'message' => 'This workshift is open now'
                ]
            ], 403);
        }
        $workShift->update([
            'active' => true,
            'start' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'data' => [
                'id' => $workShift->id,
                'start' => $workShift->start,
                'end' => $workShift->end,
                'active' => $workShift->active,
                'status' => 'opened'
            ]
        ]);
    }
    public function ws_close($workShiftId)
    {
        $workShift = WorkShift::find($workShiftId);
        if (!$workShift) {
            return response()->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Workshift not found'
                ]
            ], 404);
        }

        if (!$workShift->active) {
            return response()->json([
                'error' => [
                    'code' => 403,
                    'message' => 'Workshift is closed'
                ]
            ], 403);
        }
        $workShift->update([
            'active' => false,
            'end' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'data' => [
                'id' => $workShift->id,
                'start' => $workShift->start,
                'end' => $workShift->end,
                'active' => $workShift->active,
                'status' => 'closed'
            ]
        ]);
    }
    public function ws_user(Request $request, $workShiftId)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);

        $workShift = WorkShift::find($workShiftId);
        if (!$workShift) {
            return response()->json([
                'error' => [
                    'code' => 404,
                    'message' => 'Work shift not found!'
                ]
            ], 404);
        }

        $existingWorker = ShiftWorker::where('work_shift_id', $workShiftId)
            ->where('user_id', $validated['user_id'])
            ->first();

        if ($existingWorker) {
            return response()->json([
                'error' => [
                    'code' => 403,
                    'message' => 'Forbidden. The worker is already on shift!'
                ]
            ], 403);
        }

        $shiftWorker = ShiftWorker::create([
            'work_shift_id' => $workShiftId,
            'user_id' => $validated['user_id']
        ]);

        return response()->json([
            'data' => [
                'user_id' => $shiftWorker->user_id,
                'status' => 'added'
            ]
        ], 201);
    }
    public function ws_order($id)
    {
        $workShift = WorkShift::with([
            'orders.table',
            'orders.user',
            'orders.status',
            'orders.orderMenus.menu'
        ])->findOrFail($id);

        return new WorkShiftResource($workShift);
    }
    public function ws_ord(WorkShiftRequest $request)
    {
        $workShift = WorkShift::create([
            'start' => $request->start,
            'end' => $request->end,
        ]);
        
        return response()->json([
            'data' => [
                'id' => $workShift->id,
                'status' => 'created',
                'start' => $workShift->start,
                'end' => $workShift->end
            ]
        ])->setStatusCode(201, 'Created');
    }

    public function login(UserLoginRequest $request)
    {
        $user = User::where([
            'login' => $request->login,
            'password' => $request->password,
        ])->first();
        if (!$user) {
            throw new ApiException(401, 'Authentification failed');
        }
        $user->api_token = Str::random(25);
        $user->save();
        return response()->json([
            'data' => [
                'user_token' => $user->generateToken(),
                'role_id' => $user->role_id
            ]
        ]);
    }

    public function logout()
    {
        Auth::user()->logout();
        return [
            'data' => [
                'message' => 'logout'
            ]
        ];
    }
}
