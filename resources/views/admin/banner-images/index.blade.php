@extends('admin.app')

@section('section_name', 'Banner Images')

@section('content')

    @php
        $slides = $slides ?? collect();
    @endphp

    <div class="page-head">
        <div>
            <h2>Banner <em>sliders</em></h2>
            <p>Manage your website homepage banner sliders. You can add up to 5 slides.</p>
        </div>
    </div>

    <form action="{{ route('admin.banner-images.store') }}" method="POST" id="bannerForm" enctype="multipart/form-data">

        @csrf

        {{-- Slider Header --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="mb-1">Homepage Sliders</h5>
                <span class="small-x muted">
                    Maximum 5 sliders allowed.
                    <b id="slideCount">{{ $slides->count() ?: 1 }}</b>/5 Added
                </span>
            </div>

            <button type="button" class="btnx btnx-primary" id="addSlide">
                <i class="bi bi-plus-lg"></i> Add New Slider
            </button>
        </div>

        {{-- Slider Container --}}
        <div id="slidesContainer">

            @forelse($slides as $index => $slide)

                <div class="cardx mb-3 slide-card" data-slide-card>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div class="d-flex align-items-center gap-2">
                            <span class="slide-number badge bg-light text-dark">
                                Slider {{ $index + 1 }}
                            </span>

                            <span class="small-x muted slide-order-label">
                                Order: {{ $index + 1 }}
                            </span>
                        </div>

                        <div class="d-flex gap-2">

                            <button type="button" class="btnx btnx-ghost btnx-sm move-up"
                                title="Move Up">
                                <i class="bi bi-arrow-up"></i>
                            </button>

                            <button type="button" class="btnx btnx-ghost btnx-sm move-down"
                                title="Move Down">
                                <i class="bi bi-arrow-down"></i>
                            </button>

                            <button type="button" class="btnx btnx-danger btnx-sm remove-slide">
                                <i class="bi bi-trash"></i>
                            </button>

                        </div>
                    </div>

                    <input type="hidden" name="slides[{{ $index }}][id]"
                        value="{{ $slide->id }}">

                    <input type="hidden" name="slides[{{ $index }}][order]"
                        class="slide-order" value="{{ $index + 1 }}">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="fld">
                                <label class="lbl">Slide Title</label>
                                <input type="text" class="in"
                                    name="slides[{{ $index }}][slide_title]"
                                    value="{{ $slide->slide_title }}"
                                    placeholder="Enter slide title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="fld">
                                <label class="lbl">Tagline</label>
                                <input type="text" class="in"
                                    name="slides[{{ $index }}][slide_tagline]"
                                    value="{{ $slide->slide_tagline }}"
                                    placeholder="Enter slide tagline">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="fld">
                                <label class="lbl">Banner Image</label>
                                <input type="file" class="in"
                                    name="slides[{{ $index }}][banner_image]"
                                    accept="image/jpeg,image/png,image/webp">
                        
                                @if($slide->banner_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $slide->banner_image) }}"
                                            alt="Banner Image"
                                            class="img-thumbnail"
                                            style="width:150px;height:75px;object-fit:cover;border-radius:8px;">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="fld">
                                <label class="lbl">Slide Description</label>
                                <textarea class="in" rows="3"
                                    name="slides[{{ $index }}][slide_description]"
                                    placeholder="Enter slide description">{{ $slide->slide_description }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="fld">
                                <label class="lbl">Button Text</label>
                                <input type="text" class="in"
                                    name="slides[{{ $index }}][slide_button_btn_text]"
                                    value="{{ $slide->slide_button_btn_text }}"
                                    placeholder="e.g. Explore Properties">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="fld">
                                <label class="lbl">Button URL</label>
                                <input type="url" class="in"
                                    name="slides[{{ $index }}][slide_button_url]"
                                    value="{{ $slide->slide_button_url }}"
                                    placeholder="https://example.com/properties">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="fld">
                                <label class="lbl">Status</label>
                                <select class="in" data-cselect
                                    name="slides[{{ $index }}][status]">
                                    <option value="1" {{ $slide->status == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="0" {{ $slide->status == 0 ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                            </div>
                        </div>

                    </div>

                </div>

            @empty

                <div class="cardx mb-3 slide-card" data-slide-card>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <span class="slide-number badge bg-light text-dark">Slider 1</span>
                            <span class="small-x muted slide-order-label">Order: 1</span>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btnx btnx-ghost btnx-sm move-up">
                                <i class="bi bi-arrow-up"></i>
                            </button>
                            <button type="button" class="btnx btnx-ghost btnx-sm move-down">
                                <i class="bi bi-arrow-down"></i>
                            </button>
                            <button type="button" class="btnx btnx-danger btnx-sm remove-slide">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>

                    </div>

                    <input type="hidden" name="slides[0][id]" value="">
                    <input type="hidden" name="slides[0][order]" class="slide-order" value="1">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="fld">
                                <label class="lbl">Slide Title</label>
                                <input type="text" class="in" name="slides[0][slide_title]"
                                    placeholder="Enter slide title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="fld">
                                <label class="lbl">Tagline</label>
                                <input type="text" class="in" name="slides[0][slide_tagline]"
                                    placeholder="Enter slide tagline">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="fld">
                                <label class="lbl">Banner Image</label>
                                <input type="file" class="in"
                                name="slides[0][banner_image]"
                                    accept="image/jpeg,image/png,image/webp">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="fld">
                                <label class="lbl">Slide Description</label>
                                <textarea class="in" rows="3" name="slides[0][slide_description]"
                                    placeholder="Enter slide description"></textarea>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="fld">
                                <label class="lbl">Button Text</label>
                                <input type="text" class="in"
                                    name="slides[0][slide_button_btn_text]"
                                    placeholder="e.g. Explore Properties">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="fld">
                                <label class="lbl">Button URL</label>
                                <input type="url" class="in" name="slides[0][slide_button_btn_url]" placeholder="https://example.com/properties">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="fld">
                                <label class="lbl">Status</label>
                                <select class="in" data-cselect name="slides[0][status]">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>

                    </div>

                </div>

            @endforelse

        </div>

        {{-- Add Slider --}}
        <div class="cardx mb-3 text-center" id="addSlideBox">
            <button type="button" class="btnx btnx-ghost" id="addSlideBottom">
                <i class="bi bi-plus-circle"></i> Add Another Slider
            </button>
            <p class="small-x muted mt-2 mb-0">You can add maximum 5 sliders.</p>
        </div>

        {{-- Save --}}
        <div class="d-flex justify-content-end mb-4">
            <button type="submit" class="btnx btnx-primary" id="saveBanners">
                <i class="bi bi-check-lg"></i> Save Changes
            </button>
        </div>

    </form>

    {{-- Slider Template --}}
    <template id="slideTemplate">

        <div class="cardx mb-3 slide-card" data-slide-card>

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <span class="slide-number badge bg-light text-dark"></span>
                    <span class="small-x muted slide-order-label"></span>
                </div>

                <div class="d-flex gap-2">

                    <button type="button" class="btnx btnx-ghost btnx-sm move-up">
                        <i class="bi bi-arrow-up"></i>
                    </button>

                    <button type="button" class="btnx btnx-ghost btnx-sm move-down">
                        <i class="bi bi-arrow-down"></i>
                    </button>

                    <button type="button" class="btnx btnx-danger btnx-sm remove-slide">
                        <i class="bi bi-trash"></i>
                    </button>

                </div>

            </div>

            <input type="hidden" data-field="id" value="">
            <input type="hidden" data-field="order" class="slide-order">

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="fld">
                        <label class="lbl">Slide Title </label>
                        <input type="text" class="in" data-field="slide_title"
                            placeholder="Enter slide title">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="fld">
                        <label class="lbl">Tagline</label>
                        <input type="text" class="in" data-field="slide_tagline"
                            placeholder="Enter slide tagline">
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="fld">
                        <label class="lbl">Banner Image</label>
                        <input type="file" class="in"
                        data-field="banner_image"
                            accept="image/jpeg,image/png,image/webp">
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="fld">
                        <label class="lbl">Slide Description</label>
                        <textarea class="in" rows="3" data-field="slide_description"
                            placeholder="Enter slide description"></textarea>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="fld">
                        <label class="lbl">Button Text</label>
                        <input type="text" class="in" data-field="slide_button_btn_text"
                            placeholder="e.g. Explore Properties">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="fld">
                        <label class="lbl">Button URL</label>
                        <input type="url" class="in" data-field="slide_button_btn_url"
                            placeholder="https://example.com/properties">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="fld">
                        <label class="lbl">Status</label>
                        <select class="in" data-cselect data-field="status">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>

            </div>

        </div>

    </template>

@endsection

@push('js')

<script>
    $(document).ready(function () {

        const container = $('#slidesContainer');
        const maxSlides = 5;

        function updateSlides() {

            const cards = container.find('[data-slide-card]');

            cards.each(function (index) {

                const card = $(this);
                const number = index + 1;

                card.find('.slide-number').text('Slider ' + number);
                card.find('.slide-order-label').text('Order: ' + number);
                card.find('.slide-order').val(number);

                card.find('[name]').each(function () {

                    let name = $(this).attr('name');

                    if (name) {
                        name = name.replace(/slides\[\d+\]/, 'slides[' + index + ']');
                        $(this).attr('name', name);
                    }

                });

                card.find('[data-field]').each(function () {
                    const field = $(this).data('field');
                    $(this).attr('name', `slides[${index}][${field}]`);
                });

                card.find('.move-up').prop('disabled', index === 0);
                card.find('.move-down').prop('disabled', index === cards.length - 1);

            });

            $('#slideCount').text(cards.length);

            const limitReached = cards.length >= maxSlides;

            $('#addSlide, #addSlideBottom').prop('disabled', limitReached);
            $('#addSlideBox').toggle(!limitReached);

            $('.remove-slide').prop('disabled', cards.length === 1);
        }

        function addSlide() {

            const count = container.find('[data-slide-card]').length;

            if (count >= maxSlides) {
                return;
            }

            const template = document.getElementById('slideTemplate');
            const clone = $(template.content.cloneNode(true));

            container.append(clone);

            updateSlides();
        }

        $('#addSlide, #addSlideBottom').on('click', function () {
            addSlide();
        });

        container.on('click', '.remove-slide', function () {

            if (container.find('[data-slide-card]').length <= 1) {
                return;
            }

            $(this).closest('[data-slide-card]').remove();

            updateSlides();
        });

        container.on('click', '.move-up', function () {

            const card = $(this).closest('[data-slide-card]');
            card.prev('[data-slide-card]').before(card);

            updateSlides();
        });

        container.on('click', '.move-down', function () {

            const card = $(this).closest('[data-slide-card]');
            card.next('[data-slide-card]').after(card);

            updateSlides();
        });

        updateSlides();

    });
</script>

@endpush