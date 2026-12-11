@extends('layouts.app')
@section('title', 'Add Court')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
    <div class="card shadow-sm"><div class="card-body">
        <h4 class="mb-3">Add court</h4>
        <form method="POST" enctype="multipart/form-data" action="{{ route('owner.courts.store') }}">
            @include('owner.courts._form')
        </form>
    </div></div>
</div></div>
@endsection
