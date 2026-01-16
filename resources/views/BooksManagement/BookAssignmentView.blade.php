@extends('Layouts.vuexy')

@section('title', 'Assign Book to Student')

@section('content')

@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
@endpush

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Assign Book to Student (In-Person Borrowing)</h5>
                <small class="text-muted">Scan or search for a book, then assign it to a student</small>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Book Search Section -->
                    <div class="col-md-6 mb-4">
                        <h6 class="fw-bold mb-3"><i class="ti ti-book me-2"></i>Step 1: Find Book</h6>
                        <div class="input-group mb-3">
                            <button class="btn btn-outline-secondary" type="button" id="startScannerBtn" title="Scan Barcode">
                                <i class="ti ti-scan"></i>
                            </button>
                            <input type="text" class="form-control" id="bookSearchInput" 
                                   placeholder="Scan barcode or enter ISBN/Accession Number" autofocus>
                            <button class="btn btn-primary" type="button" id="searchBookBtn">
                                <i class="ti ti-search"></i> Search
                            </button>
                        </div>
                        
                        <!-- Barcode Scanner Modal -->
                        <div id="scannerModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999;">
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 90%; max-width: 600px; background: white; border-radius: 8px; padding: 20px;">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Scan Barcode</h5>
                                    <button type="button" id="closeScannerBtn" class="btn-close"></button>
                                </div>
                                <div id="scannerContainer" style="position: relative;">
                                    <video id="scannerVideo" autoplay playsinline style="width: 100%; border-radius: 8px;"></video>
                                </div>
                                <div class="alert alert-info mt-3 mb-0">
                                    <i class="ti ti-info-circle me-2"></i>Position the barcode within the camera view
                                </div>
                            </div>
                        </div>
                        
                        <!-- Book Details Card -->
                        <div class="card bg-light d-none" id="bookDetailsCard">
                            <div class="card-body">
                                <div class="d-flex align-items-start">
                                    <img id="bookImage" src="" alt="Book Cover" class="rounded me-3" 
                                         style="width: 80px; height: 100px; object-fit: cover;">
                                    <div>
                                        <h6 class="mb-1" id="bookTitle"></h6>
                                        <p class="mb-1 text-muted small" id="bookAuthor"></p>
                                        <p class="mb-1 small"><strong>ISBN:</strong> <span id="bookIsbn"></span></p>
                                        <p class="mb-1 small"><strong>Call Number:</strong> <span id="bookCallNumber"></span></p>
                                        <span class="badge" id="bookStatus"></span>
                                    </div>
                                </div>
                                <input type="hidden" id="selectedBookId">
                            </div>
                        </div>
                    </div>

                    <!-- Student Search Section -->
                    <div class="col-md-6 mb-4">
                        <h6 class="fw-bold mb-3"><i class="ti ti-user me-2"></i>Step 2: Find Student</h6>
                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class="ti ti-id"></i></span>
                            <input type="text" class="form-control" id="studentSearchInput" 
                                   placeholder="Enter Student/Faculty No. or Name">
                            <button class="btn btn-primary" type="button" id="searchStudentBtn">
                                <i class="ti ti-search"></i> Search
                            </button>
                        </div>
                        
                        <!-- Student Search Results -->
                        <div class="list-group d-none" id="studentSearchResults">
                        </div>

                        <!-- Selected Student Card -->
                        <div class="card bg-light d-none" id="studentDetailsCard">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1" id="studentName"></h6>
                                        <p class="mb-1 small"><strong>ID:</strong> <span id="studentNo"></span></p>
                                        <p class="mb-1 small"><strong>Email:</strong> <span id="studentEmail"></span></p>
                                        <p class="mb-0 small"><strong>Grade/Year:</strong> <span id="studentGrade"></span></p>
                                    </div>
                                    <span class="badge bg-primary" id="studentRole"></span>
                                </div>
                                <input type="hidden" id="selectedStudentId">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assign Button -->
                <div class="row">
                    <div class="col-12 text-center">
                        <hr>
                        <button class="btn btn-lg btn-primary" id="assignBookBtn" disabled>
                            <i class="ti ti-check me-2"></i> Assign Book to Student
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('page-scripts')
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/@ericblade/quagga2/dist/quagga.min.js"></script>

<script>
$(function() {
    let selectedBook = null;
    let selectedStudent = null;
    let scannerActive = false;

    // Barcode Scanner
    $('#startScannerBtn').on('click', function() {
        $('#scannerModal').show();
        startBarcodeScanner();
    });

    $('#closeScannerBtn').on('click', function() {
        stopBarcodeScanner();
        $('#scannerModal').hide();
    });

    function startBarcodeScanner() {
        if (scannerActive) return;
        
        Quagga.init({
            inputStream: {
                name: "Live",
                type: "LiveStream",
                target: document.querySelector('#scannerVideo'),
                constraints: {
                    width: 640,
                    height: 480,
                    facingMode: "environment"
                },
            },
            decoder: {
                readers: ["ean_reader", "ean_8_reader", "code_128_reader", "code_39_reader", "upc_reader"]
            },
            locate: true
        }, function(err) {
            if (err) {
                console.error('Scanner error:', err);
                Swal.fire('Camera Error', 'Could not access camera. Please check permissions.', 'error');
                $('#scannerModal').hide();
                return;
            }
            scannerActive = true;
            Quagga.start();
        });
        
        Quagga.onDetected(function(result) {
            const code = result.codeResult.code;
            if (code) {
                $('#bookSearchInput').val(code);
                stopBarcodeScanner();
                $('#scannerModal').hide();
                searchBook();
            }
        });
    }

    function stopBarcodeScanner() {
        if (scannerActive) {
            Quagga.stop();
            scannerActive = false;
        }
    }

    // Search Book
    $('#searchBookBtn').on('click', searchBook);
    $('#bookSearchInput').on('keypress', function(e) {
        if (e.which === 13) searchBook();
    });

    function searchBook() {
        const query = $('#bookSearchInput').val().trim();
        if (!query) return;

        $.ajax({
            url: '{{ route("book-assignment.search-book") }}',
            method: 'GET',
            data: { query: query },
            success: function(response) {
                if (response.success) {
                    selectedBook = response.book;
                    displayBookDetails(response.book);
                } else {
                    Swal.fire('Not Found', response.message, 'warning');
                    $('#bookDetailsCard').addClass('d-none');
                    selectedBook = null;
                }
                checkAssignButton();
            },
            error: function() {
                Swal.fire('Error', 'Failed to search for book', 'error');
            }
        });
    }

    function displayBookDetails(book) {
        $('#bookTitle').text(book.title + (book.subtitle ? ': ' + book.subtitle : ''));
        $('#bookAuthor').text('by ' + (book.author || 'Unknown'));
        $('#bookIsbn').text(book.isbn || 'N/A');
        $('#bookCallNumber').text(book.call_number || 'N/A');
        $('#bookImage').attr('src', book.image ? '/assets/' + book.image : '/assets/img/book-placeholder.png');
        
        const statusBadge = $('#bookStatus');
        if (book.status === 'Available') {
            statusBadge.removeClass().addClass('badge bg-success').text('Available');
        } else {
            statusBadge.removeClass().addClass('badge bg-danger').text(book.status);
        }
        
        $('#selectedBookId').val(book.id);
        $('#bookDetailsCard').removeClass('d-none');
    }

    // Search Student
    $('#searchStudentBtn').on('click', searchStudent);
    $('#studentSearchInput').on('keypress', function(e) {
        if (e.which === 13) searchStudent();
    });

    function searchStudent() {
        const query = $('#studentSearchInput').val().trim();
        if (!query) return;

        $.ajax({
            url: '{{ route("book-assignment.search-student") }}',
            method: 'GET',
            data: { query: query },
            success: function(response) {
                if (response.success && response.students.length > 0) {
                    displayStudentResults(response.students);
                } else {
                    Swal.fire('Not Found', 'No students found matching your search', 'warning');
                    $('#studentSearchResults').addClass('d-none');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to search for student', 'error');
            }
        });
    }

    function displayStudentResults(students) {
        const container = $('#studentSearchResults');
        container.empty();
        
        students.forEach(function(student) {
            const item = $(`
                <a href="javascript:void(0);" class="list-group-item list-group-item-action student-item" 
                   data-id="${student.id}" data-name="${student.fullname}" data-no="${student.student_no}"
                   data-email="${student.email}" data-role="${student.role}" data-grade="${student.grade_level}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>${student.fullname}</strong>
                            <small class="d-block text-muted">${student.student_no} - ${student.email}</small>
                        </div>
                        <span class="badge bg-label-primary">${student.role}</span>
                    </div>
                </a>
            `);
            container.append(item);
        });
        
        container.removeClass('d-none');
    }

    // Select Student from results
    $(document).on('click', '.student-item', function() {
        selectedStudent = {
            id: $(this).data('id'),
            fullname: $(this).data('name'),
            student_no: $(this).data('no'),
            email: $(this).data('email'),
            role: $(this).data('role'),
            grade_level: $(this).data('grade')
        };
        
        $('#studentName').text(selectedStudent.fullname);
        $('#studentNo').text(selectedStudent.student_no);
        $('#studentEmail').text(selectedStudent.email);
        $('#studentGrade').text(selectedStudent.grade_level || 'N/A');
        $('#studentRole').text(selectedStudent.role);
        $('#selectedStudentId').val(selectedStudent.id);
        
        $('#studentSearchResults').addClass('d-none');
        $('#studentDetailsCard').removeClass('d-none');
        
        checkAssignButton();
    });

    function checkAssignButton() {
        if (selectedBook && selectedStudent && selectedBook.status === 'Available') {
            $('#assignBookBtn').prop('disabled', false);
        } else {
            $('#assignBookBtn').prop('disabled', true);
        }
    }

    // Assign Book
    $('#assignBookBtn').on('click', function() {
        if (!selectedBook || !selectedStudent) return;

        Swal.fire({
            title: 'Confirm Assignment',
            html: `Assign <strong>"${selectedBook.title}"</strong> to <strong>${selectedStudent.fullname}</strong>?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, assign it!',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'show-cancel-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("book-assignment.assign") }}',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: {
                        book_id: selectedBook.id,
                        student_id: selectedStudent.id
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                html: `Book assigned successfully!<br><br>
                                       <strong>Due Date:</strong> ${response.borrow.due_date}`,
                                icon: 'success',
                                showCancelButton: false,
                                showDenyButton: false,
                                showConfirmButton: true,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                // Reset form
                                location.reload();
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
                        const msg = xhr.responseJSON?.message || 'Failed to assign book';
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: msg,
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
});
</script>
@endpush
