@extends('Layouts.vuexy')

@section('title', 'Collection')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
@endpush

<div class="card-datatable table-responsive pt-0">
    <table class="datatables-basic table">
        <thead>
            <tr>
                <th>Accession Number</th>
                <th>Call Number</th>
                <th>Total No. of Copy</th>
                <th>Copies Not Checked Out</th>
                <th>Title : Subtitle</th>
                <th>Author</th>
                <th>Book Status</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>
</div>

@endsection

@push('page-scripts')
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>

<script>
function formatISBN(isbn) {
    if (!isbn) return '';
    let digits = isbn.replace(/[-\s]/g, '');

    if (digits.length === 10) {
        return digits.replace(/(\d{1})(\d{3})(\d{5})(\d{1})/, '$1-$2-$3-$4');
    } else if (digits.length === 13) {
        return digits.replace(/(\d{3})(\d{1})(\d{2})(\d{6})(\d{1})/, '$1-$2-$3-$4-$5');
    } else {
        return isbn;
    }
}

$(function () {
    var dt_basic_table = $('.datatables-basic');

    if (dt_basic_table.length) {
        var table = dt_basic_table.DataTable({
            ajax: {
                url: '{{ route("books-management.json") }}',
                type: 'GET',
                data: function (d) {
                    d.status = $('#status-filter').val();
                },
                error: function(xhr, error, code) {
                    console.log('AJAX Error:', xhr, error, code);
                    alert('Error loading data: ' + xhr.responseText);
                }
            },
            columns: [
                { 
                    data: 'accession_number',
                    render: function(data, type, row) {
                        return data || '<span class="text-muted">N/A</span>';
                    }
                },
                { 
                    data: 'call_number',
                    render: function(data, type, row) {
                        if (data) {
                            return data;
                        } else if (row.dewey_classification || row.author_code || row.copyright_year) {
                            // Build call number from components
                            let parts = [];
                            if (row.dewey_classification) parts.push(row.dewey_classification);
                            if (row.author_code) parts.push(row.author_code);
                            if (row.copyright_year) parts.push(row.copyright_year);
                            return parts.join(' ');
                        }
                        return '<span class="text-muted">N/A</span>';
                    }
                },
                { 
                    data: 'total_copies',
                    render: function(data, type, row) {
                        return data || '1';
                    }
                },
                { 
                    data: 'copies_available',
                    render: function(data, type, row) {
                        return data || '1';
                    }
                },
                { 
                    data: 'full_title',
                    render: function(data, type, row) {
                        if (row.subtitle) {
                            return '<strong>' + row.book_title + '</strong> : ' + row.subtitle;
                        }
                        return '<strong>' + row.book_title + '</strong>';
                    }
                },
                { data: 'book_author' },
                { 
                    data: 'book_status',
                    render: function(data, type, row) {
                        let badgeClass = data === 'Available' ? 'bg-success' : (data === 'Borrowed' ? 'bg-warning' : 'bg-secondary');
                        return '<span class="badge ' + badgeClass + '">' + data + '</span>';
                    }
                },
                {   // ✅ Action Dropdown only
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row) {
                        return `
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light dropdown-toggle" 
                                        type="button" 
                                        id="dropdownMenuButton${row.book_id}" 
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false">
                                    <i class="ti ti-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton${row.book_id}">
                                    <li>
                                        <a class="dropdown-item" href="/books-management/${row.book_id}/edit">
                                            <i class="ti ti-edit me-1"></i> Edit
                                        </a>
                                    </li>
                                    <li>
                                        <button class="dropdown-item text-danger delete-btn" data-id="${row.book_id}">
                                            <i class="ti ti-trash me-1"></i> Delete
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        `;
                    }
                }
            ],
            dom: '<"card-header flex-column flex-md-row align-items-center"<"head-label text-center"><"dt-filter-status me-auto"><"dt-action-buttons text-end"B>>' +
                '<"row"<"col-sm-14 col-md-6"l><"col-sm-14 col-md-6 d-flex justify-content-center justify-content-md-end"f>>' +
                't<"row"<"col-sm-14 col-md-6"i><"col-sm-14 col-md-6"p>>',
            buttons: [
                {
                    extend: 'collection',
                    className: 'btn btn-label-primary dropdown-toggle me-2 waves-effect waves-light',
                    text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            className: 'btn btn-success',
                            text: 'Export to Excel',
                            title: 'Books List',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            className: 'btn btn-danger',
                            text: 'Export to PDF',
                            title: 'Books List',
                            orientation: 'landscape',
                            pageSize: 'A4',
                            exportOptions: {
                                columns: ':visible'
                            }
                        }
                    ]
                },
                {
                    text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Add Book</span>',
                    className: 'btn btn-primary waves-effect waves-light me-2',
                    action: function () {
                        window.location.href = '{{ route("books-management.create") }}';
                    }
                },
                {
                    text: '<i class="ti ti-camera me-sm-1"></i> <span class="d-none d-sm-inline-block">Add Book (OCR)</span>',
                    className: 'btn btn-primary waves-effect waves-light me-2',
                    action: function () {
                        window.location.href = '{{ route("books-management.ocr") }}';
                    }
                },
                {
                    text: '<i class="ti ti-barcode me-sm-1"></i> <span class="d-none d-sm-inline-block">Add Book (ISBN)</span>',
                    className: 'btn btn-primary waves-effect waves-light',
                    action: function () {
                        window.location.href = '{{ route("books-management.isbnscanner") }}';
                    }
                }
            ],
            responsive: true,
            processing: true,
            serverSide: true,
            pageLength: 10
        });

        // Status filter
        $('div.dt-filter-status').html(` 
            <label for="status-filter" class="me-2 mb-0" style="line-height: 38px;">Filter by Status:</label>
            <select id="status-filter" class="form-select form-select-sm" style="width: 180px; display: inline-block;">
                <option value="active" selected>Active Books</option>
                <option value="removed">Removed Books</option>
                <option value="all">All Books</option>
            </select>
        `);

        $('#status-filter').on('change', function () {
            table.ajax.reload(null, false);
        });
    }
});

// Delete (soft delete)
$(document).on('click', '.delete-btn', function () {
    let bookId = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: "This will permanently delete the book.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'show-cancel-btn'
        }
    }).then(function (result) {
        if (result.isConfirmed) {
            $.ajax({
                url: '/books-management/' + bookId,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Removed!',
                            text: 'The book has been removed.',
                            showCancelButton: false,
                            showDenyButton: false,
                            showConfirmButton: true,
                            confirmButtonText: 'OK'
                        });
                        $('.datatables-basic').DataTable().ajax.reload(null, false);
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong. Please try again.',
                        showCancelButton: false,
                        showDenyButton: false,
                        showConfirmButton: true,
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    });
});
</script>
@endpush
