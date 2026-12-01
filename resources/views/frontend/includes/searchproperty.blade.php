<div class="search-wrap">
    <div class="container">
        <form class="search-panel reveal zoom" action="{{ route('properties.search') }}">
            <div class="row g-0 align-items-center">
                <div class="col-lg search-field"><label for="sLoc"><i class="bi bi-geo-alt"></i> Your corner of the
                        coast</label>
                    <select class="form-select custom-select" id="sLoc" name="location"
                        data-placeholder="Select a location" data-search="true">

                        <option value="">All Locations</option>

                        @foreach ($groupedLocations as $category => $locations)
                            <optgroup label="{{ ucfirst($category) }} Areas">

                                @foreach ($locations as $location)
                                    <option value="{{ $location->name }}" {{ request('location') == $location->name ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach

                            </optgroup>
                        @endforeach

                    </select>
                </div>
                <div class="col-lg search-field"><label for="sType"><i class="bi bi-key"></i> Looking to</label>
                    <select class="form-select custom-select" id="sType" name="type">
                        <option  {{ request('type') == "" ? 'selected' : '' }} value="">Buy or rent</option>
                        <option  {{ request('type') == "sale" ? 'selected' : '' }} value="sale">Sale</option>
                        <option  {{ request('type') == "rent" ? 'selected' : '' }} value="rent">Rent</option>
                    </select>
                </div>
                {{-- <div class="col-lg search-field"><label for="sBeds"><i class="bi bi-door-open"></i> Bedrooms</label>
                    <select class="form-select" id="sBeds">
                        <option>Any</option>
                        <option>2+</option>
                        <option>3+</option>
                        <option>4+</option>
                        <option>5+</option>
                    </select>
                </div> --}}
                <div class="col-lg search-field"><label for="sPrice"><i class="bi bi-cash-stack"></i> Budget</label>
                    <select class="form-select custom-select" id="sPrice" name="budget">
                        <option {{ request('budget') == "any" ? 'selected' : '' }} value="any">Any budget</option>
                        <option {{ request('budget') == "under_50" ? 'selected' : '' }} value="under_50">Under 50 Lakh</option>
                        <option {{ request('budget') == "under_90" ? 'selected' : '' }} value="under_90">50 Lakh to 90 Lakh</option>
                        <option {{ request('budget') == "above_90" ? 'selected' : '' }} value="above_90">Above 90 Lakh</option>
                    </select>
                </div>
                <div class="col-lg-auto ps-lg-3 pt-3 pt-lg-0"><button class="btn btn-navy w-100 justify-content-center"
                        type="submit"><i class="bi bi-search"></i> Find a property</button></div>
            </div>
        </form>
    </div>
</div>
