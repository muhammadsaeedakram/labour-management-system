@extends('frontend.layouts.main')
@section('main')
<div class="container">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div class="my-3" id="">
                <div class="user-form-title text-center my-3">
                    <h2>Register</h2>
                    <p>Setup a new account in a minute.</p>
                </div>
                <form method="POST" action="{{ route('register.custom') }}">
                    @csrf
                    <input type="hidden" name="user_type" value="customer">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group"><input type="text" name="name" class="form-control" placeholder="Full Name">
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            
                        </div>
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
                            <div class="form-group">
                                <div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input"
                                        id="signup-check"><label class="custom-control-label" for="signup-check">I agree to the
                                        all <a href="#">terms &amp; conditions</a> of classic ads.</label></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group"><button type="submit" class="btn btn-inline"><i
                                        class="fas fa-user-check"></i><span>Create new account</span></button></div>
                        </div>
                    </div>
                </form>
                <div class="user-form-direction">
                    <p>Already have an account? <a href="{{url('login')}}">Sign in</a> </p>
                </div>
            </div>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>
    
@endsection
