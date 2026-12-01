@extends('admin.app')


@section('section_name', 'Site Settings')
@push('css')
    @include('admin.properties.css')
@endpush
@section('content')

    <div class="container-fluid">

        <div class="form-card cardx">
            <form id="settingsForm" method="POST" action="{{ route('admin.settings.update') }}"
                enctype="multipart/form-data">

                @csrf


                <div class="cardx mb-3">
                    <div class="row g-3">
    
                        {{-- General Settings --}}
                        <div class="col-12">
                            <h5>General Settings</h5>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Website Name</label>
                                <div class="in-wrap">
                                    <i class="bi bi-globe"></i>
                                    <input type="text" name="settings[site_name]" class="in" placeholder="Website Name" value="{{ isset($settings) ? $settings->site_name : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Website Tagline</label>
                                <div class="in-wrap">
                                    <i class="bi bi-type"></i>
                                    <input type="text" name="settings[site_tagline]" class="in"
                                        placeholder="Website Tagline" value="{{ isset($settings) ? $settings->site_tagline : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Website Logo</label>
                                <div class="in-wrap">
                                    <i class="bi bi-image"></i>
                                    <input type="file" name="settings[site_logo]" class="in">
    
                                </div>
                                @if (isset($settings->site_logo))
                                    <img src="{{ asset('storage').'/'. $settings->site_logo }}" alt="{{ $settings->site_name }}" class="img-thumbnail my-2" width="80">
                                @endif
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Footer Logo</label>
                                <div class="in-wrap">
                                    <i class="bi bi-image"></i>
                                    <input type="file" name="settings[site_footer_logo]" class="in">
                                </div>
                                @if (isset($settings->site_footer_logo))
                                    <img src="{{ asset('storage').'/'.$settings->site_footer_logo }}" alt="{{ $settings->site_name }}" class="img-thumbnail my-2" width="80">
                                @endif
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Website Favicon</label>
                                <div class="in-wrap">
                                    <i class="bi bi-image"></i>
                                    <input type="file" name="settings[site_favicon]" class="in">
                                </div>
                                @if (isset($settings->site_favicon))
                                    <img src="{{ asset('storage').'/'.$settings->site_favicon }}" alt="{{ $settings->site_name }}" class="img-thumbnail my-2" width="80">
                                @endif
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Website URL</label>
                                <div class="in-wrap">
                                    <i class="bi bi-link-45deg"></i>
                                    <input type="url" name="settings[site_url]" class="in"
                                        placeholder="https://example.com" value="{{ isset($settings->site_url) ? $settings->site_url : '' }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cardx mb-3">
                    <div class="row g-3">
                        
                        {{-- Contact Settings --}}
                        <div class="col-12 mt-4">
                            <h5>Contact Settings</h5>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Contact Email</label>
                                <div class="in-wrap">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" name="settings[contact_email]" class="in"
                                        placeholder="Email address" value="{{ isset($settings->contact_email) ? $settings->contact_email : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Alternative Email</label>
                                <div class="in-wrap">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" name="settings[contact_alt_email]" class="in"
                                        placeholder="Alternative email" value="{{ isset($settings->contact_alt_email) ? $settings->contact_alt_email : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Contact Phone</label>
                                <div class="in-wrap">
                                    <i class="bi bi-telephone"></i>
                                    <input type="text" name="settings[contact_phone]" class="in"
                                        placeholder="Phone number" value="{{ isset($settings->contact_phone) ? $settings->contact_phone : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Alternative Phone</label>
                                <div class="in-wrap">
                                    <i class="bi bi-telephone"></i>
                                    <input type="text" name="settings[contact_alt_phone]" class="in"
                                        placeholder="Alternative phone" value="{{ isset($settings->contact_alt_phone) ? $settings->contact_alt_phone : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>WhatsApp Number</label>
                                <div class="in-wrap">
                                    <i class="bi bi-whatsapp"></i>
                                    <input type="text" name="settings[whatsapp_number]" class="in"
                                        placeholder="WhatsApp number" value="{{ isset($settings->whatsapp_number) ? $settings->whatsapp_number : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Working Hours</label>
                                <div class="in-wrap">
                                    <i class="bi bi-clock"></i>
                                    <input type="text" name="settings[working_hours]" class="in"
                                        placeholder="Mon - Sat, 9 AM - 6 PM" value="{{ isset($settings->working_hours) ? $settings->working_hours : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Office Address</label>
                                <div class="in-wrap">
                                    <i class="bi bi-geo-alt"></i>
                                    <textarea name="settings[office_address]" class="in" rows="3" placeholder="Office address">{{ isset($settings->office_address) ? $settings->office_address : '' }}</textarea>
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Google Map URL</label>
                                <div class="in-wrap">
                                    <i class="bi bi-map"></i>
                                    <input type="url" name="settings[google_map_url]" class="in"
                                        placeholder="Google Maps URL" value="{{ isset($settings->google_map_url) ? $settings->google_map_url : '' }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cardx mb-3">
                    <div class="row g-3">
                        
    
                        {{-- Social Media --}}
                        <div class="col-12 mt-4">
                            <h5>Social Media</h5>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Facebook URL</label>
                                <div class="in-wrap">
                                    <i class="bi bi-facebook"></i>
                                    <input type="url" name="settings[facebook_url]" class="in"
                                        placeholder="Facebook URL" value="{{ isset($settings->facebook_url) ? $settings->facebook_url : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Instagram URL</label>
                                <div class="in-wrap">
                                    <i class="bi bi-instagram"></i>
                                    <input type="url" name="settings[instagram_url]" class="in"
                                        placeholder="Instagram URL" value="{{ isset($settings->instagram_url) ? $settings->instagram_url : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>LinkedIn URL</label>
                                <div class="in-wrap">
                                    <i class="bi bi-linkedin"></i>
                                    <input type="url" name="settings[linkedin_url]" class="in"
                                        placeholder="LinkedIn URL" value="{{ isset($settings->linkedin_url) ? $settings->linkedin_url : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>YouTube URL</label>
                                <div class="in-wrap">
                                    <i class="bi bi-youtube"></i>
                                    <input type="url" name="settings[youtube_url]" class="in"
                                        placeholder="YouTube URL" value="{{ isset($settings->youtube_url) ? $settings->youtube_url : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Twitter / X URL</label>
                                <div class="in-wrap">
                                    <i class="bi bi-twitter-x"></i>
                                    <input type="url" name="settings[twitter_url]" class="in"
                                        placeholder="Twitter URL" value="{{ isset($settings->twitter_url) ? $settings->twitter_url : '' }}">
                                </div>
                            </div>
                        </div>
    
                    </div>
                </div>

                <div class="cardx mb-3">
                    <div class="row g-3">
    
                        {{-- Footer Settings --}}
                        <div class="col-12 mt-4">
                            <h5>Footer Settings</h5>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Footer Description</label>
                                <div class="in-wrap">
                                    <i class="bi bi-card-text"></i>
                                    <textarea name="settings[footer_description]" class="in" rows="3" placeholder="Footer description">{{ isset($settings->footer_description) ? $settings->footer_description : '' }}</textarea>
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Footer Copyright</label>
                                <div class="in-wrap">
                                    <i class="bi bi-c-circle"></i>
                                    <input type="text" name="settings[footer_copyright]" class="in"
                                        placeholder="Copyright text" value="{{ isset($settings->footer_copyright) ? $settings->footer_copyright : '' }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-6">
                            <div class="fld">
                                <label>Footer Bottom Text</label>
                                <div class="in-wrap">
                                    <i class="bi bi-text-paragraph"></i>
                                    <input type="text" name="settings[footer_bottom_text]" class="in"
                                        placeholder="Footer bottom text" value="{{ isset($settings->footer_bottom_text) ? $settings->footer_bottom_text : '' }}">
                                </div>
                            </div>
                        </div>
    
                    </div>
                </div>



                <div class="text-end mb-4">
                    <button type="submit" class="btn btn-dark px-4">
                        <i class="bi bi-check-lg"></i> Save Settings
                    </button>
                </div>

            </form>
        </div>
    </div>

@endsection
