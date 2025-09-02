@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Add Banner</h1>

<form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 shadow rounded">
  @csrf
  <div>
    <label class="block font-semibold">Title</label>
    <input type="text" name="title" class="w-full border rounded px-3 py-2" required>
  </div>

  <div>
    <label class="block font-semibold">Description</label>
    <textarea name="description" class="w-full border rounded px-3 py-2"></textarea>
  </div>

  <div>
    <label class="block font-semibold">Image</label>
    <input type="file" name="image" class="w-full">
  </div>

  <button class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
