@php $job = $job ?? null; @endphp
<div class="section-grid" style="margin-bottom:20px">
    <div>
        <div class="card" style="margin-bottom:16px">
            <div class="card-header"><h3>Basic Info</h3></div>
            <div class="card-body">
                <div class="form-group"><label class="form-label">Job Title *</label><input type="text" name="title" class="form-control" value="{{ old('title', $job?->title) }}" required></div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">Sector *</label><input type="text" name="sector" class="form-control" value="{{ old('sector', $job?->sector) }}" placeholder="e.g. Construction" required></div>
                    <div class="form-group"><label class="form-label">Location *</label><input type="text" name="location" class="form-control" value="{{ old('location', $job?->location) }}" required></div>
                </div>
                <div class="form-group"><label class="form-label">Employer / Client</label><input type="text" name="employer_name" class="form-control" value="{{ old('employer_name', $job?->employer_name) }}"></div>
                <div class="form-group"><label class="form-label">Description *</label><textarea name="description" class="form-control" rows="6" required>{{ old('description', $job?->description) }}</textarea></div>
            </div>
        </div>
    </div>
    <div>
        <div class="card" style="margin-bottom:16px">
            <div class="card-header"><h3>Details</h3></div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group"><label class="form-label">Duration Start</label><input type="date" name="duration_start" class="form-control" value="{{ old('duration_start', $job?->duration_start?->format('Y-m-d')) }}"></div>
                    <div class="form-group"><label class="form-label">Duration End</label><input type="date" name="duration_end" class="form-control" value="{{ old('duration_end', $job?->duration_end?->format('Y-m-d')) }}"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">Min Staff *</label><input type="number" name="staff_min" class="form-control" value="{{ old('staff_min', $job?->staff_min ?? 1) }}" min="1" required></div>
                    <div class="form-group"><label class="form-label">Max Staff *</label><input type="number" name="staff_max" class="form-control" value="{{ old('staff_max', $job?->staff_max ?? 1) }}" min="1" required></div>
                </div>
                <div class="form-group"><label class="form-label">Experience</label><input type="text" name="experience" class="form-control" value="{{ old('experience', $job?->experience) }}" placeholder="e.g. 1-2 years"></div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">Working Hours</label><input type="text" name="working_hours" class="form-control" value="{{ old('working_hours', $job?->working_hours) }}"></div>
                    <div class="form-group"><label class="form-label">Schedule</label><input type="text" name="schedule" class="form-control" value="{{ old('schedule', $job?->schedule) }}"></div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3>Visibility</h3></div>
            <div class="card-body">
                <div class="form-check" style="margin-bottom:12px">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $job?->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active" class="form-label" style="margin:0">Active (visible on site)</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $job?->is_featured) ? 'checked' : '' }}>
                    <label for="is_featured" class="form-label" style="margin:0">Featured (highlighted)</label>
                </div>
            </div>
        </div>
    </div>
</div>