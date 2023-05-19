@extends('frontend.layouts.main')
@section('main')
<div class="container ">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="my-5 col-md-6  ">
            <div class="my-3" id="">
                @include('frontend.alerts.alert')
                <div class="user-form-title text-center my-2">
                    <h2>Sign in</h2>
                    <p>Sign in to continue.</p>
                </div>
                <form method="POST" action="{{  route('login.custom')}}">
                    @csrf
                    <input type="hidden" name="user_type" value="customer">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group"><input type="email" name="email" class="form-control" placeholder="Email">
                                <span class="text-danger">
                                    @error('email')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group"><input type="password" name="password" class="form-control"
                                    placeholder=" Password">
                                    <span class="text-danger">
                                        @error('password')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-group"><button type="submit" class="btn btn-sm btn-inline"><span>Sign in</span></button></div>
                        </div>
                    </div>
                </form>
                <div class="user-form-direction">
                    <p>Don't have an account? <a href="{{url('register')}}">Register</a> </p>
                </div>
            </div>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>
    
@endsection