<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th scope="col">No.</th>
                    <th scope="col">User</th>
                    <th scope="col">Book</th>
                    <th scope="col" class="text-center">Rent Date</th>
                    <th scope="col" class="text-center">Return Date</th>
                    <th scope="col" class="text-center">Actual Return Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rentlogs as $item)
                    <tr class="{{ $item->actual_return_date == null ? '' : 
                                 ($item->return_date < $item->actual_return_date ? 'late-return' : 'on-time') }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->user->username }}</td>
                        <td>
                            @if ($item->book)
                                {{ $item->book->book_code }} - {{ $item->book->title }}
                            @else
                                Book not found
                            @endif
                        </td>
                        <td class="text-center">{{ $item->rent_date }}</td>
                        <td class="text-center">{{ $item->return_date }}</td>
                        <td class="text-center">{{ $item->actual_return_date ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No rent logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>