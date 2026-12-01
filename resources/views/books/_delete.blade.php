{{-- Delete button: uses DELETE method + CSRF and asks for confirmation first. --}}
<form action="{{ route('books.destroy', $book) }}" method="POST"
      onsubmit="return confirm('Are you sure you want to delete &quot;{{ addslashes($book->title) }}&quot;? This cannot be undone.');">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>