<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ContactUs;
use DB;
class ContactUsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $shwcat=DB::table('addcategories')->get();
        return view('addemployee.contact',["shwcat"=>$shwcat]);
    
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //applied validations in contact us form
        
        $request->validate([
            "firstname"=>"required",
            "lastname"=>"required",
            "email"=>"required|email",
            "phone"=>"required|min:10|max:10",
            "message"=>"required",
            
        ]);

        // insert data in contacts table
        date_default_timezone_set("Asia/calcutta");
        $data=array(
    
            "firstname"=>$request->firstname,
            "lastname"=>$request->lastname,
            "email"=>$request->email,
            "phone"=>$request->phone,
            "message"=>$request->message,
        
        );
        // laravel Elequent query builder or ORM (object relational mapping) elequent query builder
        ContactUs::create($data); 
        return redirect('/contact-us')->with('success','Thanks for Contact with us we will contact with you soon'); 

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
          // ORM model query builder for select all data
         $data=ContactUs::all();
         return view('addemployee.admin.managecontact',["data"=>$data]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
