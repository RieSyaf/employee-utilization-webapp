@extends('layout')

@section('content')
    @auth
        <div style="margin-top: 0px; padding-left: 20px; background-color: #d4edda; padding: 20px; border-radius: 3px;">
            @if(auth()->user()->hasAnyRole(['admin', 'manager', 'employee']))
                <h5>You're Logged In!</h5>
            @else
                <h5>Your account has been created. Please contact an administrator to assign your role.</h5>
            @endif

        </div>
    @else
        <div style="margin-top: 0px; padding-left: 20px; text-align: center;  background-color: #f8d7da; padding: 20px; border-radius: 3px;">
            <h5>You are not logged in. Please <a href="{{ route('login') }}">login</a> or <a href="{{ route('register') }}">register</a> to continue.</h5>
        </div>
    @endauth
@stop