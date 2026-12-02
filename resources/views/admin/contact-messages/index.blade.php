@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">Contact Messages</h2>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($messages->isEmpty())
        <p>No contact messages found.</p>
    @else

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($messages as $message)
                        <tr>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ Str::limit($message->message, 50) }}</td>
                            <td>{{ $message->created_at->format('d M Y') }}</td>
                            <td>
                                @if ($message->is_read)
                                    <span class="badge bg-success">Read</span>
                                @else
                                    <span class="badge bg-warning text-dark">Unread</span>
                                @endif
                            </td>
                            <td>
    <div class="d-flex align-items-center gap-2">

        <!-- Edit Icon -->
        <a href="{{ url('/admin/contact-messages/' . $message->id) }}"
           class="btn btn-sm text-white action-btn"
           style="background-color: #010408;"
           title="View">

            <i class="bi bi-pencil-fill"></i>
        </a>

        <!-- Delete Icon -->
        <form action="{{ url('/admin/contact-messages/' . $message->id) }}"
              method="POST"
              onsubmit="return confirm('Delete this message?');">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-sm btn-danger action-btn"
                    title="Delete">

                <i class="bi bi-trash-fill"></i>
            </button>
        </form>

    </div>
</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif

</div>

@endsection