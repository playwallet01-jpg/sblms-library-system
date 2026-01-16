@extends('Layouts.vuexy')

@section('title', 'Borrowed Books Requests')

@section('content')

@push('page-styles')

<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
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

{{-- spinner --}}
@include('components.loader');
    
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Approved Borrow Books</h5>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exportModal">
                <i class="ti ti-download me-1"></i> Export to Excel
            </button>
        </div>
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
                            <th>Due At</th>
                            <th>Days</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Borrowed Books</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="exportForm" action="{{ route('borrow-books.export') }}" method="GET">
                <div class="modal-body">
                    <p class="text-muted mb-3">Filter the export by grade level and/or role. Leave blank to export all.</p>
                    
                    <div class="mb-3">
                        <label for="exportGradeLevel" class="form-label">Filter by Grade/Year Level</label>
                        <select class="form-select" id="exportGradeLevel" name="grade_level">
                            <option value="">All Grade Levels</option>
                            <option value="Grade 7">Grade 7</option>
                            <option value="Grade 8">Grade 8</option>
                            <option value="Grade 9">Grade 9</option>
                            <option value="Grade 10">Grade 10</option>
                            <option value="Grade 11">Grade 11</option>
                            <option value="Grade 12">Grade 12</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="exportRole" class="form-label">Filter by Role</label>
                        <select class="form-select" id="exportRole" name="role">
                            <option value="">All Roles</option>
                            <option value="Student">Student</option>
                            <option value="Faculty">Faculty</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-download me-1"></i> Download Excel
                    </button>
                </div>
            </form>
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
            var approvedTable = $('#borrowBooksTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('borrow-books.approved.json') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'book_title', name: 'book.book_title' },
                    { data: 'user_name', name: 'user.fullname' },
                    { data: 'role', name: 'user.role' },
                    { data: 'status', name: 'status' },
                    { data: 'due_date', name: 'due_date' },
                    { data: 'days_left', name: 'daysRemaining'}, 
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            // Auto-refresh table every 30 seconds for real-time updates
            setInterval(function() {
                approvedTable.ajax.reload(null, false); // false = don't reset pagination
            }, 30000);

            $(document).on('submit', '.approve-form', function(e) {
                    e.preventDefault();
                    let form = this;

                    Swal.fire({
                        title: "Mark as Completed?",
                        text: "Are you sure you want to complete this borrow? The book will be marked as available again.",
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonText: "Yes, complete it!",
                        cancelButtonText: "Cancel",
                        customClass: {
                            popup: 'show-cancel-btn'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#page-loader').removeClass('hidden');

                            $.ajax({
                                url: form.action,
                                method: 'DELETE',
                                data: {
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    $('#page-loader').addClass('hidden');
                                    if (response.success) {
                                        Swal.fire({
                                            title: "Completed!",
                                            text: response.message,
                                            icon: "success",
                                            showCancelButton: false,
                                            showDenyButton: false,
                                            showConfirmButton: true,
                                            confirmButtonText: "OK"
                                        });
                                        $('#borrowBooksTable').DataTable().ajax.reload(null, false); // refresh table
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: response.message,
                                            confirmButtonText: 'OK',
                                            showCancelButton: false,
                                            showDenyButton: false
                                        });
                                    }
                                },
                                error: function(xhr) {
                                    $('#page-loader').addClass('hidden');
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Something went wrong while completing.',
                                        confirmButtonText: 'OK',
                                        showCancelButton: false,
                                        showDenyButton: false
                                    });
                                }
                            });
                        }
                    });
                });

        });
    </script>
@endpush
