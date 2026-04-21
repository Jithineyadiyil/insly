
@extends('layouts.elite_fullwidth',['sidemenustatus' => array(),'countDetails'=>array(),'notificationCount'=>array() ] )

@section('headtitle')
 Generate SME Memberlist
@endsection

@section('content')

<div class="row col-12 dpib-custom-form">

   



    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="insly-form">

                    {{ Form::open(array('route' => array('smememberlistupload'), 'name' => 'form_memberlist_excel_generate','id'=>'form_memberlist_excel_generate','files'=>'true' )) }}


                    @csrf  
                    <div class="panel panel-default panel-dark">

                        <div class="panel-body" id="fieldgroup_customer">
                            <table class="insly-form">
                                <tbody>



                                    <tr id="field_request_description" class="field dib_request" >
                                        <td class="">
                                            <div class="label">
                                                <span class="text-danger "></span>
                                                <span class="title">Insurer</span>
                                            </div>
                                        </td>
                                        <td class='form-group form-check'> 
                                            <div class="element row" style='border: 1px solid #e9ecef;margin-left:-19px;padding:0px;border-top-left-radius:6px;border-bottom-left-radius:6px;'>
                                                <!-- <div class='col-md-12' id='insurer_check' style='margin-left:14px'> 
                                                  <input type="checkbox" class="form-check-input" id="ins_all" name='allinsurer' value='all' />
                                                  <label class="form-check-label text-blue" for="ins_all"><b><i>Select all</i></b></label>
                                                    
                                                    
                                                </div> -->

                                                @foreach($insurer as  $key =>$inscompany)
                                                <div class='col-md-3' id='insurer_check' style='margin-left:14px'> 
                                                    <input type="checkbox" class="form-check-input" id="ins_{{$key}}" name='request_insurer[]' value='{{$inscompany->id}}' />
                                                    <label class="form-check-label" for="ins_{{$key}}">{{$inscompany->insurer_name}}</label>


                                                </div>
                                                @endforeach


                                            </div>
                                        </td>
                                    </tr> 




                                    <tr id="field_document_file" class="field general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Upload memberlist</span></div></td>
                                        <td>
                                              <div class="element" >
            <input 
                type="file" 
                id="document_file" 
                name="document_file"
                class="required form-control" 
                data-toggle="tooltip" 
                data-html="true"  
                data-placement="top" 
                required 
                novalidate
                error-message="File field is mandatory"
                onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')"
                style ="width:40%"
            >
            <span style="font-size: 13px; color: #666;width:60%">
                <i>Kindly upload the member list in the following specified Excel format </i> .<a href="{{route('downloadsamplememberlist',1)}}">Sample excel</a>
            </span>
        </div>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <div class="buttonbar pull-right">
                            <div class="submit"><button type="submit" id="submit_save" name="submit_save" class="btn waves-effect waves-light btn-rounded btn-success"> Create</button><button type="button" id="submit_cancel" class="btn waves-effect waves-light btn-rounded btn-danger" name="submit_cancel" onclick="window.location.reload();">Cancel</button></div>
                        </div>
                    </div>   

                    {{ Form::close() }}     





                </div>
            </div></div></div>
    <div class="col-md-12" id="dib_insurer_memberlist">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Download memberlist</h4> 
                <ul id="generated_excel_list">
                    
                </ul>
                

            </div>
        </div>
    </div>

</div>
<script id='activity_view_template' type='text/template'>
    
 {{ Form::open(array('route' => array('createexcel'), 'name' => 'form_memberlist_generate','id'=>'form_memberlist_generate','files'=>'true' )) }}

<div class="dialogform">
     <table class="insly-form">
                                <tbody>
                                   
                                   <tr id="field_attendees" class="field">
                                        <td>
                                            <div class="element">
                                            <span class="title">
                                                
                                                <% if (errorrowdetails.length >0) { %>
                                                                <span class="date">

                                                                        The following data issues were found:
                                                                                                <ul>
                                                                                                        <%  _.each(errorrowdetails,function(value){ %>
                               
                                                                                                                    <li> <%- value   %>  </li>                
                
                
                
                                                                                                        <%  })  %>

                                                                                                </ul>

                                                                </span>
                                                <% } %>
        
                                                    <%- message   %>
                                            </span>
                                                 <input type="hidden" id="importId" name="importId" value="<%- importId  %>" >
                                                  <input type="hidden" id="insurerIds" name="insurerIds" value="" > 
                                                      <input type="hidden" id="sendinsurerId" name="sendinsurerId" value="" >
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
    </table>
</div>
    {{ Form::close() }}   
    
    
</script>


<script id='activity_error_template' type='text/template'>
    


<div class="dialogform">
     <table class="insly-form">
                                <tbody>
                                   
                                   <tr id="field_attendees" class="field">
                                        <td>
                                            <div class="element">
                                            <span class="title">
                                                
                                                <% if (errorrowdetails.length >0) { %>
                                                                <span class="date">

                                                                        The following data issues were found:
                                                                                                <ul>
                                                                                                        <%  _.each(errorrowdetails,function(value){ %>
                               
                                                                                                                    <li> <%- value   %>  </li>                
                
                
                
                                                                                                        <%  })  %>

                                                                                                </ul>

                                                                </span>
                                                <% } %>
        
                                                    <%- message   %>
                                            </span>
                                                
                                                   
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
    </table>
</div>
   
    
    
</script>


@endsection


@section('customcss')
<link href="{{asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.css')}}" rel="stylesheet" type="text/css"/>
<style>
    .bootstrap-select:not([class*=col-]):not([class*=form-control]):not(.input-group-btn) {
        width: 50%;
    }
    .bootstrap-select .dropdown-menu {
        min-width:60%
    }
</style>    
@endsection
@section('pagescript')
<script src="{{asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.js')}}" type="text/javascript"></script>
<script  src="{{asset('elitedesign/assets/node_modules/multiselect/js/jquery.multi-select.js')}}" type="text/javascript"></script>
<script>

                                $(function () {
                                    $("#dib_insurer_memberlist").hide();
                                    let downloadurl = 

                                $('#form_memberlist_excel_generate').submit(function(e) {
                                e.preventDefault(); // Prevent default form submission early

                                let isValid = true;
                                let errorMessage = "";
                                // Validate checkbox
                                if ($('input[name="request_insurer[]"]:checked').length === 0) {
                                    isValid = false;
                                    errorMessage += "<b>Select any insurer</b><br/>";
                                }

                                // Validate file input
                                if ($('#document_file').val() === "") {
                                    isValid = false;
                                    errorMessage += "<b>Please upload memberlist excel</b><br/>";
                                }

                                if (!isValid) {
                                    DIB.alert(errorMessage, 'Error!!!!');
                                    return false;
                                }

                                // Disable submit button and show loading message
                                $('#submit_save').attr('disabled', true).text('Uploading......');
                                 $(".preloader").show();
                                // Submit via AJAX
                                $.ajax({
                                url: $(this).attr('action'),
                                        type: 'POST',
                                        data: new FormData(this),
                                        contentType: false,
                                        processData: false,
                                        success: function(response) {

                                        
                                        if (response.status === 'error') {
                                          popupview(response);
                                        } else {
                                            
                                            //modal pop up
                                            popupview(response);
                                            
                                            
                                        }
                                        },
                                        error: function(xhr) {

                                        alert("An error occurred during upload."+xhr);
                                        },
                                        complete: function() {
                                        $('#submit_save').attr('disabled', false).text('Submit');
                                         $(".preloader").hide();
                                        }
                                });
                                });
                                $(document).off('click', '#ins_all');
                                $(document).on('click', '#ins_all', function () {

                                if ($(this).prop('checked') == true){
                                //do something
                                $('input[name="request_insurer[]"]').prop("checked", true);
                                } else {
                                $('input[name="request_insurer[]"]').prop("checked", false);
                                }

                                });
                                });
                                
                                
                                
            function popupview(response){
                                 
                                                       
                                                       if(response.status =='success') {
                                                         $("#db_activity_popup").remove();


                                                        var template = _.template($("#activity_view_template").html());     

                                                        var result = template({'message':response.message,'importId':response.insertId,'errorrowdetails':response.columndetails});



                                                        $('body').append('<div id="db_activity_popup" title="Create excel" style="display:none" >'+result+' </div>');

                                                        var dialogElement = $("#db_activity_popup");

                                                        dialogElement.dialog({
                                                                            width: 900,
                                                                            resizable: false,
                                                                            bgiframe: true,
                                                                            modal: true,
                                                                            buttons: {
                                                                                "Edit": {
                                                                                    class: "primary btn waves-effect waves-light btn-rounded btn-success",
                                                                                    text:"Generate",
                                                                                    click: function () {
                                                                                        DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                                                                                        
                                                                                        let insurerIds = $('#insurerIds').val();
                                                                                       let insurerIdlist = [];

                                                                                        if (typeof insurerIds === 'string' && insurerIds.trim() !== '') {
                                                                                            insurerIdlist = insurerIds.split(',').map(item => item.trim());
                                                                                            $(".preloader").show();
                                                                                            $("#generated_excel_list").empty();
                                                                                            $("#submit_save").hide();
                                                                                        }
                                                                                        //iterating selected insurer to generate excel
                                                                                        let insureridcount = insurerIdlist.length;
                                                                                        let returncount = 0;
                                                                                       
                                                                                        for (let item of insurerIdlist) {
                                                                                              $('#sendinsurerId').val(item);  
                                                                                                      $.ajax({
                                                                                                        url: $("form#form_memberlist_generate").attr('action'),
                                                                                                                type: 'POST',
                                                                                                                data: new FormData($("form#form_memberlist_generate")[0]),
                                                                                                                contentType: false,
                                                                                                                processData: false,
                                                                                                                success: function(response) {
                                                                                                                    returncount++;
                                                                                                                   
                                                                                                                    if(response.status =='success') {
                                                                                                                      $("#dib_insurer_memberlist").show();
                                                                                                                       let linkString ='<li><a href="{!! route("downloadsamplememberlist",[2,"##FILE"]) !!}" target="__blank">'+response.filename+'</a></li>' ;                                 
                                                                                                                        let link = linkString.replace("##FILE", response.filename);
                                                                                                                      
                                                                                                                      $("#generated_excel_list").append(link);  
                                                                                                                    }
                                                                                                                    
                                                                                                           
                                                                                                                },
                                                                                                                error: function(xhr) {
                                                                                                                returncount++;
                                                                                                                alert("An error occurred during upload."+xhr);
                                                                                                                },
                                                                                                                complete: function() {
                                                                                                                  $(".preloader").hide();
                                                                                                                 if(returncount == insureridcount) {
                                                                                                                     dialogElement.dialog('close');
                                                                                                                     dialogElement.remove();
                                                                                                                    $("#submit_save").show();
                                                                                                                 }
        //$('#submit_save').attr('disabled', false).text('Submit');
                                                                                                                }
                                                                                                });
                                                                                            
                                                                                            
                                                                                         }

                                                                                    }
                                                                                },
                                                                                "cancel": {
                                                                                    class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                                    text:"cancel",
                                                                                    click: function () {
                                                                                        dialogElement.dialog('close');
                                                                                        dialogElement.remove();
                                                                                    }
                                                                                }
                                                                            },
                                                                            open: function (event, ui) {
                                                                               let selectedvalues = $('input[name="request_insurer[]"]:checked').map(function() {
                                                                                    return this.value;
                                                                                            }).get();
                                                                                $('#insurerIds').val(selectedvalues);
                                                                            }
                                                        });   
                                                       } else {
                                                         $("#db_activity_popup").remove();


                                                        var template = _.template($("#activity_error_template").html());      

                                                        var result = template({'message':response.message,'errorrowdetails':response.columndetails});



                                                        $('body').append('<div id="db_activity_popup" title="Error!!!" style="display:none" >'+result+' </div>');

                                                        var dialogElement = $("#db_activity_popup");

                                                        dialogElement.dialog({
                                                                            width: 900,
                                                                            resizable: false,
                                                                            bgiframe: true,
                                                                            modal: true,
                                                                            buttons: {
                                                                                "OK": {
                                                                                    class: "primary btn waves-effect waves-light btn-rounded btn-success",
                                                                                    text:"Ok",
                                                                                    click: function () {
                                                                                        dialogElement.dialog('close');
                                                                                        dialogElement.remove();

                                                                                    }
                                                                                }
                                                                            },
                                                                            open: function (event, ui) {

                                                                            }
                                                        });     
                                                       }
        
                                                        
                                    
                                    
                                }



</script>



@endsection



