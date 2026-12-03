@extends('layouts.app')
@section('title', 'Stoneandco')
@section('meta_description', 'For healthcare in Busan, Stoneandco uses Staff Performance Clinic instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Healthcare</p>
<h1>Staff Performance Clinic</h1>
<p>For healthcare in Busan, Stoneandco uses Staff Performance Clinic instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Stoneandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Stoneandco keeps</h2>
<p class="lede">These six books are the operating record for Staff Performance Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Staff Performance Clinic</h3><p>Chart, Clinician, Fee, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Staff Performance Clinic</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Stoneandco</h3><p>Reference, Receipt sent, Late fee, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Phone, Hours this week, Skill, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Staff Performance Clinic</h3><p>Supplier SKU, Last cost, Minimum order, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Stoneandco</h3><p>Witness, Minutes, Next step, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Stoneandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@staff-performance-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@staff-performance-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
