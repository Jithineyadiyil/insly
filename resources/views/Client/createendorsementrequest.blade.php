
@extends('layouts.elite_client' )



@section('content')

<div class="row col-12 dpib-custom-form">



    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="insly-form">

                    {{ Form::open(array('route' => array('clientendorsementreqsave'), 'name' => 'form_request_add','id'=>'form_quote_request_add','files'=>'true' )) }}
            


                    @csrf  
                    <div class="panel panel-default panel-dark">
                        <div class="panel-heading" id="fieldgroup_title_customer">
                            <!-- <div class="blocktitle"> -->
                            <h3 class="panel-title">Add endorsement request</h3>							
                            <!-- </div> -->
                        </div>
                        <div class="panel-body" id="fieldgroup_customer">
                            <table class="insly-form" id="request_add_table">
                   
                              <input type="hidden"  id="request_companyId" name="request_companyId"  autocomplete="off"  wrap="soft"   class="form-control" value='{{$customer}}'>


                                
                                
                                
                                <tr id="field_policy_oid" class="field ">
                                    <td class="">
                                        <div class="label ">
                                           
                                            <span class="text-danger "></span>
                                            <span class="title">Policy</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">
                                            {{ Form::select('request_policy',  $policies, '',array('id' =>'request_policy','required'=>'required','class'=>'required form-control','error-message' =>"Policy field is mandatory" ))}} 
                                        </div>
                                    </td>
                                </tr>
                                
                                 <tr id="field_request_type" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Endorsement type</span>
                </div>
            </td>
            <td>

                <div class="element">
                {{ Form::select('endorsement_type',  $endorsementType, '',array('id' =>'endorsement_type','required'=>'required','class'=>'required form-control','error-message' =>"Gender field is mandatory" ))}}  
                </div>
            </td>
        </tr>
                                
                                <tr id="field_request_name" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Name</span>
                </div>
            </td>
            <td>
                <div class="element">
                <input id="request_name" name="request_name"  autocomplete="off" maxlength="255" wrap="soft"   class="form-control">
                </div>
            </td>
        </tr>
        
           <tr id="field_request_comment" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Details</span>
                </div>
            </td>
            <td>
                <div class="element">
                <textarea id="request_comment" name="request_comment"  autocomplete="off" maxlength="255" wrap="soft" rows="4" autocomplete="off"  class="form-control"></textarea>
                </div>
            </td>
        </tr>
        
              <tr id="field_document_file" class="field newfield">
                        <td class="">
                            <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Files</span></div>
                        </td>
                                <td>
                                    <div class="element"><div><input type="file" id="endorsement_document_file" name="endorsement_document_file[]"  multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required></div></div>
                                </td>
        </tr>
                            </table>
                        </div>
                    </div>
        <div class="buttonbar pull-right">
            <div class="submit"><button type="submit" id="submit_save" name="submit_save" class="btn waves-effect waves-light btn-rounded btn-success" >Add</button>
                <button type="button" id="submit_cancel" name="submit_cancel" onclick="FORM.cancel()" class='btn waves-effect waves-light btn-rounded btn-danger'>Cancel</button></div>
        </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
</div>
    

    @endsection
    
    @section('pagescript')
    <script>
    $(function(){
        
        $("#form_quote_request_add" ).submit(function( event ) {

          if($("#request_policy").val() !='') {
               $("#submit_save").prop('disabled',true); 
              return true;
          } 
           
           event.preventDefault();
           
        });
        

       


    
    </script>
    
     @endsection