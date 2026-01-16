@extends('Layouts.vuexy')

@section('title', 'Room Reservations')

@section('content')

@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}" />
@endpush

{{-- Success Notification --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ti ti-checks me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Error Notification --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="ti ti-alert-triangle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <table class="datatables-reservations table">
            <thead>
                <tr>
                    <th>Room Name</th>
                    <th>Faculty Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Purpose</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Add Reservation Modal -->
<div class="modal fade" id="addReservationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reserve Discussion Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addReservationForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="room_name" class="form-label">Room Name</label>
                        <select class="form-select" id="room_name" name="room_name" required>
                            <option value="">Select Room</option>
                            <option value="Discussion Room 1">Discussion Room 1</option>
                            <option value="Discussion Room 2">Discussion Room 2</option>
                            <option value="Discussion Room 3">Discussion Room 3</option>
                            <option value="Conference Room">Conference Room</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="reservation_date" class="form-label">Date</label>
                        <input type="text" class="form-control" id="reservation_date" name="reservation_date" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">Start Time</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">End Time</label>
                            <input type="time" class="form-control" id="end_time" name="end_time" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="purpose" class="form-label">Purpose</label>
                        <textarea class="form-control" id="purpose" name="purpose" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Reservation</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('page-scripts')
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>

<script>
    $(function () {
        var dt_reservations = $('.datatables-reservations');

        // Initialize Flatpickr
        $('#reservation_date').flatpickr({
            dateFormat: 'Y-m-d',
            minDate: 'today'
        });

        if (dt_reservations.length) {
            var table = dt_reservations.DataTable({
                ajax: {
                    url: '{{ route("room-reservation.json") }}',
                    type: 'GET',
                    error: function(xhr, error, code) {
                        console.log('AJAX Error:', xhr, error, code);
                    }
                },
                columns: [
                    { data: 'room_name' },
                    { data: 'faculty_name' },
                    { data: 'reservation_date' },
                    { data: 'time' },
                    { data: 'purpose' },
                    { data: 'status' },
                    { data: 'action', orderable: false, searchable: false }
                ],
                dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end"B>>' +
                    '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>' +
                    't<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                buttons: [
                    @if(auth()->user()->hasRole('faculty'))
                    {
                        text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Reserve Room</span>',
                        className: 'btn btn-primary waves-effect waves-light',
                        action: function () {
                            $('#addReservationModal').modal('show');
                        }
                    }
                    @endif
                ],
                responsive: true,
                processing: true,
                serverSide: true,
                pageLength: 10
            });

            $('div.head-label').html('<h5 class="card-title mb-0">Room Reservations</h5>');
        }

        // Handle form submission
        $('#addReservationForm').on('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                url: '{{ route("room-reservation.store") }}',
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#addReservationModal').modal('hide');
                        $('#addReservationForm')[0].reset();
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            confirmButtonText: 'OK',
                            showCancelButton: false,
                            showDenyButton: false
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong.',
                        confirmButtonText: 'OK',
                        showCancelButton: false,
                        showDenyButton: false
                    });
                }
            });
        });
    });

    function approveReservation(id) {
        Swal.fire({
            title: 'Approve Reservation?',
            text: "This will approve the room reservation request.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, approve it!',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'show-cancel-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/room-reservation/${id}/approve`,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Approved!',
                                text: response.message,
                                showCancelButton: false,
                                showDenyButton: false,
                                showConfirmButton: true,
                                confirmButtonText: 'OK'
                            });
                            $('.datatables-reservations').DataTable().ajax.reload();
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong.',
                            showCancelButton: false,
                            showDenyButton: false,
                            showConfirmButton: true,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    function rejectReservation(id) {
        Swal.fire({
            title: 'Reject Reservation?',
            text: "This will reject the room reservation request.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, reject it!',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'show-cancel-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/room-reservation/${id}/reject`,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Rejected!',
                                text: response.message,
                                showCancelButton: false,
                                showDenyButton: false,
                                showConfirmButton: true,
                                confirmButtonText: 'OK'
                            });
                            $('.datatables-reservations').DataTable().ajax.reload();
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong.',
                            showCancelButton: false,
                            showDenyButton: false,
                            showConfirmButton: true,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    function deleteReservation(id) {
        Swal.fire({
            title: 'Delete Reservation?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'show-cancel-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/room-reservation/${id}`,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                showCancelButton: false,
                                showDenyButton: false,
                                showConfirmButton: true,
                                confirmButtonText: 'OK'
                            });
                            $('.datatables-reservations').DataTable().ajax.reload();
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong.',
                            showCancelButton: false,
                            showDenyButton: false,
                            showConfirmButton: true,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }
</script>
@endpush
