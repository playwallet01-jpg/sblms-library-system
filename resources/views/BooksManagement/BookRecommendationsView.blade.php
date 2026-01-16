@extends('Layouts.vuexy')

@section('title', 'Book Recommendations')

@section('content')

@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
@endpush

<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <table class="datatables-recommendations table">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Publisher</th>
                    @role('super-admin')
                    <th>Recommended By</th>
                    @endrole
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Date</th>
                    @role('super-admin')
                    <th>Action</th>
                    @endrole
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Add Recommendation Modal (Faculty Only) -->
@hasrole('faculty')
<div class="modal fade" id="addRecommendationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Recommend a Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addRecommendationForm">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="book_title" class="form-label">Book Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="book_title" name="book_title" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="book_author" class="form-label">Author</label>
                            <input type="text" class="form-control" id="book_author" name="book_author">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="book_isbn" class="form-label">ISBN</label>
                            <input type="text" class="form-control" id="book_isbn" name="book_isbn">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="publisher" class="form-label">Publisher</label>
                            <input type="text" class="form-control" id="publisher" name="publisher">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="publication_year" class="form-label">Publication Year</label>
                            <input type="number" class="form-control" id="publication_year" name="publication_year" 
                                   min="1900" max="{{ date('Y') + 1 }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason for Recommendation</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" 
                                  placeholder="Why do you recommend this book for the library?"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Recommendation</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endhasrole

@endsection

@push('page-scripts')
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>

<script>
$(function () {
    var dt_recommendations = $('.datatables-recommendations');

    if (dt_recommendations.length) {
        var table = dt_recommendations.DataTable({
            ajax: {
                url: '{{ route("book-recommendations.json") }}',
                type: 'GET'
            },
            columns: [
                { data: 'book_title' },
                { data: 'book_author' },
                { data: 'book_isbn' },
                { data: 'publisher' },
                @role('super-admin')
                { data: 'faculty_name' },
                @endrole
                { data: 'reason' },
                { data: 'status' },
                { data: 'created_at' },
                @role('super-admin')
                { data: 'action', orderable: false, searchable: false }
                @endrole
            ],
            dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end"B>>' +
                '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>' +
                't<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
            buttons: [
                @hasrole('faculty')
                {
                    text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Recommend Book</span>',
                    className: 'btn btn-primary waves-effect waves-light',
                    action: function () {
                        $('#addRecommendationModal').modal('show');
                    }
                }
                @endhasrole
            ],
            responsive: true,
            processing: true,
            serverSide: true,
            pageLength: 10
        });

        $('div.head-label').html('<h5 class="card-title mb-0">Book Recommendations</h5>');
    }

    // Handle form submission
    $('#addRecommendationForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("book-recommendations.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#addRecommendationModal').modal('hide');
                    $('#addRecommendationForm')[0].reset();
                    table.ajax.reload();
                    Swal.fire('Success!', response.message, 'success');
                }
            },
            error: function(xhr) {
                Swal.fire('Error!', 'Something went wrong.', 'error');
            }
        });
    });
});

function approveRecommendation(id) {
    Swal.fire({
        title: 'Approve Recommendation?',
        text: "This will approve the book recommendation.",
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
                url: `/book-recommendations/${id}/approve`,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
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
                        $('.datatables-recommendations').DataTable().ajax.reload();
                    }
                }
            });
        }
    });
}

function rejectRecommendation(id) {
    Swal.fire({
        title: 'Reject Recommendation?',
        input: 'textarea',
        inputLabel: 'Reason for rejection (optional)',
        inputPlaceholder: 'Enter reason...',
        showCancelButton: true,
        confirmButtonText: 'Yes, reject it!',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'show-cancel-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/book-recommendations/${id}/reject`,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                data: { reason: result.value },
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
                        $('.datatables-recommendations').DataTable().ajax.reload();
                    }
                }
            });
        }
    });
}
</script>
@endpush
