@extends('layouts.app')

@section('title', 'Pagepack')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Pagepack</h1>
        <p>Pagepack logs a personal PDF job: merge, split, or compress, and the file it made.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">PDFs</a>
        </div>
        <ul><li><strong>Job</strong> — stored on each PDF Tools Personal record.</li><li><strong>Source</strong> — stored on each PDF Tools Personal record.</li><li><strong>Output</strong> — stored on each PDF Tools Personal record.</li><li><strong>Pages</strong> — stored on each PDF Tools Personal record.</li></ul>
    </div>
</section>
@endsection
