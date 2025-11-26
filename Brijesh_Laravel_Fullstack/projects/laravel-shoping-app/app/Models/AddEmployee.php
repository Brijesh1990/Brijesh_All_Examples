<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class AddEmployee extends Model
{
    use HasFactory,Notifiable;
    protected $fillable=[
     'firstname','lastname','email','password','gender','phone','countryid','stateid','cityid','address'
    ];
    protected $table='addemployees';
}
