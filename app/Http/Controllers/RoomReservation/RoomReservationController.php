<?php

namespace App\Http\Controllers\RoomReservation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomReservation;
use App\Http\Controllers\Notifications\NotificationController;
use Illuminate\Support\Facades\Auth;
use App\Models\RegisteredUsers;

class RoomReservationController extends Controller
{
    public function index()
    {
        return view('RoomReservation.RoomReservationView');
    }

    public function getReservations(Request $request)
    {
        $user = auth()->user();
        
        $query = RoomReservation::with('user');

        if ($user->hasRole('faculty')) {
            $query->where('user_id', $user->id);
        }

        $totalData = $query->count();

        if ($search = $request->input('search.value')) {
            $query->where(function($q) use ($search) {
                $q->where('room_name', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%");
            });
        }

        $totalFiltered = $query->count();

        $reservations = $query
            ->offset($request->input('start'))
            ->limit($request->input('length'))
            ->orderBy('reservation_date', 'desc')
            ->get();

        $data = $reservations->map(function ($reservation) use ($user) {
            $statusBadge = [
                'pending' => 'badge rounded-pill bg-warning text-dark',
                'approved' => 'badge rounded-pill bg-success',
                'rejected' => 'badge rounded-pill bg-danger',
                'completed' => 'badge rounded-pill bg-secondary'
            ];

            $actions = '<div class="dropdown">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="ti ti-dots-vertical"></i>
                </button>
                <div class="dropdown-menu">';

            if ($user->hasRole('super-admin') && $reservation->status === 'pending') {
                $actions .= '<a class="dropdown-item" href="javascript:void(0);" onclick="approveReservation(' . $reservation->id . ')">
                    <i class="ti ti-check me-1"></i> Approve
                </a>
                <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="rejectReservation(' . $reservation->id . ')">
                    <i class="ti ti-x me-1"></i> Reject
                </a>';
            }

            $actions .= '<a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteReservation(' . $reservation->id . ')">
                <i class="ti ti-trash me-1"></i> Delete
            </a>
            </div></div>';

            return [
                'room_name' => $reservation->room_name,
                'faculty_name' => $reservation->user->fullname ?? 'N/A',
                'reservation_date' => $reservation->reservation_date->format('Y-m-d'),
                'time' => $reservation->start_time . ' - ' . $reservation->end_time,
                'purpose' => $reservation->purpose ?? 'N/A',
                'status' => '<span class="badge ' . ($statusBadge[$reservation->status] ?? 'bg-label-secondary') . '">' . ucfirst($reservation->status) . '</span>',
                'action' => $actions
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_name' => 'required|string',
            'reservation_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'purpose' => 'nullable|string',
        ]);

        $reservation = RoomReservation::create([
            'user_id' => auth()->id(),
            'room_name' => $request->room_name,
            'reservation_date' => $request->reservation_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'purpose' => $request->purpose,
            'status' => 'pending',
        ]);

        $admins = RegisteredUsers::whereHas('roles', function($q) {
            $q->where('name', 'super-admin');
        })->get();

        foreach ($admins as $admin) {
            NotificationController::createNotification(
                $admin->id,
                'reserve',
                'New Room Reservation',
                auth()->user()->fullname . ' has requested to reserve ' . $request->room_name,
                $reservation->id,
                'room_reservation'
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Room reservation created successfully!'
        ]);
    }

    public function approve($id)
    {
        $reservation = RoomReservation::findOrFail($id);
        $reservation->status = 'approved';
        $reservation->save();

        NotificationController::createNotification(
            $reservation->user_id,
            'reserve',
            'Room Reservation Approved',
            'Your reservation for ' . $reservation->room_name . ' has been approved',
            $reservation->id,
            'room_reservation'
        );

        return response()->json([
            'success' => true,
            'message' => 'Reservation approved successfully!'
        ]);
    }

    public function reject($id)
    {
        $reservation = RoomReservation::findOrFail($id);
        $reservation->status = 'rejected';
        $reservation->save();

        NotificationController::createNotification(
            $reservation->user_id,
            'reserve',
            'Room Reservation Rejected',
            'Your reservation for ' . $reservation->room_name . ' has been rejected',
            $reservation->id,
            'room_reservation'
        );

        return response()->json([
            'success' => true,
            'message' => 'Reservation rejected successfully!'
        ]);
    }

    public function destroy($id)
    {
        $reservation = RoomReservation::findOrFail($id);
        $reservation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reservation deleted successfully!'
        ]);
    }
}
