<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdminAddCategory;

class AdminAddCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('addemployee.admin.addcategory');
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
        $request->validate([

            "categoryname"=>'required',
            "categorydescriptions"=>'required'
        ]);

        $data=array(

            "categoryname"=>$request->categoryname,
            "categorydescriptions"=>$request->categorydescriptions
        );
        // ORM query builder 
        AdminAddCategory::create($data);
        return redirect('/admin-login/add-category')->with('success','Your Category added successfully');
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
        $data=AdminAddCategory::all();
        return view('addemployee.admin.managecategory',["data"=>$data]);
    }

    // create a member function for fetch category on customer navbar
    // public function shwcategory()
    // {
    //      // ORM model query builder for select all data
    //      $data=AdminAddCategory::all();
    //      return view('addemployee.content',["data"=>$data]);

    // }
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
        // ORM query builder
        AdminAddCategory::where('id',$id)->delete();
        return redirect('/admin-login/manage-category')->with('del','Your category are deleted successfully');
    }
}
