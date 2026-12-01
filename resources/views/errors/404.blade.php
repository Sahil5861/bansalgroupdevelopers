@extends('frontend.layout')

@push('css')
    <style>
        .error-page {
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-code {
            font-size: clamp(100px, 18vw, 180px);
            font-weight: 800;
            line-height: 1;
            color: #c9a45c;
            margin-bottom: 20px;
        }

        .error-page h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .error-page p {
            max-width: 550px;
            margin: 0 auto 25px;
            color: #777;
            line-height: 1.7;
        }
    </style>
@endpush

@section('main')
    <section class="error-page">
        <div class="container text-center py-5">

            <h1 class="error-code">404</h1>

            <h2>Oops! Page Not Found</h2>

            <p>
                The page you're looking for may have been removed,
                had its name changed, or is temporarily unavailable.
            </p>

            <a href="{{ route('home') }}" class="btnx">
                <i class="bi bi-house"></i> Back to Home
            </a>

        </div>
    </section>
@endsection
