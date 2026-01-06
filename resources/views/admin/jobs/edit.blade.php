@extends('front.layouts.app')
@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Jobs</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
                @include('admin.sidebar')
            </div>
            <div class="col-lg-9">
                @include('front.message')
                <div class="card border-0 shadow mb-4 p-3">
                    
                        <form action=""  id="editJobForm" name="editJobForm">
                     <div class="card-body card-form p-4">
                        <h3 class="fs-4 mb-1">Job Details</h3>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="" class="mb-2">Title<span class="req">*</span></label>
                                <input type="text" placeholder="Job Title" value="{{ $job->title }}" id="title" name="title" class="form-control"><div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-6  mb-4">
                                <label for="" class="mb-2">Category<span class="req">*</span></label>
                                <select name="category" id="category" class="form-control">
                                    <option value="">Select a Category</option>
                                    @if($categories->isNotEmpty())
                                        @foreach($categories as $category)
                                            <option {{ ($job->category_id == $category->id)? 'selected':'' }} value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    @endif
                                </select><div class="invalid-feedback"></div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="" class="mb-2">Job Nature<span class="req">*</span></label>
                                <select name="jobType" id="jobType" class="form-select">
                                    <option value="">Select a Job Nature</option>
                                      @if ($JobTypes->isNotEmpty())
                                        @foreach ($JobTypes as $jobs)
                                            <option {{ ($job->job_type_id == $jobs->id)? 'selected':'' }}  value="{{ $jobs->id }}">{{ $jobs->name }}</option>
                                        @endforeach
                                    @endif
                                </select><div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-6  mb-4">
                                <label for="" class="mb-2">Vacancy<span class="req">*</span></label>
                                <input value="{{ $job->vacancy }}" type="number" min="1" placeholder="Vacancy" id="vacancy" name="vacancy" class="form-control"><div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="mb-4 col-md-6">
                                <label for="" class="mb-2">Salary</label>
                                <input type="text" value="{{ $job->salary }}" placeholder="Salary" id="salary" name="salary" class="form-control"><div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-4 col-md-6">
                                <label for="" class="mb-2">Location<span class="req">*</span></label>
                                <input value="{{ $job->location }}" type="text" placeholder="location" id="location" name="location" class="form-control"><div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="form-check">
                                    <label class="form-check-label" for="isFeatured">
                                        <input  {{ ($job->isFeatured == 1) ? 'checked':'' }}  class="form-check-input" type="checkbox" value="1" name="isFeatured" id="isFeatured">
                                        Featured
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-check-inline">
                                    <label class="form-check-label" for="status-active">
                                        <input   {{ ($job->status ==1) ? 'checked':'' }}  class="form-check-input" type="radio" value="1" name="status" id="status-active">
                                        Active
                                    </label>
                                </div>
                                <div class="form-check-inline">
                                    <label class="form-check-label" for="status-block">
                                        <input  {{ ($job->status ==0) ? 'checked':'' }}  class="form-check-input" type="radio" value="0" name="status" id="status-block">
                                        Block
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="" class="mb-2">Description<span class="req">*</span></label>
                            <textarea  class="textarea" name="description" id="description" cols="5" rows="5" placeholder="Description">{{ $job->description }}</textarea><div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Benefits</label>
                            <textarea class="textarea" name="benefits" id="benefits" cols="5" rows="5" placeholder="Benefits">{{ $job->benefits }}</textarea><div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Responsibility</label>
                            <textarea  class="textarea" name="responsibility" id="responsibility" cols="5" rows="5" placeholder="Responsibility">{{ $job->responsibility }}</textarea><div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Qualifications</label>
                            <textarea  class="textarea" name="qualifications" id="qualifications" cols="5" rows="5" placeholder="Qualifications">{{ $job->qualifications }}</textarea><div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-4">
                            <label for="" class="mb-2">Experience</label>
                            <select class="form-select" name="experience" id="experience">
                                <option value="1" {{ ($job->experience == 1) ? 'selected':'' }}>1 year</option>
                                <option value="2"{{ ($job->experience == 2) ? 'selected':'' }}>2 year</option>
                                <option value="3"{{ ($job->experience == 3) ? 'selected':'' }}>3 year</option>
                                <option value="4"{{ ($job->experience == 4) ? 'selected':'' }}>4 year</option>
                                <option value="5"{{ ($job->experience == 5) ? 'selected':'' }}>5 year</option>
                                <option value="6"{{ ($job->experience == 6) ? 'selected':'' }}>6 year</option>
                                <option value="7"{{ ($job->experience == 7) ? 'selected':'' }}>7 year</option>
                                <option value="8"{{ ($job->experience == 8) ? 'selected':'' }}>8 year</option>
                                <option value="9"{{ ($job->experience == 9) ? 'selected':'' }}>9 year</option>
                                <option value="10"{{ ($job->experience == 10) ? 'selected':'' }}>10 year</option>
                                <option value="10+"{{ ($job->experience == '10+') ? 'selected':'' }}>10+ year</option>
                            </select><div class="invalid-feedback"></div>
                        </div>
                        
                        

                        <div class="mb-4">
                            <label for="" class="mb-2">Keywords</label>
                            <input type="text" value="{{ $job->keywords }}" placeholder="keywords" id="keywords" name="keywords" class="form-control"><div class="invalid-feedback"></div>
                        </div>

                        <h3 class="fs-4 mb-1 mt-5 border-top pt-5">Company Details</h3>

                        <div class="row">
                            <div class="mb-4 col-md-6">
                                <label for="" class="mb-2">Name<span class="req">*</span></label>
                                <input value="{{ $job->company_name }}" type="text" placeholder="Company Name" id="company_name" name="company_name" class="form-control"><div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-4 col-md-6">
                                <label for="" class="mb-2">Location</label>
                                <input value="{{ $job->company_location }}" type="text" placeholder="Location" id="company_location" name="company_location" class="form-control"><div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Website</label>
                            <input value="{{ $job->company_website }}" type="text" placeholder="Website" id="website" name="website" class="form-control"><div class="invalid-feedback"></div>
                        </div>
                     </div> 
                     <div class="card-footer  p-4">
                        <button type="submit" class="btn btn-primary">Update Job</button>
                     </div>               
                    </form> 
                </div>         
            </div>
        </div>
    </div>
</section>
@endsection

@section('custom')
<script>
$('#editJobForm').submit(function(e){
    e.preventDefault();
    // console.log($("#createJobForm").serializeArray());
   $("button[type='submit']").prop('disables',true);

    $.ajax({
        url:"{{ route('admin.jobs.update',$job->id) }}",
        type:'PUT',
        dataType:'json',
        data:$('#editJobForm').serializeArray(),
        success:function(response){

            // console.log(response)

            $("button[type='submit']").prop('disables',false
            );
            if(response.status==true){
                
                  $("#title").removeClass('is-invalid')
                  .next('.invalid-feedback').html('');

                    $("#category").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');

                    $("#jobType").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');

                    $("#location").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');

                    $("#description").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');

                    $("#company_name").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');

                    $("#company_location").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');

                    window.location.href="{{ route('admin.jobs') }}";

            }else{
                var errors = response.errors;
                    console.log(errors);
                if(errors.title){
                    $("#title").addClass('is-invalid').next('.invalid-feedback').html(errors.title[0]);
                }else{
                    $("#title").removeClass('is-invalid').next('.invalid-feedback').html('');
                }

                // email
                if(errors.category){
                    $("#category").addClass('is-invalid')
                    .next('.invalid-feedback').html(errors.category[0]);
                }else{
                    $("#category").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');
                }

                 if(errors.jobType){
                    $("#jobType").addClass('is-invalid')
                    .next('.invalid-feedback').html(errors.jobType[0]);
                }else{
                    $("#jobType").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');
                }

                 if(errors.vacancy){
                    $("#vacancy").addClass('is-invalid')
                    .next('.invalid-feedback').html(errors.vacancy[0]);
                }else{
                    $("#vacancy").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');
                }

                 if(errors.location){
                    $("#location").addClass('is-invalid')
                    .next('.invalid-feedback').html(errors.location[0]);
                }else{
                    $("#location").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');
                }
                 if(errors.description){
                    $("#description").addClass('is-invalid')
                    .next('.invalid-feedback').html(errors.description[0]);
                }else{
                    $("#description").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');
                }

                 if(errors.company_name){
                    $("#company_name").addClass('is-invalid')
                    .next('.invalid-feedback').html(errors.company_name[0]);
                }else{
                    $("#company_name").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');
                }

                 if(errors.experience){
                    $("#experience").addClass('is-invalid')
                    .next('.invalid-feedback').html(errors.experience[0]);
                }else{
                    $("#experience").removeClass('is-invalid')
                    .next('.invalid-feedback').html('');
                }
            }
        }

    })
})


    // function updateJob(id){
    //     if(confirm('Are you sure you want to delete')){
    //         $.ajax({
    //         url:'',
    //         type:'PUT',
    //         data:{id:id},
    //         dataType:'json',
    //         success:function(response){
    //             console.log(response)
    //             window.location.href="{{ route('admin.users') }}"
    //         }
    //     })
    //     }
    // }
</script>
@endsection