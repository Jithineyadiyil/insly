
@extends('layouts.elite_client' )



@section('content')

<div class="row col-12 dpib-custom-form">



    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="card-body">
                    <form method="POST" action="{{ route('saveemployeedata') }}">
                        @csrf
                        
                        

                        <div class="form-group row">
                            <label for="name" class="col-md-4 col-form-label text-md-right">@lang('auth.employee_name')</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                       
                        
                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                           <div class="form-group row">
                            <label for="mobile" class="col-md-4 col-form-label text-md-right">{{ __('Mobile') }}</label>

                            <div class="col-md-6">
                                <input id="mobile" type="text" class="form-control @error('mobile') is-invalid @enderror" name="mobile" value="{{ old('mobile') }}"  autocomplete="Mobile number">

                                @error('mobile')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                         <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">@lang('auth.employee_department')</label>

                            <div class="col-md-6">
                                 {{ Form::select('employee_department',$departmentDetails, '',array('id' =>'employee_department','class'=>'form-control custom-select required',"required" =>"required" ))}}

                                @error('employee_department')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        
                        <div class="form-group row">
                                       <label for="password-confirm" class="col-md-4 col-form-label text-md-right">@lang('auth.employee_office')</label>

                            <div class="col-md-8">            
                                                    <div class="custom-control custom-checkbox">
                                                        
                                                  
                                                        <input type="checkbox" id="customer_checkbox_11" name="branch[]" value="1"  class="get-outta-here dib_customer_type custom-control-input form-control" checked='checked'  data-default-value="1" >
                                                        <label class="custom-control-label" for="customer_checkbox_11">Riyadh</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                         
                                                        <input type="checkbox" id="customer_checkbox_21" name="branch[]" value="2"  class="get-outta-here dib_customer_type custom-control-input form-control" data-default-value="2" >
                                                        <label class="custom-control-label" for="customer_checkbox_21">Jeddah</label>
                                                    </div>
                                       
                                
                             
                                @if($errors->has('branch'))
                                    <span class="invalid-feedback" role="alert" style="display:block">
                                        <strong>{{ $errors->first('branch') }}</strong>
                                    </span>
                                @endif
                                                </div>
                        </div>
                       

                   
                        
                        <div class="form-group row">
                                       <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Role') }}</label>

                            <div class="col-md-8">            
                                                    <div class="custom-control custom-radio">
                                                        
                                                  
                                                        <input type="radio" id="customer_type_11" name="role" value="EMPLOYEE_MANAGER"  class="get-outta-here dib_customer_type custom-control-input form-control" data-default-value="0" >
                                                        <label class="custom-control-label" for="customer_type_11">Manager</label>
                                                    </div>
                                                    <div class="custom-control custom-radio">
                                                         
                                                        <input type="radio" id="customer_type_21" name="role" value="EMPLOYEE_OFFICER"  class="get-outta-here dib_customer_type custom-control-input form-control" data-default-value="1" >
                                                        <label class="custom-control-label" for="customer_type_21">Officer</label>
                                                    </div>
                                             <div class="custom-control custom-radio">
                                                         
                                                        <input type="radio" id="customer_type_22" name="role" value="EMPLOYEE_HEAD"  class="get-outta-here dib_customer_type custom-control-input form-control" data-default-value="2" >
                                                        <label class="custom-control-label" for="customer_type_22">Head</label>
                                                    </div>
                                
                                <div class="custom-control custom-radio">
                                                         
                                                        <input type="radio" id="customer_type_23" name="role" value="EMPLOYEE_LEAD"  class="get-outta-here dib_customer_type custom-control-input form-control" data-default-value="3" >
                                                        <label class="custom-control-label" for="customer_type_23">Lead</label>
                                                    </div>
                                
                                 <div class="custom-control custom-radio">
                                                         
                                                        <input type="radio" id="customer_type_24" name="role" value="EMPLOYEE_SUPERVISOR"  class="get-outta-here dib_customer_type custom-control-input form-control" data-default-value="4" >
                                                        <label class="custom-control-label" for="customer_type_24">Supervisor</label>
                                                    </div>
                                
                                <div class="custom-control custom-radio">
                                                         
                                                        <input type="radio" id="customer_type_25" name="role" value="EMPLOYEE_ACCOUNT_HANDLER"  class="get-outta-here dib_customer_type custom-control-input form-control" data-default-value="4" >
                                                        <label class="custom-control-label" for="customer_type_25">Account Handler</label>
                                                    </div>
                                
                                <div class="custom-control custom-radio">
                                                         
                                                        <input type="radio" id="customer_type_26" name="role" value="EMPLOYEE_ENDORSEMENT_SUPERVISOR"  class="get-outta-here dib_customer_type custom-control-input form-control" data-default-value="4" >
                                                        <label class="custom-control-label" for="customer_type_26">Endorsement supervisor</label>
                                                    </div>
                                
                                 <div class="custom-control custom-radio">
                                                         
                                                        <input type="radio" id="customer_type_27" name="role" value="EMPLOYEE_ENDORSEMENT_OFFICER"  class="get-outta-here dib_customer_type custom-control-input form-control" data-default-value="4" >
                                                        <label class="custom-control-label" for="customer_type_27">Endorsement officer</label>
                                                    </div>
                                
                                   <div class="custom-control custom-radio">
                                                         
                                                        <input type="radio" id="customer_type_28" name="role" value="EMPLOYEE_APPROVAL_OFFICER"  class="get-outta-here dib_customer_type custom-control-input form-control" data-default-value="4" >
                                                        <label class="custom-control-label" for="customer_type_28">Endorsement approval officer</label>
                                                    </div>
                                @if($errors->has('role'))
                                    <span class="invalid-feedback" role="alert" style="display:block">
                                        <strong>{{ $errors->first('role') }}</strong>
                                    </span>
                                @endif
                                                </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Create') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    
    

   

    
    @endsection
    
    @section('pagescript')
    
    <script>
 $("#customer_name").autocomplete({
        autoFocus: true,
        minLength: 3,
        source: function (request, response) {
            // Fetch data
            $.ajax({
                url: '{!! route("seachcustomer",["all"]) !!}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'post',
                dataType: "json",
                data: {
                    search: request.term
                },
                success: function (data) {

                    response($.map(data, function (item)
                    {

                        return{
                            label: item.name,
                            value: item.id
                        }
                    }))

                }

            });
        },
        select: function (event, ui) {
            // Set selection
            $('#customer_name').val(ui.item.label); // display the selected text
            $('#customer_id').val(ui.item.value); // save selected id to input
            $("#request_lineof_business").trigger('change');
            return false;
        },
       response: function( event, ui ) {
     
                $("#customer_id").val('');
                },
    });
    
   
$(document).ready(function () {

    var roleMap = {
       1: [
            "EMPLOYEE_MANAGER",
            "EMPLOYEE_OFFICER",
            "EMPLOYEE_HEAD",
            "EMPLOYEE_LEAD"
        ],
            2: [
            "EMPLOYEE_MANAGER",
            "EMPLOYEE_OFFICER",
            "EMPLOYEE_HEAD",
            "EMPLOYEE_LEAD"
        ],
        3: [
            "EMPLOYEE_SUPERVISOR",
            "EMPLOYEE_MANAGER",
            "EMPLOYEE_ENDORSEMENT_OFFICER",
            "EMPLOYEE_APPROVAL_OFFICER",
            "EMPLOYEE_ENDORSEMENT_SUPERVISOR",
            "EMPLOYEE_ACCOUNT_HANDLER"
            
        ],
        4: [
            "EMPLOYEE_MANAGER",
            "EMPLOYEE_OFFICER",
            "EMPLOYEE_HEAD",
            "EMPLOYEE_LEAD",
            "EMPLOYEE_SUPERVISOR"
        ],
        
        5: [
            "EMPLOYEE_MANAGER",
            "EMPLOYEE_OFFICER",
            "EMPLOYEE_HEAD",
            "EMPLOYEE_LEAD"
        ]
    };

    function updateRoles(department) {
        // hide all roles first
        $('input[name="role"]').closest('.custom-control').hide();

        // uncheck selected role
        $('input[name="role"]').prop('checked', false);

        // show allowed roles
        if (roleMap[department]) {
            roleMap[department].forEach(function(role) {
                $('input[value="' + role + '"]').closest('.custom-control').show();
            });
        }
    }

    // on change of department
    $('#employee_department').on('change', function () {
        var dept = $(this).val().toLowerCase();
        console.log(dept);
        updateRoles(dept);
    });

    // optional: trigger on page load
    $('#employee_department').trigger('change');

});

    
    
    </script>
     @endsection