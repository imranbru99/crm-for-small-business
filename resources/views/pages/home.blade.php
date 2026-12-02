@extends('layouts.app')

@section('title', 'Shopcrm')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Shopcrm</h1>
        <p>Shopcrm is a neighborhood account book: the shop, the owner, and the usual order.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Shop CRM</a>
        </div>
        <ul><li><strong>Shop</strong> — stored on each CRM for Small Business record.</li><li><strong>Owner</strong> — stored on each CRM for Small Business record.</li><li><strong>Usual order</strong> — stored on each CRM for Small Business record.</li><li><strong>Last order</strong> — stored on each CRM for Small Business record.</li></ul>
    </div>
</section>
@endsection
