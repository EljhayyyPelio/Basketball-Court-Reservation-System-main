@extends('layouts.app')
@section('title', 'Edit Court')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
    <div class="card shadow-sm"><div class="card-body">
        <h4 class="mb-3">Edit court</h4>
        <form method="POST" enctype="multipart/form-data" action="{{ route('owner.courts.update', $court) }}">
            @method('PUT')
            @include('owner.courts._form')
        </form>
    </div></div>
</div></div>
@endsection
