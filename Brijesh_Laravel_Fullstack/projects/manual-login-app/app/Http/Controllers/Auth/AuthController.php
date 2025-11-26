<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\User;
use Hash;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('auth.login');
    }
    // create a member function for manual registrations
    public function registration()
    {
        return view('auth.registration');
    }

    // create a member function for login
    public function authLogin(Request $request)
    {
        
        $credential=$request->only('email','password');
        if(Auth::attempt($credential))
        {
            return redirect('/dashboard')->with('success','Thanks You are Logged In successfully');
        }
        return redirect('/')->with('error','Your email and password are incorrect try again');
    }

  
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $data=array(
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        );
        User::create($data);
        return redirect('/')->with('success','Thanks for creating account');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    // create a logout 
    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect('/');
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
