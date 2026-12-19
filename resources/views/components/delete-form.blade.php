@props(['action'])

<form action="{{ $action }}" method="POST" class="inline"
    onsubmit="return confirm('Are you sure you want to delete this record?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="cursor-pointer rounded-md border border-red-300 bg-white px-3 py-1 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
</form>
