<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\AddEmployee;
use DB;
class AddEmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // fetch country state and city in addemployees views       
        $country=DB::table('countries')->get();
        $state=DB::table('states')->get();
        $city=DB::table('cities')->get();
        //dd($country);
        return view('addemployee.content',['country'=>$country,'state'=>$state,'city'=>$city]);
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
$data=array(
"firstname"=>$request->firstname,
"lastname"=>$request->lastname,
"email"=>$request->email,
"password"=>$request->password,
"phone"=>$request->phone,
"gender"=>$request->gender,
"countryid"=>$request->country,
"stateid"=>$request->state,
"cityid"=>$request->city,
"address"=>$request->address,
);

     //query builder orm model   // 
     AddEmployee::create($data);
     return redirect('/showdata')->with('success','Thanks for create your account with us'); 
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        $country=DB::table('countries')->get();
        $state=DB::table('states')->get();
        $city=DB::table('cities')->get();
        // joun in addemployee of countries,states,cities for fetch name
        //$data=AddEmployee::all();
        $data=DB::table('addemployees')
        ->join('countries','addemployees.countryid','=','countries.id')
        ->join('states','addemployees.stateid','=','states.id')->join('cities','addemployees.cityid','=','cities.id')->select('addemployees.*','countries.countryname','states.statename','cities.cityname')
        ->get();
        return view('addemployee.showdata',['data'=>$data,'country'=>$country,'state'=>$state,'city'=>$city]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // ORM edit query builder
        $country=DB::table('countries')->get();
        $state=DB::table('states')->get();
        $city=DB::table('cities')->get();
        $data=DB::table('addemployees')
        ->join('countries','addemployees.countryid','=','countries.id')
        ->join('states','addemployees.stateid','=','states.id')->join('cities','addemployees.cityid','=','cities.id')->select('addemployees.*','countries.countryname','states.statename','cities.cityname')
        ->get()->where('id',$id)->first();
       // dd($data);
        return view('addemployee.editemployee',['data'=>$data,'country'=>$country,'state'=>$state,'city'=>$city]);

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
        $data=array(
            "firstname"=>$request->firstname,
            "lastname"=>$request->lastname,
            "email"=>$request->email,
            "phone"=>$request->phone,
            "gender"=>$request->gender,
            "countryid"=>$request->country,
            "stateid"=>$request->state,
            "cityid"=>$request->city,
            "address"=>$request->address,
            );
        //query builder orm model   // 
        AddEmployee::where('id',$id)->update($data);
        return redirect('/')->with('success','Thanks for Update your data'); 
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //pass a ORM query builder of delete data
        AddEmployee::where('id',$id)->delete();
        // delete from tablename where id='id';
        return redirect('/showdata')->with('del','Your employee data successfully Deleted');
            
    }
}
