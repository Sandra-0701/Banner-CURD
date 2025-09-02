@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Banner</h1>

<form action="{{ route('banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 shadow rounded">
  @csrf
  @method('PUT')

  <div>
    <label class="block font-semibold">Title</label>
    <input type="text" name="title" value="{{ $banner->title }}" class="w-full border rounded px-3 py-2" required>
  </div>

  <div>
    <label class="block font-semibold">Description</label>
    <textarea name="description" class="w-full border rounded px-3 py-2">{{ $banner->description }}</textarea>
  </div>

  <div>
    <label class="block font-semibold">Image</label>
    <input type="file" name="image" class="w-full">
    @if($banner->image)
      <img src="{{ asset('storage/'.$banner->image) }}" class="mt-2 w-32 rounded">
    @endif
  </div>

  <button class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
