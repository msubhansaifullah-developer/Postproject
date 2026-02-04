<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email,$password;
    protected $rules=[
        'email'=>'required|email',
        'password'=>'required'
    ];
    public function messages(){
        return([
             'email.required'=>'email is required',
             'password.required'=>'password is required'
        ]);
       
    }
    public function login(){
        $this->validate();
        if(Auth::attempt([
            'email'=>$this->email,
            'password'=>$this->password
        ])){
           session()->regenerate(); 
           return redirect('/allposts');
        }
        else
        session()->flash('failure','invalid Credentials');
    }
    public function render()
    {
        return view('livewire.login')->layout(' layouts.app');
    }
}
