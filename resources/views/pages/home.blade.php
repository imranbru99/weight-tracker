@extends('layouts.app')

@section('title', 'Scalelog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Scalelog</h1>
        <p>Scalelog records a morning weight, the date, and whether you had eaten.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Weight</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Weight Tracker record.</li><li><strong>Kilos</strong> — stored on each Weight Tracker record.</li><li><strong>Before eating</strong> — stored on each Weight Tracker record.</li><li><strong>Note</strong> — stored on each Weight Tracker record.</li></ul>
    </div>
</section>
@endsection
