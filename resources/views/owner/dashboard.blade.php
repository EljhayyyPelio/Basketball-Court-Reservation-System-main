@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="text-muted">Welcome, {{ auth()->user()->name }}</div>
        <h3 class="mb-0">{{ $gym->name }} <span class="badge text-bg-{{ $gym->status_badge }} fs-6 align-middle">{{ ucfirst($gym->status) }}</span></h3>
    </div>
    <a href="{{ route('owner.gym.edit') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil"></i> Edit covered court info</a>
</div>

@if($gym->status === 'pending')
    <div class="alert alert-warning border-0 shadow-sm"><i class="bi bi-hourglass-split me-2"></i>Your covered court is waiting for approval. Players can't see it yet, but you can already add your courts.</div>
@elseif($gym->status === 'suspended')
    <div class="alert alert-danger border-0 shadow-sm"><i class="bi bi-slash-circle me-2"></i>Your covered court is suspended and hidden from players. Please contact the platform admin.</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-lg"><div class="card h-100"><div class="card-body">
        <div class="d-flex justify-content-between"><div class="text-muted small">Courts</div><i class="bi bi-grid-3x3-gap text-brand"></i></div>
        <div class="fs-2 fw-bold">{{ $stats['courts'] }}</div>
    </div></div></div>
    <div class="col-6 col-lg"><div class="card h-100"><div class="card-body">
        <div class="d-flex justify-content-between"><div class="text-muted small">Pending requests</div><i class="bi bi-hourglass-split text-warning"></i></div>
        <div class="fs-2 fw-bold">{{ $stats['pending'] }}</div>
    </div></div></div>
    <div class="col-6 col-lg"><div class="card h-100"><div class="card-body">
        <div class="d-flex justify-content-between"><div class="text-muted small">Approved bookings</div><i class="bi bi-calendar-check text-primary"></i></div>
        <div class="fs-2 fw-bold">{{ $stats['approved'] }}</div>
    </div></div></div>
    <div class="col-6 col-lg"><div class="card h-100"><div class="card-body">
        <div class="d-flex justify-content-between"><div class="text-muted small">Collected</div><i class="bi bi-cash-coin text-success"></i></div>
        <div class="fs-3 fw-bold text-success">₱{{ number_format($stats['collected'], 2) }}</div>
    </div></div></div>
    <div class="col-6 col-lg"><div class="card h-100"><div class="card-body">
        <div class="d-flex justify-content-between"><div class="text-muted small">To collect</div><i class="bi bi-wallet2 text-danger"></i></div>
        <div class="fs-3 fw-bold text-danger">₱{{ number_format($stats['to_collect'], 2) }}</div>
    </div></div></div>
</div>

<a href="{{ route('owner.reservations.index', ['status' => 'pending']) }}" class="btn btn-brand">Review pending reservations</a>
<a href="{{ route('owner.courts.create') }}" class="btn btn-outline-brand">+ Add court</a>
@endsection
