@extends('frontend.layout')

@section('meta')
    @isset($page->meta_content)
        {!! $page->meta_content !!}
        <meta name="twitter:image" content="{{ asset('storage' . '/' . $page->image) }}">
        <meta name="twitter:image:alt" content="{{ $page->title }}">
        <meta name="twitter:site" content="">
        <meta property="og:image" content="{{ asset('storage' . '/' . $page->image) }}">
        <meta property="og:image:secure_url" content="{{ asset('storage' . '/' . $page->image) }}">
        <meta property="og:image:alt" content="Industrial and Commercial Properties in Bawana and Bhorgarh, Delhi">
    @endisset
@endsection

@push('css')
    <style>
        /* Location Features */

        .location-features-section {
            margin: 35px 0;
            border-radius: 16px;
        }

        .features-heading {
            margin-bottom: 25px;
        }

        .features-heading h3 {
            font-size: 25px;
            font-weight: 700;
            color: #172b4d;
            margin: 8px 0;
        }

        .features-heading p {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 0;
        }

        .location-feature-card {
            display: flex;
            align-items: center;
            gap: 15px;
            height: 100%;
            min-height: 90px;
            padding: 18px;
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .location-feature-card:hover {
            border-color: #c5a45a;
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.06);
        }

        .feature-icon {
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eef3f9;
            color: #18345b;
            border-radius: 10px;
            font-size: 22px;
        }

        .feature-content h6 {
            font-size: 15px;
            font-weight: 600;
            color: #172b4d;
            margin-bottom: 5px;
        }

        .feature-content p {
            font-size: 13px;
            color: #737d8c;
            margin: 0;
        }

        @media(max-width: 767px) {
            .location-features-section {
                padding: 20px 15px;
            }

            .features-heading h3 {
                font-size: 21px;
            }

            .location-feature-card {
                padding: 14px;
            }
        }

        .location-image-section {
            padding: 20px 0 40px;
        }

        .location-image-wrapper {
            position: relative;
            width: 100%;
            height: 480px;
            overflow: hidden;
            border-radius: 18px;
            background: #e9ecef;
        }

        .location-main-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s ease;
        }

        .location-image-wrapper:hover .location-main-image {
            transform: scale(1.04);
        }

        .location-image-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px;
            background: linear-gradient(to top,
                    rgba(0, 0, 0, 0.65),
                    rgba(0, 0, 0, 0.1) 94%);
            color: #fff;
        }

        .location-image-overlay span {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .location-image-overlay h3 {
            font-size: 36px;
            font-weight: 600;
            color: #fff;
            margin: 0;
        }

        @media (max-width: 767px) {
            .location-image-wrapper {
                height: 280px;
                border-radius: 12px;
            }

            .location-image-overlay {
                padding: 22px;
            }

            .location-image-overlay h3 {
                font-size: 26px;
            }
        }
    </style>
@endpush

@section('main')

    {{-- Location Details --}}
    <section class="section-pad">
        <div class="container position-relative">

            <div class="row justify-content-center">
                <div class="col-lg-12">

                    <div class="location-detail-content">

                        <h1 class="page-title">
                            {{ $page->title }}
                        </h1>


                        <div class="location-description">
                            {!! $page->page_content !!}
                        </div>


                        

                    </div>

                </div>
            </div>

        </div>
    </section>




@endsection
@push('js')
    <script src="{{ asset('frontend/enquiry.js') }}"></script>
@endpush
