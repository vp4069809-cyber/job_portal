@extends('front.layouts.app')

@section('main')

<section class="section-5">
    <div class="container my-5">
        <div class="py-lg-2">&nbsp;</div>
        <div class="row d-flex justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0 p-5">
                    <h1 class="h3">Register</h1>
                    <form action="" name="registrationForm" id="registrationForm">
                        <div class="mb-3">
                            <label for="" class="mb-2">Name*</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name"><div class="invalid-feedback"></div>
                        </div> 
                        <div class="mb-3">
                            <label for="" class="mb-2">Email*</label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="Enter Email"><div class="invalid-feedback"></div>
                        </div> 
                        <div class="mb-3">
                            <label for="" class="mb-2">Password*</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password"><div class="invalid-feedback"></div>
                        </div> 
                        <div class="mb-3">
                            <label for="" class="mb-2">Confirm Password*</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Enter Password"><div class="invalid-feedback"></div>
                        </div> 
                        <button type="submit" class="btn btn-primary mt-2">Register</button>
                    </form>                    
                </div>
                <div class="mt-4 text-center">
                    <p>Have an account? <a  href="{{ route('account.login') }}">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('custom')
<script>
  $('#registrationForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        url:'{{route("account.processRegistration")}}',
        type:'post',
        data: $("#registrationForm").serializeArray(),
        dataType:'json',
        success:function(response){
            console.log(response)
            if(response.status==false){
                var errors = response.error
                console.log(errors);
                // name
                if(errors.name){
                    $("#name").addClass('is-invalid').next('.invalid-feedback').html(errors.name[0]);
                }else{
                    $("#name").removeClass('is-invalid').next('.invalid-feedback').html('');
                }

                // email
                if(errors.email){
                    $("#email").addClass('is-invalid')
                    .next('.invalid-feedback').html(errors.email[0]);
                }else{
                    $("#email").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');
                }

                // password
                if(errors.password){
                    $("#password").addClass('is-invalid')
                    .next('.invalid-feedback').html(errors.password[0]);
                }else{
                    $("#password").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');
                }

                // confirm_password
                if(errors.confirm_password){
                    $("#confirm_password").addClass('is-invalid')
                    .next('.invalid-feedback').html(errors.confirm_password[0]);
                }else{
                    $("#confirm_password").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');
                }
            }else{

                 $("#name").removeClass('is-invalid')
                 .next('.invalid-feedback').html('')

                $("#email").removeClass('is-invalid')
                    .next('.invalid-feedback').html('')

                 $("#confirm_password").removeClass('is-invalid')
                    .next('.invalid-feedback').html('')

                   
                $("#password").removeClass('is-invalid')
                    .next('.invalid-feedback').html('')

                    window.location.href='{{ route("account.login") }}';
            }
        }
    });
});
</script>
@endsection