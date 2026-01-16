@extends('Layouts.vuexy')

@section('title', 'Add Book via ISBN Scanner')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Add Book Using ISBN Scanner</h4>
        <p class="text-muted mb-4">Scan or upload an ISBN barcode to automatically retrieve book information.</p>

        <div class="row">
            <!-- Scanner Section -->
            <div class="col-md-6">
                <div class="mb-4">
                    <label class="form-label">Scan ISBN Barcode</label>
                    <div class="d-flex gap-2 mb-3">
                        <button type="button" id="start-scanner-btn" class="btn btn-primary">
                            <i class="ti ti-camera me-1"></i> Start Camera
                        </button>
                        <button type="button" id="stop-scanner-btn" class="btn btn-danger" style="display: none;">
                            <i class="ti ti-camera-off me-1"></i> Stop Camera
                        </button>
                        <label for="upload-barcode" class="btn btn-secondary mb-0">
                            <i class="ti ti-upload me-1"></i> Upload Barcode Image
                        </label>
                        <input type="file" id="upload-barcode" accept="image/*" style="display: none;">
                    </div>

                    <!-- Instructions -->
                    <div class="alert alert-info mb-3">
                        <i class="ti ti-info-circle me-2"></i>
                        <strong>How to use:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Click "Start Camera" and point at ISBN barcode</li>
                            <li>Or click "Upload" to scan from an image</li>
                            <li>Position barcode within the green box</li>
                        </ul>
                    </div>

                    <!-- Camera Preview -->
                    <div id="scanner-container" style="display: none;">
                        <div style="position: relative;">
                            <video id="scanner-video" autoplay playsinline style="width: 100%; max-width: 500px; border: 2px solid #ddd; border-radius: 8px;"></video>
                            <div id="scanner-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 80%; height: 100px; border: 2px solid #00ff00; pointer-events: none;"></div>
                        </div>
                        <div class="alert alert-success mt-3" style="display: none;" id="scan-success">
                            <strong>ISBN Detected:</strong> <span id="detected-isbn-display"></span>
                        </div>
                    </div>

                    <!-- Manual ISBN Entry -->
                    <div class="mt-3">
                        <label class="form-label">Or Enter ISBN Manually</label>
                        <div class="input-group">
                            <input type="text" id="manual-isbn" class="form-control" placeholder="Enter ISBN number" maxlength="17">
                            <button type="button" id="lookup-isbn-btn" class="btn btn-primary">
                                <i class="ti ti-search me-1"></i> Lookup
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="col-md-6">
                <form id="isbn-book-form" action="{{ route('books-management.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="accession_number" class="form-label">Accession Number</label>
                        <input type="text" name="accession_number" id="accession_number" class="form-control" placeholder="e.g., ACC-2024-001">
                    </div>

                    <div class="mb-3">
                        <label for="book_isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
                        <input type="text" name="book_isbn" id="book_isbn" class="form-control" required readonly style="background-color: #f8f9fa;">
                        <small class="text-muted">This will be filled automatically when you scan a barcode</small>
                    </div>

                    <div class="mb-3">
                        <label for="book_title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="book_title" id="book_title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Subtitle</label>
                        <input type="text" name="subtitle" id="subtitle" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="book_author" class="form-label">Author <span class="text-danger">*</span></label>
                        <input type="text" name="book_author" id="book_author" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="author_origin" class="form-label">Author Origin</label>
                        <div class="input-group">
                            <input type="text" name="author_origin" id="author_origin" class="form-control" readonly placeholder="Auto-detected based on author name">
                            <span class="input-group-text" id="author_origin_badge"></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="book_genre" class="form-label">Genre</label>
                        @include('partials.genre-dropdown', ['selectedGenre' => old('book_genre')])
                    </div>

                    <div class="mb-3">
                        <label for="book_yearpub" class="form-label">Date Published</label>
                        <input type="date" name="book_yearpub" id="book_yearpub" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Call Number Components</label>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="dewey_classification" class="form-label text-muted small">Dewey Classification</label>
                                <input type="text" name="dewey_classification" id="dewey_classification" class="form-control" placeholder="e.g., 137">
                            </div>
                            <div class="col-md-4">
                                <label for="author_code" class="form-label text-muted small">Author Code</label>
                                <input type="text" name="author_code" id="author_code" class="form-control" placeholder="e.g., JJ99">
                            </div>
                            <div class="col-md-4">
                                <label for="copyright_year" class="form-label text-muted small">Copyright Year</label>
                                <input type="text" name="copyright_year" id="copyright_year" class="form-control" placeholder="e.g., 1997" maxlength="4">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="total_copies" class="form-label">Total No. of Copies</label>
                                <input type="number" name="total_copies" id="total_copies" class="form-control" value="1" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="copies_available" class="form-label">Copies Available</label>
                                <input type="number" name="copies_available" id="copies_available" class="form-control" value="1" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="book_status" class="form-label">Status</label>
                        <select name="book_status" id="book_status" class="form-control" required>
                            <option value="Available">Available</option>
                            <option value="Borrowed">Borrowed</option>
                            <option value="Reserved">Reserved</option>
                        </select>
                    </div>

                    <input type="hidden" name="book_cimage_data" id="book_cimage_data">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-check me-1"></i> Add Book
                        </button>
                        <a href="{{ route('books-management.index') }}" class="btn btn-secondary">
                            <i class="ti ti-x me-1"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
<script src="https://cdn.jsdelivr.net/npm/@ericblade/quagga2/dist/quagga.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let scannerStream = null;

// Format ISBN
function formatISBN(isbn) {
    if (!isbn) return '';
    let digits = isbn.replace(/[-\s]/g, '');
    
    if (digits.length === 10) {
        return digits.replace(/(\d{1})(\d{3})(\d{5})(\d{1})/, '$1-$2-$3-$4');
    } else if (digits.length === 13) {
        return digits.replace(/(\d{3})(\d{1})(\d{2})(\d{6})(\d{1})/, '$1-$2-$3-$4-$5');
    }
    return isbn;
}

// Fetch book details from Open Library API
async function fetchBookDetailsByISBN(isbn) {
    const cleanISBN = isbn.replace(/[-\s]/g, '');
    
    Swal.fire({
        title: 'Fetching Book Details...',
        text: 'Please wait while we retrieve book information',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    try {
        const response = await fetch(`https://openlibrary.org/isbn/${cleanISBN}.json`);
        
        if (!response.ok) {
            throw new Error('Book not found');
        }
        
        const bookData = await response.json();
        
        // Fill ISBN field
        document.getElementById('book_isbn').value = formatISBN(cleanISBN);
        
        // Populate title
        if (bookData.title) {
            document.getElementById('book_title').value = bookData.title;
        }
        
        // Populate subtitle
        if (bookData.subtitle) {
            document.getElementById('subtitle').value = bookData.subtitle;
        }
        
        // Fetch and populate author
        if (bookData.authors && bookData.authors.length > 0) {
            const authorKey = bookData.authors[0].key;
            const authorResponse = await fetch(`https://openlibrary.org${authorKey}.json`);
            if (authorResponse.ok) {
                const authorData = await authorResponse.json();
                if (authorData.name) {
                    document.getElementById('book_author').value = authorData.name;
                    
                    // Auto-generate author code
                    const nameParts = authorData.name.split(/\s+/);
                    const lastName = nameParts[nameParts.length - 1].replace(/[^a-zA-Z]/g, '');
                    if (lastName.length >= 3) {
                        document.getElementById('author_code').value = lastName.substring(0, 3).toUpperCase();
                    }
                }
            }
        }
        
        // Populate publication year
        if (bookData.publish_date) {
            const yearMatch = bookData.publish_date.match(/\b(19|20)\d{2}\b/);
            if (yearMatch) {
                const year = yearMatch[0];
                document.getElementById('book_yearpub').value = `${year}-01-01`;
                document.getElementById('copyright_year').value = year;
            }
        }
        
        // Try to get cover image
        if (bookData.covers && bookData.covers.length > 0) {
            const coverUrl = `https://covers.openlibrary.org/b/id/${bookData.covers[0]}-L.jpg`;
            
            // Convert cover URL to base64 for storage
            try {
                const imgResponse = await fetch(coverUrl);
                const blob = await imgResponse.blob();
                const reader = new FileReader();
                reader.onloadend = function() {
                    document.getElementById('book_cimage_data').value = reader.result;
                };
                reader.readAsDataURL(blob);
            } catch (e) {
                console.error('Error loading cover image:', e);
            }
        }
        
        Swal.fire('Book Details Retrieved!', 'Book information has been populated. Please review and edit as needed.', 'success');
        
    } catch (error) {
        console.error('Error fetching book details:', error);
        Swal.fire('Book Not Found', 'Could not retrieve book details for this ISBN. Please fill in manually.', 'warning');
    }
}

// Start barcode scanner
document.getElementById('start-scanner-btn').addEventListener('click', function() {
    document.getElementById('scanner-container').style.display = 'block';
    document.getElementById('start-scanner-btn').style.display = 'none';
    document.getElementById('stop-scanner-btn').style.display = 'inline-block';
    
    Quagga.init({
        inputStream: {
            name: "Live",
            type: "LiveStream",
            target: document.querySelector('#scanner-video'),
            constraints: {
                width: 640,
                height: 480,
                facingMode: "environment"
            },
        },
        decoder: {
            readers: ["ean_reader", "ean_8_reader", "code_128_reader", "code_39_reader"]
        },
        locate: true
    }, function(err) {
        if (err) {
            console.error('Scanner error:', err);
            Swal.fire({
                icon: 'error',
                title: 'Camera Error',
                text: 'Could not access camera. Please check permissions.',
                confirmButtonText: 'OK',
                showCancelButton: false,
                showDenyButton: false,
                buttonsStyling: false
            });
            return;
        }
        Quagga.start();
    });
    
    Quagga.onDetected(function(result) {
        const code = result.codeResult.code;
        
        if (code && (code.length === 10 || code.length === 13)) {
            document.getElementById('detected-isbn-display').textContent = code;
            document.getElementById('scan-success').style.display = 'block';
            
            // Stop scanner
            Quagga.stop();
            document.getElementById('scanner-container').style.display = 'none';
            document.getElementById('start-scanner-btn').style.display = 'inline-block';
            document.getElementById('stop-scanner-btn').style.display = 'none';
            
            // Fetch book details
            fetchBookDetailsByISBN(code);
        }
    });
});

// Stop scanner
document.getElementById('stop-scanner-btn').addEventListener('click', function() {
    Quagga.stop();
    document.getElementById('scanner-container').style.display = 'none';
    document.getElementById('start-scanner-btn').style.display = 'inline-block';
    document.getElementById('stop-scanner-btn').style.display = 'none';
    document.getElementById('scan-success').style.display = 'none';
});

// Upload barcode image
document.getElementById('upload-barcode').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    const reader = new FileReader();
    reader.onload = function(event) {
        Swal.fire({
            title: 'Scanning Barcode...',
            text: 'Please wait',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            },
            showConfirmButton: false,
            showCancelButton: false,
            showDenyButton: false,
            buttonsStyling: false
        });
        
        Quagga.decodeSingle({
            src: event.target.result,
            numOfWorkers: 0,
            decoder: {
                readers: ["ean_reader", "ean_8_reader", "code_128_reader", "code_39_reader"]
            },
            locate: true
        }, function(result) {
            if (result && result.codeResult) {
                const code = result.codeResult.code;
                
                if (code && (code.length === 10 || code.length === 13)) {
                    Swal.close();
                    fetchBookDetailsByISBN(code);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid ISBN',
                        text: 'The scanned barcode is not a valid ISBN.',
                        confirmButtonText: 'OK',
                        showCancelButton: false,
                        showDenyButton: false,
                        buttonsStyling: false
                    });
                }
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Barcode Not Found',
                    text: 'Could not detect a barcode in the image. Please try again with a clearer image.',
                    confirmButtonText: 'OK',
                    showCancelButton: false,
                    showDenyButton: false,
                    buttonsStyling: false
                });
            }
        });
    };
    reader.readAsDataURL(file);
});

// Manual ISBN lookup
document.getElementById('lookup-isbn-btn').addEventListener('click', function() {
    const isbn = document.getElementById('manual-isbn').value.trim();
    if (isbn) {
        fetchBookDetailsByISBN(isbn);
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'No ISBN',
            text: 'Please enter an ISBN number.',
            confirmButtonText: 'OK',
            showCancelButton: false,
            showDenyButton: false,
            buttonsStyling: false
        });
    }
});

// Format manual ISBN input
document.getElementById('manual-isbn').addEventListener('input', function() {
    this.value = formatISBN(this.value);
});

// Filipino surname patterns for author origin detection
const filipinoSurnames = [
    'santos', 'reyes', 'cruz', 'bautista', 'ocampo', 'garcia', 'mendoza', 'torres', 'tomas', 'andres',
    'dela cruz', 'de la cruz', 'delos santos', 'de los santos', 'delos reyes', 'de los reyes',
    'del rosario', 'dela rosa', 'de la rosa', 'san juan', 'san pedro', 'san miguel',
    'ramos', 'castro', 'rivera', 'flores', 'gonzales', 'gonzalez', 'hernandez', 'lopez', 'martinez',
    'perez', 'rodriguez', 'sanchez', 'ramirez', 'morales', 'jimenez', 'diaz', 'romero', 'alvarez',
    'villanueva', 'fernandez', 'aquino', 'aguilar', 'navarro', 'pascual', 'salazar', 'santiago',
    'soriano', 'tolentino', 'valdez', 'velasco', 'villareal', 'zamora', 'enriquez', 'espinosa',
    'evangelista', 'francisco', 'galang', 'ignacio', 'joaquin', 'lacson', 'lim', 'magno', 'manalo',
    'mercado', 'miranda', 'nicolas', 'padilla', 'palma', 'pangilinan', 'pineda', 'quizon', 'resurreccion',
    'rizal', 'robles', 'roxas', 'sison', 'tan', 'uy', 'vera', 'yap', 'zarate', 'dimaculangan',
    'magsaysay', 'macapagal', 'laurel', 'osmena', 'quezon', 'bonifacio', 'mabini', 'luna', 'silang',
    'cojuangco', 'araneta', 'ayala', 'zobel', 'ortigas', 'tuason', 'madrigal', 'yulo', 'romualdez',
    'marcos', 'duterte', 'estrada', 'arroyo', 'ejercito', 'binay', 'poe', 'villar', 'pacquiao'
];

const filipinoFirstNames = [
    'jose', 'maria', 'juan', 'pedro', 'pablo', 'antonio', 'francisco', 'manuel', 'carlos', 'miguel',
    'andres', 'emilio', 'apolinario', 'marcelo', 'gregorio', 'melchora', 'gabriela', 'trinidad',
    'corazon', 'gloria', 'imelda', 'ferdinand', 'rodrigo', 'benigno', 'ninoy', 'cory', 'noynoy',
    'manny', 'pacman', 'efren', 'lea', 'nora', 'vilma', 'sharon', 'regine', 'sarah', 'kathryn',
    'daniel', 'enrique', 'piolo', 'john lloyd', 'bea', 'angel', 'anne', 'marian', 'dingdong'
];

function detectAuthorOrigin(authorName) {
    if (!authorName || authorName.trim() === '') {
        return { origin: '', isLocal: null };
    }
    
    const nameLower = authorName.toLowerCase().trim();
    const nameParts = nameLower.split(/[\s,]+/);
    
    for (const surname of filipinoSurnames) {
        if (nameLower.includes(surname)) {
            return { origin: 'Local (Filipino)', isLocal: true };
        }
    }
    
    for (const firstName of filipinoFirstNames) {
        if (nameParts.includes(firstName)) {
            return { origin: 'Local (Filipino)', isLocal: true };
        }
    }
    
    return { origin: 'Foreign', isLocal: false };
}

function updateAuthorOriginDisplay(origin, isLocal) {
    const originInput = document.getElementById('author_origin');
    const originBadge = document.getElementById('author_origin_badge');
    
    originInput.value = origin;
    
    if (isLocal === true) {
        originBadge.innerHTML = '<span class="badge bg-success">Local</span>';
    } else if (isLocal === false) {
        originBadge.innerHTML = '<span class="badge bg-info">Foreign</span>';
    } else {
        originBadge.innerHTML = '';
    }
}

// Author origin detection on input
document.getElementById('book_author').addEventListener('input', function(e) {
    const result = detectAuthorOrigin(e.target.value);
    updateAuthorOriginDisplay(result.origin, result.isLocal);
});

// Form submission
document.getElementById('isbn-book-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to add this book?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, add it!',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'show-cancel-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});
</script>
@endpush