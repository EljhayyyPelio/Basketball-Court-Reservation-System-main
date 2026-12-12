@extends('layouts.app')
@section('title', 'E-Receipt ' . $r->receipt_number)
@section('content')
@php
    $gym = $r->court->gym;
    $rate = $r->hours > 0 ? $r->total_price / $r->hours : $r->total_price;
@endphp
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="{{ auth()->user()->isOwner() ? route('owner.reservations.index') : route('reservations.index') }}" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Back</a>
            <button type="button" class="btn btn-brand" onclick="window.print()"><i class="bi bi-printer"></i> Print / Save as PDF</button>
        </div>

        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                    <div>
                        <div class="fs-4 fw-bold">🏀 Court Reservation</div>
                        <div class="text-muted">E-receipt</div>
                    </div>
                    <div class="text-md-end">
                        <span class="badge text-bg-success fs-6 mb-2"><i class="bi bi-patch-check-fill"></i> APPROVED</span>
                        <div class="fw-semibold">{{ $r->receipt_number }}</div>
                        <div class="text-muted small">Approved on {{ ($r->approved_at ?? $r->updated_at)->format('M d, Y h:i A') }}</div>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="text-muted small text-uppercase fw-semibold mb-1">Covered court</div>
                        <div class="fw-semibold">{{ $gym->name }}</div>
                        @if($gym->barangay)<div>{{ $gym->barangay }}</div>@endif
                        <div>{{ $gym->address }}, Tacloban City</div>
                        @if($gym->contact_number)<div>Tel: {{ $gym->contact_number }}</div>@endif
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small text-uppercase fw-semibold mb-1">Booked by</div>
                        <div class="fw-semibold">{{ $r->user->name }}</div>
                        <div>{{ $r->user->email }}</div>
                        @if($r->user->phone)<div>{{ $r->user->phone }}</div>@endif
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr><th>Court</th><th>Date</th><th>Time</th><th class="text-end">Hours</th><th class="text-end">Rate / hr</th><th class="text-end">Amount</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $r->court->name }}</td>
                                <td>{{ $r->date->format('M d, Y') }}</td>
                                <td>{{ $r->time_range }}</td>
                                <td class="text-end">{{ rtrim(rtrim(number_format($r->hours, 2), '0'), '.') }}</td>
                                <td class="text-end">₱{{ number_format($rate, 2) }}</td>
                                <td class="text-end">₱{{ number_format($r->total_price, 2) }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end fw-bold fs-5 border-0">Total</td>
                                <td class="text-end fw-bold fs-5 border-0">₱{{ number_format($r->total_price, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="rounded-3 p-3 mt-4" style="background: #fff1e6;">
                    <div class="row g-2">
                        <div class="col-sm-4">
                            <div class="text-muted small">Payment method</div>
                            <div class="fw-semibold">{{ $r->payment_label }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted small">Payment status</div>
                            @if($r->is_paid)
                                <div class="fw-semibold text-success"><i class="bi bi-check-circle-fill"></i> Paid{{ $r->paid_at ? ' on ' . $r->paid_at->format('M d, Y') : '' }}</div>
                            @else
                                <div class="fw-semibold text-danger">{{ $r->payment_method === 'cash' ? 'Unpaid · pay at the court' : 'Unpaid · waiting for confirmation' }}</div>
                            @endif
                        </div>
                        @if($r->payment_reference)
                            <div class="col-sm-4">
                                <div class="text-muted small">GCash reference</div>
                                <div class="fw-semibold">{{ $r->payment_reference }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                @if($r->notes)
                    <div class="mt-3 small"><span class="text-muted">Notes:</span> {{ $r->notes }}</div>
                @endif

                <hr class="my-4">
                <p class="text-muted small mb-0">Please show this e-receipt at the covered court. The payment status above is as of {{ now()->format('M d, Y h:i A') }}. This receipt was generated by the Court Reservation system.</p>
            </div>
        </div>
    </div>
</div>
@endsection
