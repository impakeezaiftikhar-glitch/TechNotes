 
@extends('layouts.app')

@section('title', 'About TechNotes')

@section('content')

<div class="container-fluid pt-0 pb-4 px-1">
    <div class="row align-items-start g-4">

        <!-- Left Side: About Text Container -->
        <div class="col-lg-6">
            <div class="border rounded-3 p-4 p-md-5 bg-white shadow-sm ">

                <h1 class="fw-bold mb-3" style="color: #020914; font-size: 40px;">
                    SHARING KNOWLEDGE
                </h1>

                <h2 class="fw-bold mb-4" style="color: #01050c; font-size: 26px;">
                    EXPLORING THE<br>
                    WORLD OF TECHNOLOGY
                </h2>

                <p class="mb-0" style="font-size: 17px; line-height: 1.9; color: #333; text-align: justify;">
                    TechNotes is a technology and programming blog dedicated to making technical knowledge easier to explore, understand, and apply in everyday learning. We believe technology is constantly evolving, and staying informed about new developments is essential in today's digital world.

We share informative and engaging articles covering programming, web development, artificial intelligence, software development, and emerging technologies. Our content focuses on explaining technical concepts in a simple and accessible way, making it easier for readers to learn new skills and explore different areas of technology.

Our goal is to create a space where technology enthusiasts, students, and aspiring developers can discover useful information, gain valuable insights, and strengthen their technical knowledge. Through TechNotes, we aim to encourage continuous learning, inspire innovation, and keep our readers connected with the ever-changing world of technology.
                </p>

            </div>
        </div>

        <!-- Right Side: Image Container -->
        <div class="col-lg-6">
            <div class="border rounded-3 p-3 bg-white shadow-sm h-100">
                <img
    src="{{ asset('images/about-us.jpg') }}"
    alt="About TechNotes"
    class="about-page-image rounded-3 w-100"
>
            </div>
        </div>

    </div>
</div>

@endsection