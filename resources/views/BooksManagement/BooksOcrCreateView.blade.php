@extends('Layouts.vuexy')

@section('title', 'Add Book via OCR')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Add Book Using OCR - Field by Field</h4>
        <p class="text-muted mb-4">Scan each field individually for maximum accuracy. Capture or upload a photo of just the title, then the author, etc.</p>

        <div class="row">
            <!-- Camera/Upload Section -->
            <div class="col-md-6">
                <div class="mb-4">
                    <!-- Field Selection -->
                    <div class="mb-3">
                        <label class="form-label">Select Field to Scan</label>
                        <select id="field-to-scan" class="form-select">
                            <option value="title">Book Title</option>
                            <option value="author">Author Name</option>
                            <option value="isbn">ISBN Number</option>
                            <option value="year">Publication Year</option>
                            <option value="subtitle">Subtitle</option>
                        </select>
                        <small class="text-muted">Position your camera to capture only this field for best results</small>
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <button type="button" id="start-camera-btn" class="btn btn-primary">
                            <i class="ti ti-camera me-1"></i> Start Camera
                        </button>
                        <button type="button" id="stop-camera-btn" class="btn btn-danger" style="display: none;">
                            <i class="ti ti-camera-off me-1"></i> Stop Camera
                        </button>
                        <label for="upload-image" class="btn btn-secondary mb-0">
                            <i class="ti ti-upload me-1"></i> Upload Image
                        </label>
                        <input type="file" id="upload-image" accept="image/*" style="display: none;">
                    </div>

                    <!-- Instructions -->
                    <div class="alert alert-warning mb-3">
                        <i class="ti ti-info-circle me-2"></i>
                        <strong>Tip:</strong> <span id="scan-instruction">Focus only on the book title text. Avoid capturing other parts of the cover.</span>
                    </div>

                    <!-- Video Preview -->
                    <div id="camera-container" style="display: none;">
                        <video id="camera-preview" autoplay playsinline style="width: 100%; max-width: 500px; border: 2px solid #ddd; border-radius: 8px;"></video>
                        <button type="button" id="capture-btn" class="btn btn-success mt-2 w-100">
                            <i class="ti ti-camera me-1"></i> Capture Photo
                        </button>
                    </div>

                    <!-- Captured/Uploaded Image Preview -->
                    <div id="image-preview-container" style="display: none;">
                        <img id="captured-image" src="" alt="Captured" style="width: 100%; max-width: 500px; border: 2px solid #ddd; border-radius: 8px;">
                        <button type="button" id="process-ocr-btn" class="btn btn-info mt-2 w-100">
                            <i class="ti ti-scan me-1"></i> Scan <span id="scan-field-name">Title</span>
                        </button>
                        <button type="button" id="retake-btn" class="btn btn-secondary mt-2 w-100">
                            <i class="ti ti-refresh me-1"></i> Retake/Reupload
                        </button>
                    </div>

                    <!-- OCR Progress -->
                    <div id="ocr-progress" style="display: none;" class="mt-3">
                        <div class="alert alert-info">
                            <i class="ti ti-loader ti-spin me-2"></i>
                            <span id="ocr-status">Processing image...</span>
                        </div>
                        <div class="progress">
                            <div id="ocr-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                        </div>
                    </div>
                    
                    <!-- OCR Result Display -->
                    <div id="ocr-result" style="display: none;" class="mt-3">
                        <div class="alert alert-success">
                            <h6 class="mb-2">Detected Text:</h6>
                            <div id="detected-text" style="font-size: 16px; font-weight: bold;"></div>
                            <div class="mt-3">
                                <button type="button" id="accept-result-btn" class="btn btn-sm btn-success">
                                    <i class="ti ti-check me-1"></i> Accept
                                </button>
                                <button type="button" id="retry-scan-btn" class="btn btn-sm btn-warning">
                                    <i class="ti ti-refresh me-1"></i> Scan Again
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="col-md-6">
                <form id="ocr-book-form" action="{{ route('books-management.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="accession_number" class="form-label">Accession Number</label>
                        <input type="text" name="accession_number" id="accession_number" class="form-control" placeholder="e.g., ACC-2024-001">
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
                        <label for="book_isbn" class="form-label">ISBN</label>
                        <input type="text" name="book_isbn" id="book_isbn" class="form-control" maxlength="17">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Call Number Components</label>
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" name="dewey_classification" id="dewey_classification" class="form-control form-control-sm" placeholder="Dewey">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="author_code" id="author_code" class="form-control form-control-sm" placeholder="Author Code">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="copyright_year" id="copyright_year" class="form-control form-control-sm" placeholder="Year">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="total_copies" class="form-label">Total Copies</label>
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
                        <label for="book_status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="book_status" id="book_status" class="form-control" required>
                            <option value="Available" selected>Available</option>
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
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@4/dist/tesseract.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let stream = null;
let capturedImageData = null;
let currentField = 'title';

// Field selection instructions
const fieldInstructions = {
    title: 'Focus only on the book title text. Avoid capturing other parts of the cover.',
    author: 'Capture only the author name. Look for "by [Author Name]" or the author\'s name on the cover.',
    isbn: 'Capture the ISBN barcode or number. Usually found on the back cover.',
    year: 'Capture the publication year or copyright year (e.g., © 2024).',
    subtitle: 'Capture the subtitle text if present (usually below the main title).'
};

// Update instructions when field changes
document.getElementById('field-to-scan').addEventListener('change', function() {
    currentField = this.value;
    document.getElementById('scan-instruction').textContent = fieldInstructions[currentField];
    document.getElementById('scan-field-name').textContent = this.options[this.selectedIndex].text;
});

// Start Camera
document.getElementById('start-camera-btn').addEventListener('click', async function() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ 
            video: { facingMode: 'environment' } 
        });
        
        const video = document.getElementById('camera-preview');
        video.srcObject = stream;
        
        document.getElementById('camera-container').style.display = 'block';
        document.getElementById('start-camera-btn').style.display = 'none';
        document.getElementById('stop-camera-btn').style.display = 'inline-block';
        document.getElementById('image-preview-container').style.display = 'none';
    } catch (error) {
        console.error('Camera error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Camera Error',
            text: 'Unable to access camera. Please check permissions or upload an image instead.'
        });
    }
});

// Stop Camera
document.getElementById('stop-camera-btn').addEventListener('click', function() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
    document.getElementById('camera-container').style.display = 'none';
    document.getElementById('start-camera-btn').style.display = 'inline-block';
    document.getElementById('stop-camera-btn').style.display = 'none';
});

// Capture Photo
document.getElementById('capture-btn').addEventListener('click', function() {
    const video = document.getElementById('camera-preview');
    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0);
    
    capturedImageData = canvas.toDataURL('image/jpeg');
    document.getElementById('captured-image').src = capturedImageData;
    document.getElementById('book_cimage_data').value = capturedImageData;
    
    // Stop camera and show preview
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
    
    document.getElementById('camera-container').style.display = 'none';
    document.getElementById('image-preview-container').style.display = 'block';
    document.getElementById('stop-camera-btn').style.display = 'none';
    document.getElementById('start-camera-btn').style.display = 'inline-block';
});

// Upload Image
document.getElementById('upload-image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            capturedImageData = event.target.result;
            document.getElementById('captured-image').src = capturedImageData;
            document.getElementById('book_cimage_data').value = capturedImageData;
            document.getElementById('image-preview-container').style.display = 'block';
            document.getElementById('camera-container').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});

// Retake/Reupload
document.getElementById('retake-btn').addEventListener('click', function() {
    document.getElementById('image-preview-container').style.display = 'none';
    document.getElementById('ocr-progress').style.display = 'none';
    capturedImageData = null;
    document.getElementById('book_cimage_data').value = '';
});

// Advanced image preprocessing with multiple enhancement modes
class ImagePreprocessor {
    constructor(imageData) {
        this.imageData = imageData;
    }
    
    async loadImage() {
        return new Promise((resolve) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.src = this.imageData;
        });
    }
    
    // Scale image for better OCR (optimal is 300 DPI equivalent)
    async scaleImage(img, scaleFactor = 3) {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        
        // Scale up significantly for better character recognition
        canvas.width = img.width * scaleFactor;
        canvas.height = img.height * scaleFactor;
        
        // Use high-quality scaling
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        
        return { canvas, ctx };
    }
    
    // Advanced noise reduction
    bilateralFilter(imageData) {
        const data = imageData.data;
        const width = imageData.width;
        const height = imageData.height;
        const tempData = new Uint8ClampedArray(data);
        const radius = 2;
        const sigmaColor = 50;
        const sigmaSpace = 50;
        
        for (let y = radius; y < height - radius; y++) {
            for (let x = radius; x < width - radius; x++) {
                for (let c = 0; c < 3; c++) {
                    let sum = 0;
                    let weightSum = 0;
                    const centerIdx = (y * width + x) * 4 + c;
                    const centerValue = tempData[centerIdx];
                    
                    for (let ky = -radius; ky <= radius; ky++) {
                        for (let kx = -radius; kx <= radius; kx++) {
                            const idx = ((y + ky) * width + (x + kx)) * 4 + c;
                            const value = tempData[idx];
                            
                            // Spatial weight
                            const spatialDist = kx * kx + ky * ky;
                            const spatialWeight = Math.exp(-spatialDist / (2 * sigmaSpace * sigmaSpace));
                            
                            // Color weight
                            const colorDist = Math.abs(value - centerValue);
                            const colorWeight = Math.exp(-colorDist / (2 * sigmaColor * sigmaColor));
                            
                            const weight = spatialWeight * colorWeight;
                            sum += value * weight;
                            weightSum += weight;
                        }
                    }
                    
                    data[centerIdx] = Math.round(sum / weightSum);
                }
            }
        }
        
        return imageData;
    }
    
    // Morphological operations for text enhancement
    dilate(imageData, iterations = 1) {
        const data = imageData.data;
        const width = imageData.width;
        const height = imageData.height;
        
        for (let iter = 0; iter < iterations; iter++) {
            const tempData = new Uint8ClampedArray(data);
            
            for (let y = 1; y < height - 1; y++) {
                for (let x = 1; x < width - 1; x++) {
                    let maxVal = 0;
                    
                    for (let ky = -1; ky <= 1; ky++) {
                        for (let kx = -1; kx <= 1; kx++) {
                            const idx = ((y + ky) * width + (x + kx)) * 4;
                            maxVal = Math.max(maxVal, tempData[idx]);
                        }
                    }
                    
                    const idx = (y * width + x) * 4;
                    data[idx] = data[idx + 1] = data[idx + 2] = maxVal;
                }
            }
        }
        
        return imageData;
    }
    
    // Convert to grayscale
    grayscale(imageData) {
        const data = imageData.data;
        for (let i = 0; i < data.length; i += 4) {
            const gray = 0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2];
            data[i] = data[i + 1] = data[i + 2] = gray;
        }
        return imageData;
    }
    
    // Increase contrast
    contrast(imageData, contrastValue = 1.5) {
        const data = imageData.data;
        const factor = (259 * (contrastValue * 255 + 255)) / (255 * (259 - contrastValue * 255));
        for (let i = 0; i < data.length; i += 4) {
            data[i] = Math.min(255, Math.max(0, factor * (data[i] - 128) + 128));
            data[i + 1] = Math.min(255, Math.max(0, factor * (data[i + 1] - 128) + 128));
            data[i + 2] = Math.min(255, Math.max(0, factor * (data[i + 2] - 128) + 128));
        }
        return imageData;
    }
    
    // Sharpen image
    sharpen(ctx, canvas) {
        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const data = imageData.data;
        const width = canvas.width;
        const height = canvas.height;
        
        // Sharpen kernel
        const kernel = [
            0, -1, 0,
            -1, 5, -1,
            0, -1, 0
        ];
        
        const tempData = new Uint8ClampedArray(data);
        
        for (let y = 1; y < height - 1; y++) {
            for (let x = 1; x < width - 1; x++) {
                for (let c = 0; c < 3; c++) {
                    let sum = 0;
                    for (let ky = -1; ky <= 1; ky++) {
                        for (let kx = -1; kx <= 1; kx++) {
                            const idx = ((y + ky) * width + (x + kx)) * 4 + c;
                            sum += tempData[idx] * kernel[(ky + 1) * 3 + (kx + 1)];
                        }
                    }
                    const idx = (y * width + x) * 4 + c;
                    data[idx] = Math.min(255, Math.max(0, sum));
                }
            }
        }
        
        ctx.putImageData(imageData, 0, 0);
        return ctx;
    }
    
    // Adaptive thresholding for text
    adaptiveThreshold(imageData, blockSize = 15, C = 10) {
        const data = imageData.data;
        const width = imageData.width;
        const height = imageData.height;
        
        // First convert to grayscale values array
        const gray = new Float32Array(width * height);
        for (let i = 0; i < gray.length; i++) {
            gray[i] = data[i * 4];
        }
        
        // Calculate integral image for fast mean calculation
        const integral = new Float32Array((width + 1) * (height + 1));
        for (let y = 0; y < height; y++) {
            let rowSum = 0;
            for (let x = 0; x < width; x++) {
                rowSum += gray[y * width + x];
                integral[(y + 1) * (width + 1) + (x + 1)] = rowSum + integral[y * (width + 1) + (x + 1)];
            }
        }
        
        // Apply adaptive threshold
        const halfBlock = Math.floor(blockSize / 2);
        for (let y = 0; y < height; y++) {
            for (let x = 0; x < width; x++) {
                const x1 = Math.max(0, x - halfBlock);
                const y1 = Math.max(0, y - halfBlock);
                const x2 = Math.min(width - 1, x + halfBlock);
                const y2 = Math.min(height - 1, y + halfBlock);
                
                const count = (x2 - x1 + 1) * (y2 - y1 + 1);
                const sum = integral[(y2 + 1) * (width + 1) + (x2 + 1)]
                          - integral[(y1) * (width + 1) + (x2 + 1)]
                          - integral[(y2 + 1) * (width + 1) + (x1)]
                          + integral[(y1) * (width + 1) + (x1)];
                
                const mean = sum / count;
                const idx = (y * width + x) * 4;
                const value = gray[y * width + x] > (mean - C) ? 255 : 0;
                data[idx] = data[idx + 1] = data[idx + 2] = value;
            }
        }
        
        return imageData;
    }
    
    // Denoise using simple median filter
    denoise(imageData) {
        const data = imageData.data;
        const width = imageData.width;
        const height = imageData.height;
        const tempData = new Uint8ClampedArray(data);
        
        for (let y = 1; y < height - 1; y++) {
            for (let x = 1; x < width - 1; x++) {
                for (let c = 0; c < 3; c++) {
                    const values = [];
                    for (let ky = -1; ky <= 1; ky++) {
                        for (let kx = -1; kx <= 1; kx++) {
                            const idx = ((y + ky) * width + (x + kx)) * 4 + c;
                            values.push(tempData[idx]);
                        }
                    }
                    values.sort((a, b) => a - b);
                    const idx = (y * width + x) * 4 + c;
                    data[idx] = values[4]; // Median
                }
            }
        }
        
        return imageData;
    }
    
    // Process with specific mode
    async process(mode = 'balanced') {
        const img = await this.loadImage();
        const { canvas, ctx } = await this.scaleImage(img, 3); // 3x scaling for better detail
        
        let imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        
        switch (mode) {
            case 'highContrast':
                // Best for light text on dark backgrounds
                imageData = this.grayscale(imageData);
                imageData = this.bilateralFilter(imageData); // Better noise reduction
                imageData = this.contrast(imageData, 2.2);
                ctx.putImageData(imageData, 0, 0);
                this.sharpen(ctx, canvas);
                imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                imageData = this.adaptiveThreshold(imageData, 19, 12);
                imageData = this.dilate(imageData, 1); // Thicken text slightly
                break;
                
            case 'adaptive':
                // Best for uneven lighting
                imageData = this.grayscale(imageData);
                imageData = this.bilateralFilter(imageData);
                imageData = this.adaptiveThreshold(imageData, 23, 10);
                break;
                
            case 'sharp':
                // Best for blurry images
                imageData = this.grayscale(imageData);
                imageData = this.bilateralFilter(imageData);
                imageData = this.contrast(imageData, 1.4);
                ctx.putImageData(imageData, 0, 0);
                this.sharpen(ctx, canvas);
                this.sharpen(ctx, canvas); // Double sharpen
                imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                imageData = this.dilate(imageData, 1);
                break;
                
            case 'clean':
                // Best for clean, well-lit book covers
                imageData = this.grayscale(imageData);
                imageData = this.contrast(imageData, 1.6);
                imageData = this.bilateralFilter(imageData);
                ctx.putImageData(imageData, 0, 0);
                this.sharpen(ctx, canvas);
                imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                break;
                
            case 'balanced':
            default:
                // General purpose - optimized for book covers
                imageData = this.grayscale(imageData);
                imageData = this.bilateralFilter(imageData); // Remove noise while preserving edges
                imageData = this.contrast(imageData, 1.7);
                ctx.putImageData(imageData, 0, 0);
                this.sharpen(ctx, canvas);
                imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                imageData = this.dilate(imageData, 1); // Make text slightly bolder
                break;
        }
        
        ctx.putImageData(imageData, 0, 0);
        return canvas.toDataURL('image/png');
    }
}

// Advanced OCR with multiple passes
async function performAdvancedOCR(imageData, updateProgress) {
    const preprocessor = new ImagePreprocessor(imageData);
    const modes = ['balanced', 'clean', 'highContrast', 'adaptive', 'sharp'];
    const results = [];
    
    // Create worker with optimized settings
    const worker = await Tesseract.createWorker({
        logger: m => {
            if (m.status === 'recognizing text') {
                updateProgress(m.progress);
            }
        }
    });
    
    await worker.loadLanguage('eng');
    await worker.initialize('eng');
    
    // Optimal Tesseract parameters for book covers - improved for better accuracy
    await worker.setParameters({
        tessedit_pageseg_mode: '1', // Automatic page segmentation with OSD (Orientation and Script Detection)
        tessedit_ocr_engine_mode: '1', // Neural nets LSTM engine only (more accurate)
        preserve_interword_spaces: '1',
        textord_heavy_nr: '1', // Heavy noise removal
        textord_min_linesize: '1.5',
        tessedit_char_blacklist: '|[]{}\\<>@#$%^&*_+=~`', // Remove common OCR errors
        language_model_penalty_non_dict_word: '0.5',
        language_model_penalty_non_freq_dict_word: '0.5',
    });
    
    // Process with multiple enhancement modes
    const debugContainer = document.getElementById('ocr-results-container');
    if (debugContainer) {
        debugContainer.innerHTML = '';
        document.getElementById('ocr-debug').style.display = 'block';
    }
    
    for (let i = 0; i < modes.length; i++) {
        const mode = modes[i];
        console.log(`Processing with mode: ${mode}`);
        
        try {
            const processedImage = await preprocessor.process(mode);
            const { data } = await worker.recognize(processedImage);
            
            results.push({
                mode: mode,
                text: data.text,
                confidence: data.confidence,
                words: data.words || [],
                processedImage: processedImage
            });
            
            console.log(`Mode ${mode}: confidence=${data.confidence}, length=${data.text.length}`);
            
            // Add debug visualization
            if (debugContainer) {
                const resultDiv = document.createElement('div');
                resultDiv.className = 'mb-3 p-3 border rounded';
                resultDiv.innerHTML = `
                    <h6><strong>${mode}</strong> - Confidence: ${Math.round(data.confidence)}%</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <img src="${processedImage}" style="width: 100%; border: 1px solid #ddd;" alt="${mode}">
                        </div>
                        <div class="col-md-8">
                            <pre style="max-height: 150px; overflow-y: auto; font-size: 11px; background: #f8f9fa; padding: 10px;">${data.text}</pre>
                        </div>
                    </div>
                `;
                debugContainer.appendChild(resultDiv);
            }
        } catch (e) {
            console.error(`Error with mode ${mode}:`, e);
        }
    }
    
    // Also try original image
    try {
        const { data } = await worker.recognize(imageData);
        results.push({
            mode: 'original',
            text: data.text,
            confidence: data.confidence,
            words: data.words || []
        });
        console.log(`Mode original: confidence=${data.confidence}, length=${data.text.length}`);
    } catch (e) {
        console.error('Error with original:', e);
    }
    
    await worker.terminate();
    
    // Select best result based on confidence and text quality
    let bestResult = results[0];
    for (const result of results) {
        // Prefer higher confidence
        if (result.confidence > bestResult.confidence) {
            bestResult = result;
        }
        // If similar confidence, prefer more text (but not garbage)
        else if (Math.abs(result.confidence - bestResult.confidence) < 5) {
            const qualityScore = getTextQualityScore(result.text);
            const bestQualityScore = getTextQualityScore(bestResult.text);
            if (qualityScore > bestQualityScore) {
                bestResult = result;
            }
        }
    }
    
    console.log(`Selected mode: ${bestResult.mode} with confidence: ${bestResult.confidence}`);
    return bestResult;
}

// Calculate text quality score
function getTextQualityScore(text) {
    if (!text) return 0;
    
    let score = 0;
    const lines = text.split('\n').filter(l => l.trim().length > 0);
    
    // More lines = better (to a point)
    score += Math.min(lines.length * 5, 50);
    
    // Check for readable words (letters only, reasonable length)
    const words = text.match(/[A-Za-z]{2,}/g) || [];
    score += words.length * 2;
    
    // Penalize garbage characters
    const garbageChars = text.match(/[^\w\s.,;:'"!?()-]/g) || [];
    score -= garbageChars.length;
    
    // Bonus for common book-related words
    const bookWords = ['by', 'author', 'edition', 'isbn', 'copyright', 'published', 'the', 'and', 'of'];
    for (const word of bookWords) {
        if (text.toLowerCase().includes(word)) {
            score += 10;
        }
    }
    
    return score;
}

// Process field-specific OCR
document.getElementById('process-ocr-btn').addEventListener('click', async function() {
    if (!capturedImageData) {
        Swal.fire({
            icon: 'warning',
            title: 'No Image',
            text: 'Please capture or upload an image first.'
        });
        return;
    }
    
    document.getElementById('ocr-progress').style.display = 'block';
    document.getElementById('ocr-result').style.display = 'none';
    document.getElementById('ocr-status').textContent = `Scanning ${currentField}...`;
    document.getElementById('ocr-progress-bar').style.width = '10%';
    
    try {
        // Use simpler, faster OCR for individual fields
        const worker = await Tesseract.createWorker({
            logger: m => {
                if (m.status === 'recognizing text') {
                    const progress = 10 + Math.round(m.progress * 80);
                    document.getElementById('ocr-progress-bar').style.width = progress + '%';
                }
            }
        });
        
        await worker.loadLanguage('eng');
        await worker.initialize('eng');
        
        // Configure based on field type
        let psmMode = '7'; // Single line of text
        if (currentField === 'title' || currentField === 'subtitle') {
            psmMode = '6'; // Single uniform block of text
        } else if (currentField === 'isbn') {
            psmMode = '7'; // Single line
        }
        
        await worker.setParameters({
            tessedit_pageseg_mode: psmMode,
            tessedit_ocr_engine_mode: '1', // LSTM only
            preserve_interword_spaces: '1',
        });
        
        // Preprocess image for better accuracy
        const preprocessor = new ImagePreprocessor(capturedImageData);
        const processedImage = await preprocessor.process('clean');
        
        const { data } = await worker.recognize(processedImage);
        await worker.terminate();
        
        // Clean up the extracted text based on field type
        let extractedText = data.text.trim();
        extractedText = cleanExtractedText(extractedText, currentField);
        
        console.log('=== Field OCR Result ===');
        console.log('Field:', currentField);
        console.log('Confidence:', data.confidence);
        console.log('Raw Text:', data.text);
        console.log('Cleaned Text:', extractedText);
        
        // Hide progress, show result
        document.getElementById('ocr-progress').style.display = 'none';
        document.getElementById('ocr-result').style.display = 'block';
        document.getElementById('detected-text').textContent = extractedText;
        
        // Store for accept button
        window.lastExtractedText = extractedText;
        
    } catch (error) {
        console.error('OCR Error:', error);
        document.getElementById('ocr-progress').style.display = 'none';
        Swal.fire({
            icon: 'error',
            title: 'OCR Failed',
            text: 'Unable to scan text. Please try again or enter manually.'
        });
    }
});

// Clean extracted text based on field type
function cleanExtractedText(text, fieldType) {
    // Remove excessive whitespace
    text = text.replace(/\s+/g, ' ').trim();
    
    // Remove common OCR artifacts
    text = text.replace(/[|]/g, 'I');
    text = text.replace(/['']/g, "'");
    
    switch(fieldType) {
        case 'title':
        case 'subtitle':
            // Remove non-printable characters
            text = text.replace(/[^\w\s.,;:'"!?()-]/g, '');
            // Capitalize first letter
            text = text.charAt(0).toUpperCase() + text.slice(1);
            break;
            
        case 'author':
            // Clean author name
            text = text.replace(/[^\w\s.,'-]/g, '');
            // Remove common prefixes if captured
            text = text.replace(/^(by|BY|By)[:\s]+/i, '');
            break;
            
        case 'isbn':
            // Extract only digits and X
            text = text.replace(/[^0-9X]/g, '');
            // Format ISBN
            if (text.length === 10) {
                text = text.replace(/(\d{1})(\d{3})(\d{5})(\d{1})/, '$1-$2-$3-$4');
            } else if (text.length === 13) {
                text = text.replace(/(\d{3})(\d{1})(\d{2})(\d{6})(\d{1})/, '$1-$2-$3-$4-$5');
            }
            break;
            
        case 'year':
            // Extract 4-digit year
            const yearMatch = text.match(/\b(19|20)\d{2}\b/);
            if (yearMatch) {
                text = yearMatch[0];
            }
            break;
    }
    
    return text;
}

// Accept OCR result
document.getElementById('accept-result-btn').addEventListener('click', function() {
    const extractedText = window.lastExtractedText;
    
    // Populate the appropriate form field
    switch(currentField) {
        case 'title':
            document.getElementById('book_title').value = extractedText;
            break;
        case 'author':
            document.getElementById('book_author').value = extractedText;
            // Generate author code
            const nameParts = extractedText.split(/\s+/);
            const lastName = nameParts[nameParts.length - 1].replace(/[^a-zA-Z]/g, '');
            if (lastName.length >= 3) {
                document.getElementById('author_code').value = lastName.substring(0, 3).toUpperCase();
            }
            break;
        case 'isbn':
            document.getElementById('book_isbn').value = extractedText;
            break;
        case 'year':
            document.getElementById('book_yearpub').value = extractedText + '-01-01';
            document.getElementById('copyright_year').value = extractedText;
            break;
        case 'subtitle':
            document.getElementById('subtitle').value = extractedText;
            break;
    }
    
    // Hide result, show success message
    document.getElementById('ocr-result').style.display = 'none';
    document.getElementById('image-preview-container').style.display = 'none';
    
    Swal.fire({
        icon: 'success',
        title: 'Field Updated!',
        text: `${currentField.charAt(0).toUpperCase() + currentField.slice(1)} has been filled.`,
        timer: 1500,
        showConfirmButton: false
    });
});

// Retry scan
document.getElementById('retry-scan-btn').addEventListener('click', function() {
    document.getElementById('ocr-result').style.display = 'none';
    document.getElementById('image-preview-container').style.display = 'none';
});

// Parse OCR text and populate form fields
function parseOCRText(text) {
    const lines = text.split('\n').map(line => line.trim()).filter(line => line.length > 0);
    const textLower = text.toLowerCase();
    
    console.log('=== OCR Extracted Text ===');
    console.log(text);
    console.log('=== Lines ===');
    console.log(lines);
    
    // Initialize extraction results
    let extractedData = {
        title: '',
        subtitle: '',
        author: '',
        isbn: '',
        year: '',
        edition: '',
        publisher: '',
        dewey: '',
        genre: ''
    };
    
    // ===== ISBN EXTRACTION =====
    // Pattern 1: ISBN with label (ISBN: 978-X-XXX-XXXXX-X or ISBN-13: ...)
    let isbnMatch = text.match(/ISBN(?:-?(?:10|13))?[:\s-]*(\d{1,5}[-\s]?\d{1,7}[-\s]?\d{1,7}[-\s]?[\dX])/i);
    if (isbnMatch) {
        extractedData.isbn = isbnMatch[1].replace(/\s/g, '-');
    }
    
    // Pattern 2: Standalone ISBN number (13 or 10 digits with optional hyphens)
    if (!extractedData.isbn) {
        isbnMatch = text.match(/\b(97[89][-\s]?\d{1,5}[-\s]?\d{1,7}[-\s]?\d{1,7}[-\s]?\d)\b/);
        if (isbnMatch) {
            extractedData.isbn = isbnMatch[1].replace(/\s/g, '-');
        }
    }
    
    // ===== YEAR EXTRACTION =====
    // Look for copyright year (© 2024 or Copyright 2024)
    let yearMatch = text.match(/(?:©|Copyright|copyright|©️)\s*(19|20)\d{2}/);
    if (yearMatch) {
        extractedData.year = yearMatch[1] + yearMatch[0].slice(-2);
    }
    
    // Fallback: Any 4-digit year between 1900-2099
    if (!extractedData.year) {
        yearMatch = text.match(/\b(19|20)\d{2}\b/);
        if (yearMatch) {
            extractedData.year = yearMatch[0];
        }
    }
    
    // ===== EDITION EXTRACTION =====
    // Pattern 1: Numbered editions (1st, 2nd, 3rd, etc.)
    let editionMatch = text.match(/(\d+(?:st|nd|rd|th)\s+(?:Edition|Ed\.?|edition))/i);
    if (editionMatch) {
        extractedData.edition = editionMatch[1].trim();
    }
    
    // Pattern 2: Written editions (First Edition, Second Edition, etc.)
    if (!extractedData.edition) {
        editionMatch = text.match(/(First|Second|Third|Fourth|Fifth|Sixth|Seventh|Eighth|Ninth|Tenth)\s+Edition/i);
        if (editionMatch) {
            extractedData.edition = editionMatch[0].trim();
        }
    }
    
    // Pattern 3: Revised/Updated editions
    if (!extractedData.edition) {
        editionMatch = text.match(/(Revised|Updated|New|Latest)\s+Edition/i);
        if (editionMatch) {
            extractedData.edition = editionMatch[0].trim();
        }
    }
    
    // ===== PUBLISHER EXTRACTION =====
    // Common publisher patterns
    const publisherPatterns = [
        /(?:Published by|Publisher:?)\s+([A-Z][A-Za-z\s&]+(?:Press|Publishing|Publishers|Books|House))/i,
        /\b([A-Z][A-Za-z\s&]+(?:Press|Publishing|Publishers|Books|House))\b/
    ];
    
    for (let pattern of publisherPatterns) {
        const pubMatch = text.match(pattern);
        if (pubMatch) {
            extractedData.publisher = pubMatch[1].trim();
            break;
        }
    }
    
    // ===== DEWEY DECIMAL CLASSIFICATION =====
    // Pattern: 3 digits, optionally followed by decimal and more digits (e.g., 612.1, 500.5)
    const deweyMatch = text.match(/\b(\d{3}(?:\.\d+)?)\b/);
    if (deweyMatch) {
        const deweyNum = parseFloat(deweyMatch[1]);
        // Validate it's in typical Dewey range (000-999)
        if (deweyNum >= 0 && deweyNum < 1000) {
            extractedData.dewey = deweyMatch[1];
        }
    }
    
    // ===== AUTHOR EXTRACTION =====
    let author = '';
    
    // Clean text for better matching - remove OCR artifacts
    const cleanText = text.replace(/[|]/g, 'I').replace(/[0O]/g, 'O');
    
    // Pattern 1: "by [Author Name]" or "By: [Author Name]" - most reliable
    const byMatch = cleanText.match(/(?:by|BY|By)[:\s]+([A-Z][a-z]+(?:\s+[A-Z]\.?\s*)?(?:\s+[A-Z]['']?[A-Z]?[a-z]+)+)/);
    if (byMatch) {
        author = byMatch[1].trim().replace(/['']/g, "'");
    }
    
    // Pattern 2: Professional titles (Dr., Prof., etc.)
    if (!author) {
        const titleMatch = cleanText.match(/((?:Dr\.|Prof\.|Mr\.|Ms\.|Mrs\.|PhD|MD)\s+[A-Z][a-z]+(?:\s+[A-Z]\.?\s*)?(?:\s+[A-Z]['']?[A-Z]?[a-z]+)+)/);
        if (titleMatch) {
            author = titleMatch[1].trim().replace(/['']/g, "'");
        }
    }
    
    // Pattern 3: Name with middle initial (e.g., "John D. Smith")
    if (!author) {
        const middleInitialMatch = cleanText.match(/\b([A-Z][a-z]+\s+[A-Z]\.\s+[A-Z]['']?[a-z]+)\b/);
        if (middleInitialMatch) {
            author = middleInitialMatch[1].trim().replace(/['']/g, "'");
        }
    }
    
    // Pattern 4: Look for names with apostrophes (O'Connor, D'Angelo, etc.)
    if (!author) {
        const apostropheMatch = cleanText.match(/\b([A-Z][a-z]+\s+[A-Z][''][A-Z]?[a-z]+)\b/);
        if (apostropheMatch) {
            author = apostropheMatch[1].trim().replace(/['']/g, "'");
        }
    }
    
    // Pattern 5: Standard name patterns in lines - improved
    if (!author) {
        for (let line of lines) {
            // Skip very short or very long lines
            if (line.length < 4 || line.length > 60) continue;
            
            // Clean the line
            const cleanLine = line.replace(/[|]/g, 'I').replace(/['']/g, "'");
            
            // Match name patterns with better apostrophe handling
            const namePattern = /^(?:Dr\.|Prof\.|Mr\.|Ms\.|Mrs\.)?\s*[A-Z][a-z]+(?:\s+[A-Z]\.?\s*)?(?:\s+[A-Z]['']?[A-Z]?[a-z]+){1,3}$/;
            
            if (namePattern.test(cleanLine)) {
                const lineLower = cleanLine.toLowerCase();
                // Avoid lines that are all caps or contain non-name words
                if (cleanLine !== cleanLine.toUpperCase() && 
                    !lineLower.includes('edition') && 
                    !lineLower.includes('press') &&
                    !lineLower.includes('publishing') &&
                    !lineLower.includes('book') &&
                    !lineLower.includes('novel') &&
                    !lineLower.includes('story')) {
                    author = cleanLine.trim();
                    break;
                }
            }
        }
    }
    
    extractedData.author = author;
    
    // ===== TITLE EXTRACTION =====
    let title = '';
    let subtitle = '';
    
    // Clean lines for better title detection
    const cleanedLines = lines.map(line => {
        return line.replace(/[|]/g, 'I')
                  .replace(/['']/g, "'")
                  .trim();
    });
    
    // Create a list of words/phrases to exclude from title candidates
    const excludePatterns = [
        extractedData.author,
        extractedData.edition,
        extractedData.publisher,
        'isbn', 'edition', 'ed.', 'press', 'publishing', 'publisher',
        'copyright', '©', 'all rights reserved', 'by ', 'dr.', 'prof.'
    ].filter(Boolean).map(s => s.toLowerCase());
    
    // Filter title candidates with improved logic
    const titleCandidates = cleanedLines.filter(line => {
        const lineLower = line.toLowerCase();
        
        // Skip if matches excluded patterns
        for (let exclude of excludePatterns) {
            if (lineLower.includes(exclude)) return false;
        }
        
        // Skip year-only lines
        if (/^\d{4}$/.test(line)) return false;
        
        // Skip ISBN lines
        if (/isbn/i.test(line)) return false;
        
        // Skip very short lines (less than 3 characters)
        if (line.length < 3) return false;
        
        // Skip lines that are mostly numbers (more than 50% digits)
        const digitCount = (line.match(/\d/g) || []).length;
        if (digitCount > line.length * 0.5) return false;
        
        // Skip lines with common non-title words
        if (/\b(volume|vol\.|page|pg\.|chapter|ch\.)\b/i.test(line)) return false;
        
        return true;
    });
    
    // Strategy 1: Find prominent text (usually larger/longer on covers)
    // Book titles are typically the longest substantial text
    if (titleCandidates.length > 0) {
        const scoredCandidates = titleCandidates.map((line, index) => {
            let score = 0;
            
            // Base score on length (longer titles are more prominent)
            score += Math.min(line.length * 2, 100);
            
            // Strong bonus for being in the first 3 lines (titles appear early)
            if (index === 0) score += 50;
            else if (index === 1) score += 35;
            else if (index === 2) score += 20;
            else if (index < titleCandidates.length / 3) score += 10;
            
            // Bonus for having good letter-to-total ratio (mostly letters)
            const letterRatio = line.replace(/[^a-zA-Z]/g, '').length / line.length;
            if (letterRatio > 0.8) score += 25;
            else if (letterRatio > 0.7) score += 15;
            else if (letterRatio > 0.6) score += 5;
            
            // Bonus for title case (starts with capital)
            if (/^[A-Z]/.test(line)) score += 15;
            
            // Bonus for all caps (common for titles)
            if (line === line.toUpperCase() && line.length > 3) score += 20;
            
            // Penalty for having numbers (unless it's part of the title)
            const hasNumbers = /\d/.test(line);
            if (hasNumbers) score -= 10;
            
            // Penalty for very long lines (likely not a title)
            if (line.length > 100) score -= 30;
            
            // Penalty for lines with special characters that aren't typical in titles
            if (/[@#$%^&*()_+=\[\]{}\\|<>?~`]/.test(line)) score -= 20;
            
            return { line, score, index };
        });
        
        scoredCandidates.sort((a, b) => b.score - a.score);
        
        // Select the highest scoring candidate
        if (scoredCandidates.length > 0 && scoredCandidates[0].score > 0) {
            title = scoredCandidates[0].line.trim();
            
            console.log('Title candidates with scores:');
            scoredCandidates.slice(0, 5).forEach(c => {
                console.log(`  "${c.line}" - Score: ${c.score}`);
            });
        }
    }
    
    // Strategy 2: Handle title with subtitle (separated by colon or dash)
    if (title && (title.includes(':') || title.includes(' - ') || title.includes(' – '))) {
        const parts = title.split(/[:\-–]/).map(p => p.trim());
        if (parts.length >= 2) {
            title = parts[0];
            subtitle = parts.slice(1).join(': ');
        }
    }
    
    // Strategy 3: Look for subtitle on next line
    if (title && !subtitle && !extractedData.edition) {
        const titleIndex = lines.indexOf(title);
        if (titleIndex >= 0 && titleIndex < lines.length - 1) {
            const nextLine = lines[titleIndex + 1];
            
            // Check if next line could be a subtitle
            if (nextLine.length > 3 && 
                nextLine.length < title.length && 
                nextLine.length < 100 &&
                !extractedData.author.includes(nextLine) &&
                !/isbn|copyright|©/i.test(nextLine)) {
                subtitle = nextLine;
            }
        }
    }
    
    // If edition was found but no subtitle, use edition as subtitle
    if (extractedData.edition && !subtitle) {
        subtitle = extractedData.edition;
    }
    
    extractedData.title = title;
    extractedData.subtitle = subtitle;
    
    // ===== GENRE DETECTION (Basic) =====
    // Try to infer genre from title/subtitle keywords
    const genreKeywords = {
        'Fiction': ['novel', 'story', 'tales', 'fiction'],
        'Science': ['science', 'biology', 'chemistry', 'physics', 'anatomy', 'body'],
        'History': ['history', 'historical', 'war', 'ancient'],
        'Biography': ['biography', 'autobiography', 'memoir', 'life of'],
        'Technology': ['technology', 'computer', 'programming', 'digital'],
        'Medical': ['medical', 'medicine', 'health', 'anatomy', 'physiology'],
        'Education': ['education', 'teaching', 'learning', 'textbook'],
        'Business': ['business', 'management', 'economics', 'finance'],
        'Self-Help': ['self-help', 'guide', 'how to', 'improve'],
        'Reference': ['encyclopedia', 'dictionary', 'reference', 'handbook']
    };
    
    const fullText = (title + ' ' + subtitle).toLowerCase();
    for (let [genre, keywords] of Object.entries(genreKeywords)) {
        for (let keyword of keywords) {
            if (fullText.includes(keyword)) {
                extractedData.genre = genre;
                break;
            }
        }
        if (extractedData.genre) break;
    }
    
    // ===== POPULATE FORM FIELDS =====
    if (extractedData.title) {
        document.getElementById('book_title').value = extractedData.title.trim();
    }
    
    if (extractedData.subtitle) {
        document.getElementById('subtitle').value = extractedData.subtitle.trim();
    }
    
    if (extractedData.author) {
        document.getElementById('book_author').value = extractedData.author.trim();
    }
    
    if (extractedData.isbn) {
        document.getElementById('book_isbn').value = extractedData.isbn;
    }
    
    if (extractedData.year) {
        document.getElementById('book_yearpub').value = extractedData.year + '-01-01';
        document.getElementById('copyright_year').value = extractedData.year;
    }
    
    if (extractedData.dewey) {
        document.getElementById('dewey_classification').value = extractedData.dewey;
    }
    
    if (extractedData.genre) {
        const genreSelect = document.getElementById('book_genre');
        if (genreSelect) {
            // Try to match with existing options
            for (let option of genreSelect.options) {
                if (option.text.toLowerCase().includes(extractedData.genre.toLowerCase())) {
                    genreSelect.value = option.value;
                    break;
                }
            }
        }
    }
    
    // Generate author code (first 3 letters of last name, uppercase)
    if (extractedData.author) {
        const nameParts = extractedData.author.split(/\s+/);
        const lastName = nameParts[nameParts.length - 1].replace(/[^a-zA-Z]/g, '');
        if (lastName.length >= 3) {
            document.getElementById('author_code').value = lastName.substring(0, 3).toUpperCase();
        }
    }
    
    // ===== FALLBACK HEURISTICS =====
    if (!extractedData.title && lines.length > 0) {
        const fallbackTitle = lines.find(line => line.length > 5 && line.length < 150);
        if (fallbackTitle) {
            document.getElementById('book_title').value = fallbackTitle;
        }
    }
    
    if (!extractedData.author && lines.length > 1) {
        const fallbackAuthor = lines.find(line => {
            const words = line.split(/\s+/);
            return words.length >= 2 && words.length <= 4 && 
                   /^[A-Z]/.test(line) && 
                   line.length < 50 &&
                   !line.includes(':') &&
                   !line.toLowerCase().includes('edition');
        });
        if (fallbackAuthor) {
            document.getElementById('book_author').value = fallbackAuthor;
            
            // Generate author code from fallback
            const nameParts = fallbackAuthor.split(/\s+/);
            const lastName = nameParts[nameParts.length - 1].replace(/[^a-zA-Z]/g, '');
            if (lastName.length >= 3) {
                document.getElementById('author_code').value = lastName.substring(0, 3).toUpperCase();
            }
        }
    }
    
    console.log('=== Parsed Results ===');
    console.log('Title:', extractedData.title);
    console.log('Subtitle:', extractedData.subtitle);
    console.log('Author:', extractedData.author);
    console.log('ISBN:', extractedData.isbn);
    console.log('Year:', extractedData.year);
    console.log('Edition:', extractedData.edition);
    console.log('Publisher:', extractedData.publisher);
    console.log('Dewey:', extractedData.dewey);
    console.log('Genre:', extractedData.genre);
}

// Format ISBN
document.getElementById('book_isbn').addEventListener('input', function() {
    let digits = this.value.replace(/[-\s]/g, '');
    if (digits.length === 10) {
        this.value = digits.replace(/(\d{1})(\d{3})(\d{5})(\d{1})/, '$1-$2-$3-$4');
    } else if (digits.length === 13) {
        this.value = digits.replace(/(\d{3})(\d{1})(\d{2})(\d{6})(\d{1})/, '$1-$2-$3-$4-$5');
    }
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

// Form submission with confirmation
document.getElementById('ocr-book-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    Swal.fire({
        title: 'Add Book?',
        text: "Do you want to add this book to the collection?",
        icon: 'question',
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
