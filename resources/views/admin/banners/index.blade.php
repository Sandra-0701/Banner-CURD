@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
  <h1 class="text-2xl font-bold">Manage Banners</h1>
  <a href="{{ route('banners.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Add Banner</a>
</div>

@if(session('success'))
  <div class="bg-green-100 text-green-700 p-2 mb-4 rounded">
    {{ session('success') }}
  </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  @foreach($banners as $banner)
    <div class="bg-white p-4 shadow rounded">
      @if($banner->image)
        <img src="{{ asset('storage/'.$banner->image) }}" class="w-full h-40 object-cover rounded mb-3">
      @endif
      <h2 class="text-lg font-bold">{{ $banner->title }}</h2>
      <p class="text-gray-600">{{ $banner->description }}</p>

      <div class="mt-4 flex space-x-2">
        <a href="{{ route('banners.edit', $banner) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
        <form action="{{ route('banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
          @csrf
          @method('DELETE')
          <button class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
        </form>
      </div>
    </div>
  @endforeach
</div>
@endsection
