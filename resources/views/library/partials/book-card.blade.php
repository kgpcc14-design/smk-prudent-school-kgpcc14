<article class="book-card" data-tilt>
    <div class="book-cover">
        <img src="{{ asset($book->cover_image ?: 'images/library/cover-navy.svg') }}" alt="Sampul {{ $book->title }}" loading="lazy" />
    </div>
    <div class="book-body">
        <span class="book-cat">{{ $book->category->name ?? 'Umum' }} • {{ $book->code }}</span>
        <h3 class="book-title">{{ $book->title }}</h3>
        <div class="book-meta">{{ $book->author }} • {{ $book->publication_year }}</div>
        <div class="book-footer">
            @php
                $statusClass = match ($book->availability_status) {
                    'Tersedia' => 'status-available',
                    'Dipinjam' => 'status-borrowed',
                    default => 'status-archived',
                };
            @endphp
            <span class="status-pill {{ $statusClass }}">{{ $book->availability_status }}</span>
            <a href="{{ route('library.book', $book) }}" class="btn btn-outline btn-sm">Detail →</a>
        </div>
    </div>
</article>
