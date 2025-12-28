@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $member->name ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control"
           value="{{ old('email', $member->email ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Profession</label>
    <input type="text" name="profession" class="form-control"
           value="{{ old('profession', $member->profession ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Company</label>
    <input type="text" name="company" class="form-control"
           value="{{ old('company', $member->company ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">LinkedIn URL</label>
    <input type="url" name="linkedin_url" class="form-control"
           value="{{ old('linkedin_url', $member->linkedin_url ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        <option value="active"
            {{ old('status', $member->status ?? 'active') === 'active' ? 'selected' : '' }}>
            Active
        </option>
        <option value="inactive"
            {{ old('status', $member->status ?? '') === 'inactive' ? 'selected' : '' }}>
            Inactive
        </option>
    </select>
</div>
