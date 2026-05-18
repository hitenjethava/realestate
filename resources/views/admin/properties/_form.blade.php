@csrf

<div class="admin-card">
    <div class="admin-form-grid">
        <div class="admin-field">
            <label for="title">Title</label>
            <input id="title" type="text" name="title" class="admin-input" value="{{ old('title', $property->title) }}" required>
            @error('title')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="slug">Slug</label>
            <input id="slug" type="text" name="slug" class="admin-input" value="{{ old('slug', $property->slug) }}" placeholder="optional-custom-slug">
            @error('slug')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="property_type_id">Type</label>
            <select id="property_type_id" name="property_type_id" class="admin-select" required>
                <option value="">Select type</option>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}" @selected(old('property_type_id', $property->property_type_id) == $type->id)>{{ $type->name }}</option>
                @endforeach
            </select>
            @error('property_type_id')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="team_member_id">Agent</label>
            <select id="team_member_id" name="team_member_id" class="admin-select" required>
                <option value="">Select agent</option>
                @foreach ($teamMembers as $teamMember)
                    <option value="{{ $teamMember->id }}" @selected(old('team_member_id', $property->team_member_id) == $teamMember->id)>{{ $teamMember->display_name }} - {{ $teamMember->title }}</option>
                @endforeach
            </select>
            @error('team_member_id')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="status">Status</label>
            <select id="status" name="status" class="admin-select" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $property->status ?: 'For Sale') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('status')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="location">Location</label>
            <input id="location" type="text" name="location" class="admin-input" value="{{ old('location', $property->location) }}" required>
            @error('location')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="price">Price</label>
            <input id="price" type="number" name="price" class="admin-input" value="{{ old('price', $property->price) }}" min="0" required>
            @error('price')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="price_suffix">Price Suffix</label>
            <input id="price_suffix" type="text" name="price_suffix" class="admin-input" value="{{ old('price_suffix', $property->price_suffix) }}" placeholder="/mo">
            @error('price_suffix')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="area">Area (sq ft)</label>
            <input id="area" type="number" name="area" class="admin-input" value="{{ old('area', $property->area) }}" min="1" required>
            @error('area')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="year_built">Year Built</label>
            <input id="year_built" type="number" name="year_built" class="admin-input" value="{{ old('year_built', $property->year_built) }}" min="1800">
            @error('year_built')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="bedrooms">Bedrooms</label>
            <input id="bedrooms" type="number" name="bedrooms" class="admin-input" value="{{ old('bedrooms', $property->bedrooms ?? 0) }}" min="0" required>
            @error('bedrooms')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="bathrooms">Bathrooms</label>
            <input id="bathrooms" type="number" name="bathrooms" class="admin-input" value="{{ old('bathrooms', $property->bathrooms ?? 0) }}" min="0" required>
            @error('bathrooms')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="garage_spaces">Garage Spaces</label>
            <input id="garage_spaces" type="number" name="garage_spaces" class="admin-input" value="{{ old('garage_spaces', $property->garage_spaces ?? 0) }}" min="0">
            @error('garage_spaces')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field">
            <label for="published_at">Publish Date</label>
            <input id="published_at" type="datetime-local" name="published_at" class="admin-input" value="{{ old('published_at', optional($property->published_at)->format('Y-m-d\TH:i')) }}">
            @error('published_at')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field full">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="admin-textarea" required>{{ old('description', $property->description) }}</textarea>
            @error('description')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field full">
            <label>Amenities</label>
            @php($checkedAmenities = old('amenities', $selectedAmenities))
            <div class="admin-amenities-grid">
                @foreach ($amenityOptions as $key => $amenity)
                    <label class="admin-amenity-option">
                        <input type="checkbox" name="amenities[]" value="{{ $key }}" @checked(in_array($key, $checkedAmenities, true))>
                        <span class="admin-amenity-icon">{{ $amenity['icon'] }}</span>
                        <span>{{ $amenity['label'] }}</span>
                    </label>
                @endforeach
            </div>
            @error('amenities')<div class="error-text">{{ $message }}</div>@enderror
            @error('amenities.*')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="admin-field full">
            <label for="images">Upload Images</label>
            <input id="images" type="file" name="images[]" class="admin-input" multiple accept="image/*">
            @error('images')<div class="error-text">{{ $message }}</div>@enderror
            @error('images.*')<div class="error-text">{{ $message }}</div>@enderror
        </div>
    </div>

    <div style="display: flex; gap: 18px; margin-top: 20px; flex-wrap: wrap;">
        <label style="display: flex; align-items: center; gap: 10px;">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $property->is_featured))>
            Featured on homepage
        </label>
        <label style="display: flex; align-items: center; gap: 10px;">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $property->exists ? $property->is_published : true))>
            Visible on public site
        </label>
    </div>

    <div style="margin-top: 22px; display: flex; gap: 12px;">
        <button type="submit" class="admin-btn">{{ $submitLabel }}</button>
        <a href="{{ route('admin.properties.index') }}" class="admin-btn-secondary">Cancel</a>
    </div>
</div>
