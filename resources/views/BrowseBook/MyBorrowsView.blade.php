@extends('Layouts.vuexy')

@section('title', 'My Borrowed Books')

@section('content')

@push('page-styles')
<style>
  .status-badge {
    padding: 0.35rem 0.65rem;
    border-radius: 0.25rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #fff;
  }
  .status-pending { background-color: #ffc107; color: #000; }
  .status-approved { background-color: #28a745; }
  .status-returned { background-color: #6c757d; }
  .status-rejected { background-color: #dc3545; }
</style>
@endpush

<div class="card">
  <div class="card-header">
    <h4 class="card-title">My Borrowed Books</h4>
  </div>
  <div class="card-body">
    @if($borrows->count() > 0)
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead>
            <tr>
              <th>Cover</th>
              <th>Title</th>
              <th>Author</th>
              <th>Status</th>
              <th>Borrowed On</th>
              <th>Return Date</th>
              <th>Days Left</th>
            </tr>
          </thead>
          <tbody>
            @foreach($borrows as $borrow)
              <tr>
                <td>
                  <img src="{{ $borrow->book->book_cimage ? asset('assets/' . $borrow->book->book_cimage) : asset('storage/assets/default-book.jpg') }}" 
                       alt="{{ $borrow->book->book_title }}" 
                       style="width: 60px; height: 80px; object-fit: cover; border-radius: 4px;">
                </td>
                <td>{{ $borrow->book->book_title }}</td>
                <td>{{ $borrow->book->book_author }}</td>
                <td>
                  <span class="status-badge status-{{ strtolower($borrow->status) }}">
                    {{ $borrow->status }}
                  </span>
                </td>
                <td>{{ $borrow->created_at->format('M d, Y') }}</td>
                <td>
                  @if($borrow->due_date && $borrow->status === 'Approved')
                    {{ \Carbon\Carbon::parse($borrow->due_date)->format('M d, Y') }}
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>
                  @if($borrow->due_date && $borrow->status === 'Approved')
                    @php
                      $due = \Carbon\Carbon::parse($borrow->due_date);
                      $now = \Carbon\Carbon::now();
                      $diff = (int) $now->diffInDays($due, false);
                    @endphp
                    @if($diff > 0)
                      <span class="badge bg-info">{{ $diff }} day{{ $diff > 1 ? 's' : '' }} left</span>
                    @elseif($diff === 0)
                      <span class="badge bg-warning">Due today</span>
                    @else
                      <span class="badge bg-danger">{{ abs($diff) }} day{{ abs($diff) > 1 ? 's' : '' }} overdue</span>
                    @endif
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-3">
        {{ $borrows->links('pagination::bootstrap-5') }}
      </div>
    @else
      <p class="text-muted text-center">You haven’t borrowed any books yet.</p>
    @endif
  </div>
</div>

@endsection
