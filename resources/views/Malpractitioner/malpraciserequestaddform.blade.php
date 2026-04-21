
@extends('layouts.elite_fullwidth' )



@section('content')

<div class="row col-12 dpib-custom-form">

    @section('headtitle')
 <span class='text-blue' style='font-size:25px'>
        New policy request </span>
    @endsection


    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="insly-form">

                 
                    
                    {{ Form::open(array('route' => array('savemprrequest'), 'name' => 'form_quote_request_add','id'=>'form_quote_request_add','files'=>'true' )) }}



                    @csrf  
                    <div class="panel panel-default panel-dark">
                        <div class="panel-heading" id="fieldgroup_title_customer">
                            <!-- <div class="blocktitle"> -->
                            <h3 class="panel-title">New policy request</h3>							
                            <!-- </div> -->
                        </div>
                        <div class="panel-body" id="fieldgroup_customer">
                            <table class="insly-form">
                                <tbody>
                                           <tr id="field_addperson_name" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Customer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('customer_select',[''=>'---- select customer ----'] + $customerDetails, '',array('id' =>'customer_select','style'=>'width: 100%;','class'=>"autocomplete required form-control custom-select","required" =>"required" ,"error-message"=>'Customer selection is mandatory'))}}                                                    
                                            </div>
                                        </td>
                                    </tr>


                                    <tr id="field_subject" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Name</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input type="text" id="practitioner_name" name="practitioner_name" value=""   autocomplete="off" maxlength="255" class="required form-control" required="required" error-message="Name field is mandatory" >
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
                                                <input type="email" id="practitioner_email" name="practitioner_email" value=""   autocomplete="off" maxlength="255" class="required form-control" required="required" error-message="Name field is mandatory" >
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
                                                <input type="text" id="practitioner_idnumber" name="practitioner_idnumber" value=""   autocomplete="off" maxlength="255" class="required form-control" required="required" error-message="Name field is mandatory" >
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
                                                <textarea class="note_add_entry full-width" name="request_description" rows="10" wrap="soft" ></textarea>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr id="field_document_file" class="field">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Individual loss ratio for last 3 years <br />OR <br />NKORL</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="individual_ratio" name="individual_ratio"  onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>



                                    <tr id="field_document_file" class="field">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Proposal form</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="proposal_form" name="proposal_form"  onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr id="field_document_file" class="field">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">National Id/Iqama</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="national_id" name="national_id"  onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr id="field_document_file" class="field">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">SCHS certificate</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="schs_certificate" name="schs_certificate"  onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <div class="buttonbar pull-right">
                            <div class="submit"><button type="submit" id="submit_save" name="submit_save" class="btn waves-effect waves-light btn-rounded btn-success" >{{ isset($customers->customerName) ? 'Edit' : 'Create' }}</button><button type="button" id="submit_cancel" class="btn waves-effect waves-light btn-rounded btn-danger" name="submit_cancel" onclick="FORM.cancel()">Cancel</button></div>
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
