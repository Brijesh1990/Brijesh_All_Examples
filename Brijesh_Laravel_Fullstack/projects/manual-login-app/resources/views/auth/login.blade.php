@extends('layout')
@section('content')
<div class="container mt-5 p-5 shadow w-50 mx-auto">
<h3>Login Form</h3>
<hr />
@if(Session('success'))
<div class="alert alert-success">
    <span>{{ session('success') }}</span>
</div>
@endif     

@if(Session('error'))
<div class="alert alert-danger">
    <span>{{ session('error') }}</span>
</div>
@endif    
<form method="post">
@csrf
<div class="mb-3">
<label for="exampleInputEmail1" class="form-label">Email *</label>
<input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">

</div>

<div class="mb-3">
<label for="exampleInputPassword1" class="form-label">Password *</label>
<input type="password" name="password" class="form-control" id="exampleInputPassword1">
</div>

<button type="submit"  class="btn btn-primary">Login</button>
</form>

</div>

@endsection