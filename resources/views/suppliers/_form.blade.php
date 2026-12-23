<div class="form-grid">

    <!-- SUPPLIER NAME -->
    <div class="form-group">
        <label for="supplier_name">
            Supplier Name <span class="required">*</span>
        </label>

        <input
            type="text"
            id="supplier_name"
            name="supplier_name"
            class="form-control"
            value="{{ old('supplier_name', $supplier->supplier_name ?? '') }}"
            placeholder="Enter supplier name"
            required
        >

        @error('supplier_name')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <!-- CONTACT PERSON -->
    <div class="form-group">
        <label for="contact_person">Contact Person</label>

        <input
            type="text"
            id="contact_person"
            name="contact_person"
            class="form-control"
            value="{{ old('contact_person', $supplier->contact_person ?? '') }}"
            placeholder="Enter contact person"
        >

        @error('contact_person')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <!-- PHONE NUMBER -->
    <div class="form-group">
        <label for="phone">Phone Number</label>

        <input
            type="text"
            id="phone"
            name="phone"
            class="form-control"
            value="{{ old('phone', $supplier->phone ?? '') }}"
            placeholder="Enter phone number"
        >

        @error('phone')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <!-- EMAIL ADDRESS -->
    <div class="form-group">
        <label for="email">Email Address</label>

        <input
            type="email"
            id="email"
            name="email"
            class="form-control"
            value="{{ old('email', $supplier->email ?? '') }}"
            placeholder="Enter email address"
        >

        @error('email')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <!-- ADDRESS -->
    <div class="form-group full">
        <label for="address">Address</label>

        <textarea
            id="address"
            name="address"
            class="form-control"
            rows="3"
            placeholder="Enter supplier address"
        >{{ old('address', $supplier->address ?? '') }}</textarea>

        @error('address')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

</div>