<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Type</label>
        <select name="type" class="form-select" required>
            @foreach(['customer' => 'Customer', 'supplier' => 'Supplier'] as $value => $label)
                <option value="{{ $value }}" {{ old('type', $contact->type ?? 'customer') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $contact->name ?? '') }}" required>
        @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $contact->email ?? '') }}">
        @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $contact->phone ?? '') }}">
        @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Address</label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $contact->address ?? '') }}">
        @error('address')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach(['active','inactive'] as $status)
                <option value="{{ $status }}" {{ old('status', $contact->status ?? 'active') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        @error('status')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mt-3">
    <button class="btn btn-black" type="submit">Save</button>
    <a href="{{ route('contacts.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>


