@extends('addemployee.admin.layout')
@section('title_name')
Dashboard Home
@endsection
@section('content')
<div id="layoutSidenav_content">
<main>
<div class="container-fluid px-4">
<h1 class="mt-4">Dashboard</h1>
<ol class="breadcrumb mb-4">
<li class="breadcrumb-item active">Add category</li>
</ol>
<form method="post">
@csrf                        
<div class="mb-3">
<!-- success flash data message -->
@if(Session('success'))
<div class="alert alert-success w-50">
    <span class="text-dark">{{session('success')}}</span>
</div>
@endif

<!-- error validation message -->
@if($errors->any())
<div class="alert alert-danger w-50">
    @foreach($errors->all() as $error)
    <ul>
        <li>{{ $error }}</li>
    </ul>  
    @endforeach
</div>
@endif
<label for="exampleFormControlInput1" class="form-label">Category Name</label>
<input type="text" name="categoryname" class="form-control" id="exampleFormControlInput1" placeholder="Category Name *">
</div>
<div class="mb-3">
<label for="exampleFormControlTextarea1" class="form-label">Category Descriptions</label>
<textarea class="form-control" name="categorydescriptions" id="exampleFormControlTextarea1" rows="3"></textarea>
</div>        

<div class="mb-3">
<input type="submit" name="addcategory" class="btn btn-sm btn-dark bg-dark text-white" value="Add Category">
<input type="reset" name="reset" class="btn btn-sm btn-dark bg-danger text-white ms-3" value="Reset">
</div>
</form>         
</div>
</main>
@endsection