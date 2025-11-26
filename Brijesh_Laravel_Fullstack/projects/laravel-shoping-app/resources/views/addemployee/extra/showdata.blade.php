@extends('addemployee.layout')
@section('title_name')
::Home page
@endsection
@section('content')

<div class="container-fluid p-5 header">
  

<!-- successfully employee addedd flash data message -->
@if(Session('success'))
<div class='alert alert-success'>
{{session('success')}}
</div>
@endif


@if(Session('del'))
<div class='alert alert-danger'>
{{session('del')}}
</div>
@endif


<div class="mt-4">
<table id="example" class="table  table-bordered mt-5 p-2">
<thead>  
<tr class="bg-secondary text-white mt-3">
    <th>#id</th>
    <th>FirstName</th>
    <th>Lastname</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Gender</th>
    <th>Country</th>
    <th>State</th>
    <th>City</th>
    <th>Address</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
@foreach($data as $row)
<tr>
    <td>{{$row->id}}</td>
    <td>{{$row->firstname}}</td>
    <td>{{$row->lastname}}</td>
    <td>{{$row->email}}</td>
    <td>{{$row->phone}}</td>
    <td>{{$row->gender}}</td>
    <td>{{$row->countryname}}</td>
    <td>{{$row->statename}}</td>
    <td>{{$row->cityname}}</td>
    <td>{{$row->address}}</td>
    <td colspan="2">
    <div style="min-width:100px">  
    <a href='{{URL("/showdata/".$row->id)}}' class='btn btn-danger btn-sm' title="click to delete employee data" onclick="return confirm('Are you sure to delete employee data')"><i class="bi bi-trash"></i></a> | 
    <a href='{{URL("/editemployee/".$row->id)}}' class="btn btn-sm btn-info" title="click for edit data"><i class="bi bi-pencil"></i></a>
</div>
  </td>
</tr>
@endforeach

</body>
</table>
</div>
</div>
</div>

@endsection