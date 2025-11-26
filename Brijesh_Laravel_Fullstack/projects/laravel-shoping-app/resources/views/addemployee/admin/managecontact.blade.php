@extends('addemployee.admin.layout')
@section('title_name')
Manage category
@endsection
@section('content')
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Manage All Contacts</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active">Manage All Contacts</li>
                        </ol>
                       
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                       Manage All Contacts

                       <!-- success flash data message -->
@if(Session('del'))
<div class="alert alert-danger w-50">
    <span class="text-dark">{{session('del')}}</span>
</div>
@endif
                         </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>FirstName</th>
                                            <th>LastName</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Message</th>
                                            <th>Added Date</th>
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
                                            <td>{{$row->message}}</td>
                                            <td>{{$row->created_at}}</td>
                                            <td><a href='{{URL("/admin-login/manage-contact/".$row->id)}}' class="btn btn-sm bg-white border border-0 m-0 p-0"><i class="bi bi-trash text-danger"></i></a> | <a href="" class="btn btn-sm bg-white border border-0 m-0 p-0"><i class="bi bi-whatsapp text-success"></i></a></td>
                                            
                                        </tr>
                                    @endforeach    
                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
                         </div>
        </div>

        <!-- delete to load modal  -->
        <div class="modal fade" id="del" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content p-2">
                <p align="right"><a class="btn text-danger btn-sm  fs-3  ms-5" data-bs-dismiss="modal">&times</a></p>
                <h4 class='text-center text-danger p-2'>Are you sure to delete Category ? </h4>
                <p class='text-center mt-3'>
                    <a href=''><button class="btn btn-success btn-sm bg-success text-white">OK</button></a>
                    <button class="btn btn-danger btn-sm bg-danger text-white" data-bs-dismiss="modal">Cancel</button>
                </p>
                </div>
            </div>
        </div>
        
        @endsection