@extends('front.layouts.app')
@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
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
                    <div class="card-body card-form">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="fs-4 mb-1">Job Applications</h3>
                            </div>
                            <div style="margin-top: -10px;">
                                {{-- <a href="post-job.html" class="btn btn-primary">Post a Job</a> --}}
                            </div>
                            
                        </div>
                        <div class="table-responsive">
                            <table class="table dataTable">
                                <thead class="bg-light">
                                    <tr>
                                       
                                        <th scope="col">Job Title</th>
                                        <th scope="col">User</th>
                                        <th scope="col">Employer</th>
                                        <th scope="col">Applied Date</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @if ($applications->isNotEmpty())
                                        @foreach ($applications as $application)
                                    <tr>
                                        <td>
                                            {{ ($application->job->title) ?? 'N/A' }}
                                        </td>
                                        <td>{{ $application->user->name }}</td>
                                        <td>
                                           {{ $application->employer->name }} 
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($application->applied_date)->format('d M,Y') }}</td>
                                        <td>
                                            <div class="action-dots float-end">
                                                <button href="#" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="deleteJobApplication({{ $application->id }})"><i class="fa fa-trash" aria-hidden="true"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            <div class="mt-2">
                                {{ $applications->links() }}
                            </div>
                        </div>
                    </div>
                          
                  
                </div>         
            </div>
        </div>
    </div>
</section>
@endsection

@section('custom')
<script>
    function deleteJobApplication(id){
        if(confirm('Are you sure you want to delete')){
            $.ajax({
            url:'{{ route("admin.jobApplications.destroy") }}',
            type:'DELETE',
            data:{id:id},
            dataType:'json',
            success:function(response){
                console.log(response)
                window.location.href="{{ route('admin.jobApplications') }}"
            }
        })
        }
    }
</script>
@endsection