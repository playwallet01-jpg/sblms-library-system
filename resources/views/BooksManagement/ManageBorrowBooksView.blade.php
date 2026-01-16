@extends('Layouts.vuexy')

@section('title', 'Borrowed Books Requests')

@section('content')

@push('page-styles')

<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />

<link rel="stylesheet" href="{{ asset('assets/vendor/libs/spinkit/spinkit.css') }}" />

<style>
    #page-loader.hidden {
        display: none !important;
    }
</style>

@endpush

{{--  Success Notification --}}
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

<!-- Page Loader (Spinkit Circle) -->
<div id="page-loader" class="d-flex justify-content-center align-items-center position-fixed top-0 start-0 w-100 h-100 hidden" style="z-index: 1050; background-color: rgba(0, 0, 0, 0.5);">
    <div class="sk-circle sk-primary">
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
        <div class="sk-circle-dot"></div>
    </div>
</div>
    
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pending Borrow Requests</h5>
    </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="borrowBooksTable" class="table table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Book Title</th>
                            <th>Requested By</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Requested At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
</div>
@endsection

@push('page-scripts')
    {{-- SweetAlert --}}
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>

    <script>
        
        $(document).ready(function () {
            // Ensure loader is hidden initially
            $('#page-loader').addClass('hidden');
        });

    </script>

    <script>
        $(function() {
            var borrowTable = $('#borrowBooksTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('borrow-books.json') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'book_title', name: 'book.book_title' },
                    { data: 'user_name', name: 'user.fullname' },
                    { data: 'role', name: 'user.role' },
                    { data: 'status', name: 'status' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            // Auto-refresh table every 30 seconds for real-time updates
            setInterval(function() {
                borrowTable.ajax.reload(null, false); // false = don't reset pagination
            }, 30000);

            // optional: confirmation for approve with return date
            $(document).on('submit', '.approve-form', function(e) {
                e.preventDefault();
                let form = this;
                
                Swal.fire({
                    title: "Approve Borrow Request",
                    html: `
                        <p>Set the return date for this book:</p>
                        <input type="date" id="return_date" class="swal2-input" min="${new Date().toISOString().split('T')[0]}" required>
                    `,
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Approve",
                    cancelButtonText: "Cancel",
                    customClass: {
                        popup: 'show-cancel-btn'
                    },
                    preConfirm: () => {
                        const returnDate = document.getElementById('return_date').value;
                        if (!returnDate) {
                            Swal.showValidationMessage('Please select a return date');
                            return false;
                        }
                        return returnDate;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Add return date to form
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'return_date';
                        input.value = result.value;
                        form.appendChild(input);
                        
                        form.submit();
                        $('#page-loader').removeClass('hidden');
                    }
                });
            });
        });

        // Reject borrow request with reason
        function rejectBorrow(id, bookTitle) {
            Swal.fire({
                title: 'Reject Borrow Request?',
                html: `<p>Rejecting request for: <strong>${bookTitle}</strong></p>`,
                input: 'textarea',
                inputLabel: 'Reason for rejection (will be sent to the student)',
                inputPlaceholder: 'Enter reason for rejection...',
                inputAttributes: {
                    'aria-label': 'Reason for rejection'
                },
                showCancelButton: true,
                confirmButtonText: 'Yes, reject it!',
                cancelButtonText: 'Cancel',
                customClass: {
                    popup: 'show-cancel-btn'
                },
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please provide a reason for rejection';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#page-loader').removeClass('hidden');
                    $.ajax({
                        url: `/borrow-books/${id}/reject`,
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        data: {
                            reason: result.value
                        },
                        success: function(response) {
                            $('#page-loader').addClass('hidden');
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Rejected!',
                                    text: response.message,
                                    showCancelButton: false,
                                    showDenyButton: false,
                                    showConfirmButton: true,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    $('#borrowBooksTable').DataTable().ajax.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message,
                                    showCancelButton: false,
                                    showDenyButton: false,
                                    showConfirmButton: true,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr) {
                            $('#page-loader').addClass('hidden');
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to reject request',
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
