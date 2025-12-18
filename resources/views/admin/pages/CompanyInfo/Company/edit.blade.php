@extends('admin.master')

@section('content')
<h2>Edit Company</h2>

<form action="{{ route('companies.update', $company->id) }}" method="POST">
    @csrf @method('PUT')
    <input name="name" value="{{ $company->name }}" class="form-control mb-2">
    <input name="email" value="{{ $company->email }}" class="form-control mb-2">
    <input name="contact" value="{{ $company->contact }}" class="form-control mb-2">
    {{-- <input name="phone_no" value="{{ $company->phone_no }}" class="form-control mb-2"> --}}
    <input name="pancard" value="{{ $company->pancard }}" class="form-control mb-2">
    <input name="registration_number" value="{{ $company->registration_number }}" class="form-control mb-2">
    <textarea name="address" class="form-control mb-2">{{ $company->address }}</textarea>
    <button class="btn btn-primary">Update</button>
</form>
@endsection
