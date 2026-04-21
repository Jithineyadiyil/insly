
@extends( Auth::user()->customer_id!='' ? 'layouts.elite_clientfullwidth':  'layouts.elite_fullwidth');



@section('content')

<div class="row col-12 dpib-custom-form">

    @section('headtitle')
    @if($selectedcustomer)
    <a href='{{ route('customeroverview',$selectedcustomer)}}'>{{$requestDetails->customerName}}</a>

    <i class="fas fa-angle-double-right"></i>@endif<span class='text-blue' style='font-size:25px'>
         Edit request: {{$requestDetails->request_number	}}</span>
    @endsection


    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="insly-form">

{{ Form::open(array('route' => array('editmalpractitionerrequest', $requestDetails->id), 'name' => 'form_quote_request_edit','id'=>'form_quote_request_edit','files'=>'true' )) }}

                    @csrf  
                    <div class="panel panel-default panel-dark">
                        <div class="panel-heading" id="fieldgroup_title_customer">
                            <!-- <div class="blocktitle"> -->
                            <h3 class="panel-title">Edit policy request</h3>							
                            <!-- </div> -->
                        </div>
                        <div class="panel-body" id="fieldgroup_customer">
                            <table class="insly-form">
                                <tbody>

                                @if(Auth::user()->customer_id =='')
                                <tr id="field_addperson_name" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Customer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('customer_select',[''=>'---- select customer ----'] + $customerDetails, $requestDetails->customer_id,array('id' =>'customer_select','style'=>'width: 100%;','class'=>"autocomplete required form-control custom-select","required" =>"required" ,"error-message"=>'Customer selection is mandatory'))}}                                                    
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                          

                                    <tr id="field_subject" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Name</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input type="text" id="practitioner_name" name="practitioner_name" value="{{ isset($requestDetails->name) ? $requestDetails->name : '' }}"   autocomplete="off" maxlength="255" class="required form-control" required="required" error-message="Name field is mandatory" >
                                            </div>
                                        </td>
                                    </tr>

                                    <tr id="field_subject" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Email</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input type="email" id="practitioner_email" name="practitioner_email" value="{{ isset($requestDetails->email) ? $requestDetails->email : '' }}"   autocomplete="off" maxlength="255" class="required form-control" required="required" error-message="Name field is mandatory" >
                                            </div>
                                        </td>
                                    </tr>

                                    <tr id="field_subject" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Id number</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input type="text" id="practitioner_idnumber" name="practitioner_idnumber" value="{{ isset($requestDetails->national_id) ? $requestDetails->national_id : '' }}"   autocomplete="off" maxlength="255" class="required form-control" required="required" error-message="Name field is mandatory" >
                                            </div>
                                        </td>
                                    </tr>




                                    <tr id="field_location" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Description</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <textarea class="note_add_entry full-width" name="request_description" rows="10" wrap="soft" >{{isset($requestDetails->description) ? $requestDetails->description:''}}</textarea>
                                            </div>
                                        </td>
                                    </tr>

                                    

                                </tbody>
                            </table>
                        </div>
                        <div class="buttonbar pull-right">
                            <div class="submit"><button type="submit" id="submit_save" name="submit_save" class="btn waves-effect waves-light btn-rounded btn-success" >Edit</button><button type="button" id="submit_cancel" class="btn waves-effect waves-light btn-rounded btn-danger" name="submit_cancel" onclick="FORM.cancel()">Cancel</button></div>
                        </div>
                    </div>   

                    {{ Form::close() }}     





                </div>
            </div></div></div></div>


@endsection

@section('pagescript')
<script>
    $(function () {
        //Document upload initialization




    });



</script>
@endsection
