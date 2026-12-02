@extends('layouts.app')

@section('title', 'Plainnote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Plainnote</h1>
        <p>Plainnote is a title and a body, saved without folders, tags, or sharing.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Notes</a>
        </div>
        <ul><li><strong>Title</strong> — stored on each Simple Notes record.</li><li><strong>Body</strong> — stored on each Simple Notes record.</li><li><strong>Pinned</strong> — stored on each Simple Notes record.</li><li><strong>Written</strong> — stored on each Simple Notes record.</li></ul>
    </div>
</section>
@endsection
