@extends('layout')
@section('content')
<div class="container mt-5 p-5 shadow w-50 mx-auto">
@if(Session('success'))
<div class="alert alert-success">
    <span>{{ session('success') }}</span>
</div>
@endif        
<h3>Welcome to Dashboard</h3>
<hr />

</div>

@endsection