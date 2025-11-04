@extends('layouts.app')

@section('title', 'Upload & Product List')

@section('content')

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Upload form --}}
<form action="{{ route('uploads.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
  @csrf
  <div class="mb-3">
    <label for="file" class="form-label">Select File to Upload</label>
    <input type="file" name="file" id="file" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Upload</button>
</form>

<hr>

{{-- Upload list --}}
<h4>Uploaded Files</h4>
<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Filename</th>
      <th>Status</th>
      <th>Uploaded At</th>
    </tr>
  </thead>
  <tbody>
    @forelse($uploads as $upload)
      <tr>
        <td>{{ $upload->id }}</td>
        <td>
          <a href="{{ asset('storage/' . $upload->filename) }}" target="_blank">
            {{ basename($upload->filename) }}
          </a>
        </td>
        <td>{{ ucfirst($upload->status) }}</td>
        <td>{{ $upload->uploaded_at }}</td>
      </tr>
    @empty
      <tr><td colspan="4" class="text-center">No uploads yet.</td></tr>
    @endforelse
  </tbody>
</table>

<hr>

{{-- Product list --}}
<h4>Product List</h4>
<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Unique Key</th>
      <th>Title</th>
      <th>Style</th>
      <th>Color</th>
      <th>Size</th>
      <th>Price (RM)</th>
    </tr>
  </thead>
  <tbody>
    @forelse($products as $product)
      <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->unique_key }}</td>
        <td>{{ $product->product_title }}</td>
        <td>{{ $product->style }}</td>
        <td>{{ $product->color_name }}</td>
        <td>{{ $product->size }}</td>
        <td>{{ $product->piece_price }}</td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center">No products found.</td></tr>
    @endforelse
  </tbody>
</table>

@endsection
