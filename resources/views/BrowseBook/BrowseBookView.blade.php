@extends('Layouts.vuexy')

@section('title', 'Browse Book')

@section('content')

@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
<style>
  .book-card { transition: all 0.3s ease-in-out; }
  .book-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
  .book-cover { height: 220px; object-fit: cover; border-radius: 0.5rem; }

  /* Genre colors */
  .badge-genre-fiction       { background-color: #007bff !important; }
  .badge-genre-non-fiction   { background-color: #6c757d !important; }
  .badge-genre-scifi         { background-color: #17a2b8 !important; }
  .badge-genre-fantasy       { background-color: #fd7e14 !important; }
  .badge-genre-biography     { background-color: #28a745 !important; }
  .badge-genre-history       { background-color: #6610f2 !important; }
  .badge-genre-mystery       { background-color: #343a40 !important; }
  .badge-genre-romance       { background-color: #e83e8c !important; }
  .badge-genre-thriller      { background-color: #dc3545 !important; }
  .badge-genre-self-help     { background-color: #20c997 !important; }
  .badge-genre-children      { background-color: #ffc107 !important; color: #000 !important; }
  .badge-genre-technology    { background-color: #0dcaf0 !important; }
  .badge-genre-other         { background-color: #adb5bd !important; }
  .badge[class*="badge-genre-"] { color: #fff !important; cursor: pointer; }
</style>
@endpush

{{-- spinner --}}
@include('components.loader')

<!-- Search Filters -->
<div class="card mb-4">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Search</label>
        <input type="text" id="search-input" class="form-control" placeholder="Search by title, author, ISBN...">
      </div>
      <div class="col-md-2">
        <label class="form-label">Genre</label>
        <select id="filter-genre" class="form-select">
          <option value="">All Genres</option>
          <option value="Fiction">Fiction</option>
          <option value="Non-Fiction">Non-Fiction</option>
          <option value="Science-Fiction">Science Fiction</option>
          <option value="Fantasy">Fantasy</option>
          <option value="Biography">Biography</option>
          <option value="History">History</option>
          <option value="Mystery">Mystery</option>
          <option value="Romance">Romance</option>
          <option value="Thriller">Thriller</option>
          <option value="Self-Help">Self-Help</option>
          <option value="Children">Children</option>
          <option value="Technology">Technology</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Status</label>
        <select id="filter-status" class="form-select">
          <option value="">All Status</option>
          <option value="Available">Available</option>
          <option value="Borrowed">Borrowed</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Sort By</label>
        <select id="filter-sort" class="form-select">
          <option value="title_asc">Title (A-Z)</option>
          <option value="title_desc">Title (Z-A)</option>
          <option value="author_asc">Author (A-Z)</option>
          <option value="newest">Newest First</option>
          <option value="oldest">Oldest First</option>
        </select>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="button" id="clear-filters" class="btn btn-outline-secondary w-100">
          <i class="ti ti-x me-1"></i> Clear
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Books + Pagination -->
<div id="books-container">
  <div class="row g-4">
    @forelse($books as $book)
      <div class="col-md-3 col-sm-6">
        <div class="card book-card h-100">
          <img src="{{ $book->book_cimage ? asset('assets/' . $book->book_cimage) : asset('storage/assets/default-book.jpg') }}" 
               alt="{{ $book->book_title }}" 
               class="book-cover card-img-top">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title text-truncate">{{ $book->book_title }}</h5>
            <p class="text-muted mb-2">by {{ $book->book_author }}</p>

            @php
                $genreClasses = [
                    'fiction'         => 'badge-genre-fiction',
                    'non-fiction'     => 'badge-genre-non-fiction',
                    'science-fiction' => 'badge-genre-scifi',
                    'fantasy'         => 'badge-genre-fantasy',
                    'biography'       => 'badge-genre-biography',
                    'history'         => 'badge-genre-history',
                    'mystery'         => 'badge-genre-mystery',
                    'romance'         => 'badge-genre-romance',
                    'thriller'        => 'badge-genre-thriller',
                    'self-help'       => 'badge-genre-self-help',
                    'children'        => 'badge-genre-children',
                    'technology'      => 'badge-genre-technology',
                    'other'           => 'badge-genre-other',
                ];
                $genreKey = strtolower(str_replace(' ', '-', $book->book_genre));
                $badgeClass = $genreClasses[$genreKey] ?? 'badge-genre-other';
            @endphp

            <div class="mb-3">
              <span class="badge {{ $badgeClass }}">{{ $book->book_genre }}</span>
            </div>

            <div class="mt-auto">
              <a href="{{ route('browsebook.show', $book->book_id) }}" class="btn btn-outline-primary btn-sm w-100 mb-2">
                <i class="ti ti-eye"></i> View Details
              </a>
              @if(in_array($book->book_id, $userBorrows))
                  <button class="btn btn-warning btn-sm w-100" disabled>
                      <i class="ti ti-clock"></i> Pending Approval
                  </button>
              @else

                 @if(Auth::user()->role !== 'super-admin')
                    <form action="{{ route('browsebook.borrow', $book->book_id) }}" method="POST" class="borrow-form">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm w-100 borrow-btn">
                            <i class="ti ti-book"></i> Borrow
                        </button>
                    </form>
                  @endif
              @endif
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12 text-center">
        <p class="text-muted">No books found. Try searching with a different keyword.</p>
      </div>
    @endforelse
  </div>

  <!-- Pagination -->
  <div class="mt-4">
    {{ $books->links('pagination::bootstrap-5') }}
  </div>
</div>

@endsection

@push('page-scripts')
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script>
$(document).ready(function(){
    function fetchBooks(page = 1) {
        let query = $('#search-input').val();
        let genre = $('#filter-genre').val();
        let status = $('#filter-status').val();
        let sort = $('#filter-sort').val();

        $.ajax({
            url: "{{ route('browsebook.index') }}",
            type: "GET",
            data: { 
                search: query, 
                genre: genre,
                status: status,
                sort: sort,
                page: page 
            },
            success: function(response) {
                $('#books-container').html($(response.html).find('#books-container').html());
            }
        });
    }

    // Search typing with debounce
    let searchTimeout;
    $('#search-input').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            fetchBooks(1);
        }, 300);
    });

    // Filter dropdowns change
    $('#filter-genre, #filter-status, #filter-sort').on('change', function() {
        fetchBooks(1);
    });

    // Clear filters
    $('#clear-filters').on('click', function() {
        $('#search-input').val('');
        $('#filter-genre').val('');
        $('#filter-status').val('');
        $('#filter-sort').val('title_asc');
        fetchBooks(1);
    });

    // Pagination AJAX
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        fetchBooks(page);
    });

    // SweetAlert2 confirmation before borrow
    $(document).on('submit', '.borrow-form', function(e) {
        e.preventDefault();
        let form = this;

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you want to borrow this book? this will send a request for approval.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, borrow it!',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'show-cancel-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();

                $('#page-loader').removeClass('hidden');
            }
        });
    });

    // SweetAlert2 session messages
    @if(session('success'))
      Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: "{{ session('success') }}",
        showCancelButton: false,
        showDenyButton: false,
        showConfirmButton: true,
        confirmButtonText: 'OK'
      });
    @endif

    @if(session('error'))
      Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: "{{ session('error') }}",
        showCancelButton: false,
        showDenyButton: false,
        showConfirmButton: true,
        confirmButtonText: 'OK'
      });
    @endif
});
</script>
@endpush
