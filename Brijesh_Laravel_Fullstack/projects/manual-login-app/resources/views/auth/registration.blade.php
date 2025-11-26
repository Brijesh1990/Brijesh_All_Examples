@extends('layout')
@section('content')
<div class="container mt-5 p-5 shadow w-50 mx-auto">
<h3>Register  Form</h3>
<hr />
<form method="post">
@csrf
<div class="mb-3">
<label for="exampleInputEmail1" class="form-label">Name *</label>
<input type="text" name="name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">

</div>

<div class="mb-3">
<label for="exampleInputEmail1" class="form-label">Email *</label>
<input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">

</div>

<div class="mb-3">
<label for="exampleInputPassword1" class="form-label">Password *</label>
<input type="password" name="password" class="form-control" id="exampleInputPassword1">
</div>

<button type="submit"  class="btn btn-primary">Register</button>
</form>

</div>

@endsection