@extends('Layouts.vuexy')

@section('title', 'Add New Book')

@section('content')
<div class="card">
    <div class="card-body">
        <form id="create-book-form" action="{{ route('books-management.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <!-- Left side: form fields -->
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="accession_number" class="form-label">Accession Number</label>
                        <input type="text" name="accession_number" class="form-control" value="{{ old('accession_number') }}" placeholder="e.g., ACC-2024-001">
                    </div>

                    <div class="mb-3">
                        <label for="book_title" class="form-label">Title</label>
                        <input type="text" name="book_title" class="form-control" value="{{ old('book_title') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Subtitle (optional)</label>
                        <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}" placeholder="Enter subtitle if any">
                    </div>

                    <div class="mb-3">
                        <label for="book_author" class="form-label">Author</label>
                        <input type="text" name="book_author" id="book_author" class="form-control" value="{{ old('book_author') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="author_origin" class="form-label">Author Origin</label>
                        <div class="input-group">
                            <input type="text" name="author_origin" id="author_origin" class="form-control" value="{{ old('author_origin') }}" readonly placeholder="Auto-detected based on author name">
                            <span class="input-group-text" id="author_origin_badge"></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="book_genre" class="form-label">Genre</label>
                        @include('partials.genre-dropdown', ['selectedGenre' => old('book_genre')])
                    </div>

                    <div class="mb-3">
                        <label for="book_yearpub" class="form-label">Date Published</label>
                        <input type="date" name="book_yearpub" class="form-control" value="{{ old('book_yearpub') }}">
                    </div>

                    <div class="mb-3">
                        <label for="book_isbn" class="form-label">ISBN</label>
                        <div class="form-check mb-2">
                            <input type="checkbox" class="form-check-input" id="no_isbn_checkbox" name="no_isbn" {{ old('no_isbn') ? 'checked' : '' }}>
                            <label class="form-check-label" for="no_isbn_checkbox">No ISBN available</label>
                        </div>
                        <div class="input-group" id="isbn_input_group">
                            <input type="text" name="book_isbn" id="book_isbn" class="form-control" value="{{ old('book_isbn') }}" maxlength="17" placeholder="Enter ISBN or check 'No ISBN available'">
                            <button type="button" class="btn btn-outline-primary" id="generate_barcode_btn" title="Generate Barcode">
                                <i class="ti ti-barcode"></i> Generate Barcode
                            </button>
                        </div>
                        <small class="text-muted">Enter ISBN-10 or ISBN-13 format</small>
                    </div>

                    <!-- Barcode Preview Section -->
                    <div class="mb-3" id="barcode_section" style="display: none;">
                        <label class="form-label">Generated Barcode</label>
                        <div class="border rounded p-3 bg-white text-center">
                            <canvas id="barcode_canvas"></canvas>
                            <div class="mt-2">
                                <button type="button" class="btn btn-success btn-sm" id="download_barcode_btn">
                                    <i class="ti ti-download"></i> Download Barcode
                                </button>
                            </div>
                        </div>
                        <small class="text-muted">Barcode size: 200x80px - suitable for attaching to books</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Call Number Components</label>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="dewey_classification" class="form-label text-muted small">Dewey Classification</label>
                                <input type="text" name="dewey_classification" class="form-control" value="{{ old('dewey_classification') }}" placeholder="e.g., 137">
                            </div>
                            <div class="col-md-4">
                                <label for="author_code" class="form-label text-muted small">Author Code</label>
                                <input type="text" name="author_code" class="form-control" value="{{ old('author_code') }}" placeholder="e.g., JJ99">
                            </div>
                            <div class="col-md-4">
                                <label for="copyright_year" class="form-label text-muted small">Copyright Year</label>
                                <input type="text" name="copyright_year" class="form-control" value="{{ old('copyright_year') }}" placeholder="e.g., 1997" maxlength="4" pattern="\d{4}">
                            </div>
                        </div>
                        <small class="text-muted">Call Number will be: Dewey Classification + Author Code + Copyright Year (e.g., 137 JJ99 1997)</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="total_copies" class="form-label">Total No. of Copies</label>
                                <input type="number" name="total_copies" class="form-control" value="{{ old('total_copies', 1) }}" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="copies_available" class="form-label">Copies Available</label>
                                <input type="number" name="copies_available" class="form-control" value="{{ old('copies_available', 1) }}" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="book_status" class="form-label">Status</label>
                        <select name="book_status" class="form-control" required>
                            <option value="Available" {{ old('book_status') == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Borrowed" {{ old('book_status') == 'Borrowed' ? 'selected' : '' }}>Borrowed</option>
                            <option value="Reserved" {{ old('book_status') == 'Reserved' ? 'selected' : '' }}>Reserved</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="book_cimage" class="form-label">Book Cover Image (optional)</label>
                        <input type="file" name="book_cimage" class="form-control" accept="image/*">
                    </div>
                </div>

                <!-- Right side: preview image -->
                <div class="col-md-4 d-flex flex-column align-items-center justify-content-start">
                    <label class="form-label mb-3">Book Cover Preview</label>

                    <img id="cover-preview" src="#" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 6px; border: 1px solid #ddd; padding: 4px; display: none;">

                    <div id="cover-placeholder" style="width: 150px; height: 200px; border: 1px solid #ddd; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 48px; color: #999; background: #f8f9fa;">
                        ?
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Add Book</button>
        </form>
    </div>
</div>
@endsection

@push('page-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<script>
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
    
    // Check for Filipino surnames
    for (const surname of filipinoSurnames) {
        if (nameLower.includes(surname)) {
            return { origin: 'Local (Filipino)', isLocal: true };
        }
    }
    
    // Check for Filipino first names
    for (const firstName of filipinoFirstNames) {
        if (nameParts.includes(firstName)) {
            return { origin: 'Local (Filipino)', isLocal: true };
        }
    }
    
    // Check for common Filipino name patterns
    if (nameLower.includes('jr.') || nameLower.includes('sr.') || 
        nameLower.includes('iii') || nameLower.includes('iv')) {
        // Could be either, but check other patterns
    }
    
    // If no Filipino patterns found, assume foreign
    return { origin: 'Foreign', isLocal: false };
}

function updateAuthorOriginDisplay(origin, isLocal) {
    const originInput = document.getElementById('author_origin');
    const originBadge = document.getElementById('author_origin_badge');
    
    originInput.value = origin;
    
    if (isLocal === true) {
        originBadge.innerHTML = '<span class="badge bg-success">Local</span>';
        originBadge.className = 'input-group-text';
    } else if (isLocal === false) {
        originBadge.innerHTML = '<span class="badge bg-info">Foreign</span>';
        originBadge.className = 'input-group-text';
    } else {
        originBadge.innerHTML = '';
    }
}

// Author origin detection on input
document.getElementById('book_author').addEventListener('input', function(e) {
    const result = detectAuthorOrigin(e.target.value);
    updateAuthorOriginDisplay(result.origin, result.isLocal);
});

// No ISBN checkbox handler
document.getElementById('no_isbn_checkbox').addEventListener('change', function(e) {
    const isbnInput = document.getElementById('book_isbn');
    const generateBtn = document.getElementById('generate_barcode_btn');
    const barcodeSection = document.getElementById('barcode_section');
    
    if (e.target.checked) {
        isbnInput.value = '';
        isbnInput.disabled = true;
        isbnInput.placeholder = 'No ISBN - use Accession Number for barcode';
        generateBtn.disabled = false;
    } else {
        isbnInput.disabled = false;
        isbnInput.placeholder = 'Enter ISBN or check "No ISBN available"';
    }
});

// Generate barcode function
document.getElementById('generate_barcode_btn').addEventListener('click', function() {
    const isbnInput = document.getElementById('book_isbn');
    const accessionInput = document.querySelector('input[name="accession_number"]');
    const noIsbnChecked = document.getElementById('no_isbn_checkbox').checked;
    const barcodeSection = document.getElementById('barcode_section');
    const barcodeCanvas = document.getElementById('barcode_canvas');
    
    let barcodeValue = '';
    let barcodeText = '';
    
    if (noIsbnChecked) {
        // Use accession number if no ISBN
        barcodeValue = accessionInput.value.trim();
        barcodeText = accessionInput.value.trim();
        if (!barcodeValue) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Accession Number',
                text: 'Please enter an Accession Number to generate a barcode.',
            });
            return;
        }
    } else {
        // Use ISBN
        barcodeValue = isbnInput.value.replace(/[-\s]/g, '').trim();
        barcodeText = isbnInput.value.trim();
        if (!barcodeValue) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing ISBN',
                text: 'Please enter an ISBN or check "No ISBN available" to use Accession Number.',
            });
            return;
        }
    }
    
    try {
        // Generate barcode using CODE128 format (works with any text)
        JsBarcode(barcodeCanvas, barcodeValue, {
            format: "CODE128",
            width: 2,
            height: 60,
            displayValue: true,
            text: barcodeText,
            fontSize: 14,
            margin: 10,
            background: "#ffffff"
        });
        
        barcodeSection.style.display = 'block';
        
        Swal.fire({
            icon: 'success',
            title: 'Barcode Generated!',
            text: 'You can now download the barcode to attach to the book.',
            timer: 2000,
            showConfirmButton: false
        });
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to generate barcode. Please check the input value.',
        });
    }
});

// Download barcode function
document.getElementById('download_barcode_btn').addEventListener('click', function() {
    const canvas = document.getElementById('barcode_canvas');
    const isbnInput = document.getElementById('book_isbn');
    const accessionInput = document.querySelector('input[name="accession_number"]');
    const noIsbnChecked = document.getElementById('no_isbn_checkbox').checked;
    
    let filename = noIsbnChecked ? 
        `barcode_${accessionInput.value || 'book'}.png` : 
        `barcode_${isbnInput.value.replace(/[-\s]/g, '') || 'book'}.png`;
    
    // Create download link
    const link = document.createElement('a');
    link.download = filename;
    link.href = canvas.toDataURL('image/png');
    link.click();
});

document.getElementById('create-book-form').addEventListener('submit', function(e) {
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

// Live preview of uploaded image
document.querySelector('input[name="book_cimage"]').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('cover-preview');
    const placeholder = document.getElementById('cover-placeholder');

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
        placeholder.style.display = 'flex';
    }
});

// Initialize author origin on page load if there's existing value
document.addEventListener('DOMContentLoaded', function() {
    const authorInput = document.getElementById('book_author');
    if (authorInput.value) {
        const result = detectAuthorOrigin(authorInput.value);
        updateAuthorOriginDisplay(result.origin, result.isLocal);
    }
});
</script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '{{ session('success') }}',
    timer: 2500,
    showConfirmButton: false,
});
</script>
@endif
@endpush
