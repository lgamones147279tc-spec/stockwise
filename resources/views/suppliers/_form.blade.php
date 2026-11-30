<div class="form-group">
    <label for="supplier_name">Supplier Name</label>
    <input
        type="text"
        id="supplier_name"
        name="supplier_name"
        value="{{ old('supplier_name', $supplier->supplier_name ?? '') }}"
        placeholder="Enter supplier name"
        required
    >
    @error('supplier_name')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="contact_person">Contact Person</label>
    <input
        type="text"
        id="contact_person"
        name="contact_person"
        value="{{ old('contact_person', $supplier->contact_person ?? '') }}"
        placeholder="Enter contact person"
    >
    @error('contact_person')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="phone">Phone Number</label>
    <input
        type="text"
        id="phone"
        name="phone"
        value="{{ old('phone', $supplier->phone ?? '') }}"
        placeholder="Enter phone number"
    >
    @error('phone')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="email">Email Address</label>
    <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email', $supplier->email ?? '') }}"
        placeholder="Enter email address"
    >
    @error('email')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="address">Address</label>
    <textarea
        id="address"
        name="address"
        rows="3"
        placeholder="Enter supplier address"
    >{{ old('address', $supplier->address ?? '') }}</textarea>
    @error('address')
        <small class="error">{{ $message }}</small>
    @enderror
</div>