@php($book = $book ?? null)

@if ($errors->any())
    <p><strong>Please fix the following errors:</strong></p>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<p>
    <label for="title">Book Title *</label><br>
    <input type="text" id="title" name="title" size="50" value="{{ old('title', $book?->title) }}">
    @error('title') <br><strong>{{ $message }}</strong> @enderror
</p>

<p>
    <label for="author">Author *</label><br>
    <input type="text" id="author" name="author" size="50" value="{{ old('author', $book?->author) }}">
    @error('author') <br><strong>{{ $message }}</strong> @enderror
</p>

<p>
    <label for="category">Category *</label><br>
    <select id="category" name="category">
        <option value="">-- Select category --</option>
        @foreach ($categories as $category)
            <option value="{{ $category }}" @selected(old('category', $book?->category) === $category)>{{ $category }}</option>
        @endforeach
    </select>
    @error('category') <br><strong>{{ $message }}</strong> @enderror
</p>

<p>
    <label for="unit_price">Unit Price (PHP) *</label><br>
    &#8369; <input type="text" id="unit_price" name="unit_price" inputmode="decimal" value="{{ old('unit_price', $book?->unit_price) }}">
    @error('unit_price') <br><strong>{{ $message }}</strong> @enderror
</p>

<p>
    <label for="description">Description *</label><br>
    <textarea id="description" name="description" rows="5" cols="60">{{ old('description', $book?->description) }}</textarea>
    @error('description') <br><strong>{{ $message }}</strong> @enderror
</p>

<p>
    Availability Status *<br>
    @foreach ($statuses as $status)
        <label>
            <input type="radio" name="availability_status" value="{{ $status }}"
                @checked(old('availability_status', $book?->availability_status) === $status)>
            {{ $status }}
        </label>
    @endforeach
    @error('availability_status') <br><strong>{{ $message }}</strong> @enderror
</p>

<p><small>* Required field</small></p>