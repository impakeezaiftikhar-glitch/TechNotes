@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<div class="container-fluid py-5 px-1">
    <div class="row align-items-start g-4">

        <!-- Left Side: Contact Form -->
        <div class="col-lg-6">

            <div class="border rounded-3 p-4 p-md-5 bg-white shadow-sm">

                <h2 class="fw-bold mb-3" style="color: #020811;">
                    Contact Us
                </h2>

                <p class="text-muted mb-4">
                    Have a question or feedback? Send us a message using the form below.
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <p class="mb-0">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/contact" method="POST">
                    @csrf

                    <!-- Name and Email -->
                    <div class="row g-3 mb-3">

                        <div class="col-md-6">
                            <label for="name" class="form-label fw-bold">
                                Your Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control py-2"
                                value="{{ old('name') }}"
                                placeholder="Enter your name"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-bold">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control py-2"
                                value="{{ old('email') }}"
                                placeholder="Enter your email"
                                required
                            >
                        </div>

                    </div>

                    <!-- Message -->
                    <div class="mb-4">
                        <label for="comment" class="form-label fw-bold">
                            Your Message
                        </label>

                        <textarea
                            name="comment"
                            id="comment"
                            class="form-control"
                            rows="5"
                            placeholder="Write your message here..."
                            required
                        >{{ old('comment') }}</textarea>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="btn text-white px-4 py-2 fw-semibold"
                        style="background-color: #01040a;">
                        Send Message
                    </button>

                </form>

            </div>
        </div>

        <!-- Right Side: Separate Image Container -->
        <div class="col-lg-6">

            <div class="border rounded-3 p-3 shadow-sm bg-white h-100">

                <img
                    src="{{ asset('images/contact-us.png') }}"
                    alt="Contact Us"
                    class="img-fluid rounded-3 w-100"
                    style="height: 505px; object-fit: contain;"
                >

            </div>

        </div>

    </div>
</div>

@endsection