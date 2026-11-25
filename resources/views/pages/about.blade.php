@extends('layouts.app')

@section('title', 'About Spanlock Modular')

@section('content')
<section class="mx-auto max-w-6xl px-4 py-16">
    <p class="font-display text-5xl font-extrabold text-alpine">Spanlock</p>
    <h1 class="mt-3 text-2xl font-semibold text-ink/80">Modules that lock into lasting buildings.</h1>
    <div class="mt-10 grid gap-10 md:grid-cols-2">
        <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1400&q=80"
             alt="Modern commercial interior suited for modular fit-out"
             class="h-80 w-full rounded-2xl object-cover">
        <div class="space-y-4 text-ink/80">
            <p>We are a Charlotte modular construction company focused on multi-unit and light-commercial volumes — factory-built modules, precise set sequences, and schedules that survive Carolina weather.</p>
            <p>We coordinate design, permitting, and production-aware builds. The ERP at /admin is the same system that schedules crews, tracks inventory, and invoices by milestone.</p>
            <p>Service area: Charlotte, Concord, Gastonia, Rock Hill SC, Huntersville, Matthews.</p>
        </div>
    </div>
</section>
@endsection
