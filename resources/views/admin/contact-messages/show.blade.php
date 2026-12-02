@extends('layouts.admin')

@section('title', 'View Contact Message')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">Contact Message</h2>

    <div class="card">
        <div class="card-body">

            <p><strong>From:</strong> {{ $message->name }}</p>

            <p><strong>Email:</strong> {{ $message->email }}</p>

            <p><strong>Date:</strong> {{ $message->created_at->format('d M Y, h:i A') }}</p>

            <hr>

            <h5>Message</h5>

            <p style="white-space: pre-wrap;">{{ $message->message }}</p>

            <a href="{{ url('/admin/contact-messages') }}"
               class="btn btn-secondary mt-3">
                Back to Messages
            </a>

        </div>
    </div>

</div>

@endsection