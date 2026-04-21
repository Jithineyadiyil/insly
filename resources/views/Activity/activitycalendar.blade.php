
@extends('layouts.elite' )



@section('content')

<div class="row col-12 dpib-custom-form">

    


    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                  <div class='row'>
                      <div class='col-md-12'><a href='{{route("listactivity")}}'><button class='primary btn waves-effect waves-light btn-rounded btn-success'>List view</button></a></div>
      <div id="calhead" style="padding-left:1px;padding-right:1px;" class='col-md-12'>          
            <div class="cHead row">
              <div id="loadingpannel" class="ptogtitle loadicon col-md-12" style="display: none;"></div>
             <div id="errorpannel" class="ptogtitle loaderror col-md-12" style="display: none;">Sorry, could not load your data, please try again later</div>
            </div>          
            
            <div id="caltoolbar" class="ctoolbar row" >
               <div id="sfprevbtn" title="Prev"  class="fbutton col-md-1" >
                <span class="fprev"><i class="fas fa-arrow-alt-circle-left"></i></span>

            </div> 
            <div class="btnseparator"></div>
             <div id="showtodaybtn" class="fbutton col-md-1">
                <div><span title='Click to back to today ' class="showtoday">
                Today</span></div>
            </div>
              <div class="btnseparator"></div>

            <div id="showdaybtn" class="fbutton col-md-2">
                <div><span title='Day' class="showdayview">Day</span></div>
            </div>
              <div  id="showweekbtn" class="fbutton fcurrent col-md-1">
                <div><span title='Week' class="showweekview">Week</span></div>
            </div>
              <div  id="showmonthbtn" class="fbutton col-md-2">
                <div><span title='Month' class="showmonthview">Month</span></div>

            </div>
            <div class="btnseparator"></div>
              <div  id="showreflashbtn" class="fbutton col-md-2">
                <div><span title='Refresh view' class="showdayflash">Refresh</span></div>
                </div>
              <div class="fshowdatep fbutton col-md-2">
                    <div>
                        <input type="hidden" name="txtshow" id="hdtxtshow" />
                        <span id="txtdatetimeshow"></span>

                    </div>
            </div>
          
            <div id="sfnextbtn" title="Next" class="fbutton col-md-1">
                <span class="fnext"><i class="fas fa-arrow-alt-circle-right" style="float:right"></i></span>
            </div>
           
            
            <div class="clear"></div>
            </div>
      </div>
      <div style="padding:1px;" class='col-md-12'>

        <div class="t1 chromeColor">
            &nbsp;</div>
        <div class="t2 chromeColor">
            &nbsp;</div>
        <div id="dvCalMain" class="calmain printborder">
            <div id="gridcontainer" style="overflow-y: visible;">
            </div>
        </div>
        <div class="t2 chromeColor">

            &nbsp;</div>
        <div class="t1 chromeColor">
            &nbsp;
        </div>   
        </div>
     
  </div>
    
                    
                </div> 
            </div></div></div></div>


 <script id='activity_edit_template' type='text/template'>
    
 {{ Form::open(array('route' => array('editactivity'), 'name' => 'form_activity','id'=>'form_activity','files'=>'true' )) }}

<div class="dialogform">
     <table class="insly-form">
                                <tbody>
                                   
                                   <tr id="field_attendees" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Title</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                 <input type="text" id="activity_title" name="activity_title" value="<%= activitytitle  %>" autocomplete="off" maxlength="255" class='form-control'>
                                                  <input type="hidden" id="activity_id" name="activity_id" value="<%= activityId  %>" >   
                                            </div>
                                        </td>
                                    </tr>
             
                                    
                                    <tr id="field_addperson_name" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Activity with</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                               
                                             

                                               

                                              {{ Form::select('activity_with', array(''=>'--Select---',1 => 'Client',2=>'Insurer'),isset($requestDetails->type) ? $requestDetails->type:" ",array('id' =>'activity_with','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'Type field is mandatory'))}}                                                    

                                            </div>
                                        </td>
                                    </tr> 
                                    
                               
                           <tr id="field_customer_oid" class="field hide dib_client dib_customer_related"><td class=""><div class="label"><span class="title">Customer</span></div></td><td>
                                                <div class="element">
                                                    
                                                    <input type="text" id="customer_name" class='form-control' name="customer_name" value=""   >
                                                    <input type="hidden" name="customer_id" id="customer_id" value="<%- customerId  %>"  />
                                                    
                                                </div>

                                            </td></tr>
                                    
                                    
                               <tr id="field_user" class="field hide dib_insurer">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Insurer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_insurer', [''=>'---- select user ----'] +$insurer, isset($requestDetails->assigned_to) ? $requestDetails->assigned_to:'',array('id' =>'activity_insurer','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>
                                         



                                    <tr id="field_user" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Activity type</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                               
                                                {{ Form::select('activity_type', array(1 => 'Meeting',2=>'Visit',3=>'call',4=>'Task'),isset($requestDetails->type) ? $requestDetails->type:"1",array('id' =>'activity_type','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                  


                                            </div>
                                        </td>
                                    </tr>
                                    
                                     <tr id="field_attendees" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Start date</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input type="datetime-local" id="activity_start_date" name="activity_start_date" value="<%- startdate  %>" autocomplete="off" maxlength="255" class='form-control'>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                          <tr id="field_attendees" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">End date</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                 <input type="datetime-local" id="activity_end_date" name="activity_end_date" value="<%- enddate  %>" autocomplete="off" maxlength="255" class='form-control'>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    
<!--                                    <tr id="field_user" class="field hide dib_customer_related_hide dib_client" style='display:none'>
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Requests</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_request', [''=>'---- select request ----'] , isset($requestDetails->assigned_to) ? $requestDetails->assigned_to:'',array('id' =>'activity_request','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>-->
                                    
                                    
                                    
<!--                                    <tr id="field_user" class="field hide dib_customer_related_hide dib_client" style='display:none'>
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Endorsement request</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_endorsement', [''=>'---- select endorsement ----'] , isset($requestDetails->assigned_to) ? $requestDetails->assigned_to:'',array('id' =>'activity_endorsement','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>-->
                                    
<!--                                    
                                    <tr id="field_user" class="field hide dib_customer_related_hide dib_client" style='display:none'>
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Claims</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_claim', [''=>'---- select claim ----'] , isset($requestDetails->assigned_to) ? $requestDetails->assigned_to:'',array('id' =>'activity_claim','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>-->
                                    
                                    
                                   
                                    
<!--                                    <tr id="field_subject" class="field dib_task hide" style='display:none'>
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Assign to</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element" style="width:100%">
                                            
                                            
                                               <select name="assigne_employee[]" data-width="auto" class="selectpicker" multiple data-style="form-control btn-info" data-live-search="true">
                                                   
                                                   @foreach($employees as $empId=>$emp)
                                            <option value='{{$empId}}'>{{$emp}}</option>
                                            @endforeach
                                            
                                        </select>
                                            </div>
                                        </td>
                                    </tr>-->
                                    
                                   
                                    

                                    <tr id="field_subject" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Description</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <textarea class="note_add_entry full-width" id="activity_description" name="activity_description" rows="10" wrap="soft" ><%- description  %></textarea>
                                            </div>
                                        </td>
                                    </tr>



                                </tbody>
                            </table>
</div>
    {{ Form::close() }}   
    
    
</script>


<script id='claim_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( claimDetails, function( name,key ){ 
        if(selectedreq == name.id) { %>
                
                     <option value=<%- name.id %> selected><%- name.title %></option>
            <% } else { %> 
              <option value=<%- name.id %>><%- name.title %></option>
      <% } %>
    <% }); %>
    

</script>
<script id='request_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( requestDetails, function( name,key ){              
               if(selectedreq == name.id) { %>
                
                     <option value=<%- name.id %> selected><%- name.title %></option>
            <% } else { %> 
              <option value=<%- name.id %>><%- name.title %></option>
      <% } %>
    <% }); %>
    

</script>
<script id='endorsement_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( endrequestDetails, function( name,key ){ 
            if(selectedreq == name.id) { %>
                
                     <option value=<%- name.id %> selected><%- name.title %></option>
            <% } else { %> 
              <option value=<%- name.id %>><%- name.title %></option>
      <% } %>
                        
             
    <% }); %>

</script>

<script id='activity_view_template' type='text/template'>
    <div class="dialogform">
      <table class="insly-form">
                                <tbody>
              
                               
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Event</span></div></td><td>
                                                <div class="element">
                                                 &nbsp;&nbsp; <% if(activitytype ==1)  { %>
                                                    Meeting  
                                                  <% }  else if(activitytype ==2) { %>    
                                                  Visit
                                                  <% }  else if(activitytype ==3) { %> 
                                                    Call          
                                                  <% } else { %>
                                                   Task
                                                  <% } %>            
                                                </div>

                                            </td>
                            </tr>
                            <% if(insurerId >0)  { %>
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Insurer</span></div></td><td>
                                                <div class="element">
                                                    
                                                   &nbsp;&nbsp;<%- insurername %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            <% }  else { %>
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Customer</span></div></td><td>
                                                <div class="element">
                                                    
                                                   &nbsp;&nbsp;<%- customername %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            
                            <% } %>
                            
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Start time</span></div></td><td>
                                                <div class="element">
                                                    
                                                    &nbsp;&nbsp;<%-startdate  %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">End time</span></div></td><td>
                                                <div class="element">
                                                    
                                                   &nbsp;&nbsp; <%-enddate  %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            <% if(customerId) { %>
                               <% if(crmid) { %>          
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Request no</span></div></td><td>
                                                <div class="element">
                                                    
                                                    &nbsp;&nbsp;<%- requestno %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            <% } %>
                             <% if(erid) { %>
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Endorsement no</span></div></td><td>
                                                <div class="element">
                                                    
                                                   &nbsp;&nbsp; <%- endorsenum %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            <% } %>
                            
                             <% if(claimId) { %>
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Claim no:</span></div></td><td>
                                                <div class="element">
                                                    
                                                   &nbsp;&nbsp; <%- claimId %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            <% } %> 
                                
                                
                                <% if(_.size(assignto)>0) { %>
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Assign to:</span></div></td><td>
                                                <div class="element">
                                                    
                                                   &nbsp;&nbsp; <% _.each( assignto, function( name,key ){  if(currentUser !=name) {%>
                                                 <%- employeesdata[name] %>,&nbsp;
                                                <% }})%>  
                                                </div>

                                            </td>
                            </tr>
                            <% } %> 
                                
                                
                                
                                <% } %>
                            
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Description</span></div></td><td>
                                                <div class="element">&nbsp;&nbsp;
                                                    
                                                   <%- description %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            
                            
                                    
                                    
                                </tbody>
                            </table>
</div>

</script>





@endsection


@section('customcss')
<link href="{{ asset('activitycalendar/css/calendar.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('activitycalendar/css/alert.css') }}" rel="stylesheet" type="text/css" />

 <link href="{{asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.css')}}" rel="stylesheet" type="text/css"/>
     <style>
                                      
               #form_activity  .bootstrap-select:not([class*=col-]):not([class*=form-control]):not(.input-group-btn) {
                  width: 649px;
               }   
        
        
    </style>
@endsection

@section('pagescript')
    <script src="{{ asset('activitycalendar/Plugins/Common.js') }}" type="text/javascript"></script>
     <script src="{{ asset('activitycalendar/Plugins/wdCalendar_lang_US.js') }}" type="text/javascript"></script>
     <script src="{{ asset('activitycalendar/Plugins/jquery.calendar.js') }}" type="text/javascript"></script>
     <script src="{{ asset('activitycalendar/Plugins/jquery.alert.js') }}" type="text/javascript"></script>
             
     <script src="{{asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.js')}}" type="text/javascript"></script>
     <script  src="{{asset('elitedesign/assets/node_modules/multiselect/js/jquery.multi-select.js')}}" type="text/javascript"></script>
     
 <script type="text/javascript">
      
        var requestData   = @json($requestDetails); 
   var endorsementReqData =  @json($endorsementReqDetails);
   var claimData =  @json($claimDetails);
   var employeesdata = @json($employees);
   var currentUser = {{Auth::user()->id}}
      $(function(){  
           var view="month";          
           
            var DATA_FEED_URL ="{!! route('activitycalendaractions','month') !!}" ;
            var op = {
                view: view,
                theme:3,
                showday: new Date(),
                EditCmdhandler:Edit,
                DeleteCmdhandler:Delete,
                ViewCmdhandler:View,    
                onWeekOrMonthToDay:wtd,
                onBeforeRequestData: cal_beforerequest,
                onAfterRequestData: cal_afterrequest,
                onRequestDataError: cal_onerror, 
                autoload:true,
                url: "{!! route('activitycalendaractions','list') !!}",  
                quickAddUrl: "{!! route('activitycalendaractions','add') !!}", 
                quickUpdateUrl: "{!! route('activitycalendaractions','update') !!}",
                quickDeleteUrl: "{!! route('activitycalendaractions','remove') !!}"       
            };
            var $dv = $("#calhead");
            var _MH = document.documentElement.clientHeight;
            var dvH = $dv.height() + 2;
            op.height = _MH - dvH;
            op.eventItems =[];
            var p = $("#gridcontainer").bcalendar(op).BcalGetOp();
            if (p && p.datestrshow) {
                $("#txtdatetimeshow").text(p.datestrshow);
            }
            $("#caltoolbar").noSelect();
            
            $("#hdtxtshow").datepicker({ picker: "#txtdatetimeshow", showtarget: $("#txtdatetimeshow"),
            onReturn:function(r){                          
                            var p = $("#gridcontainer").gotoDate(r).BcalGetOp();
                            if (p && p.datestrshow) {
                                $("#txtdatetimeshow").text(p.datestrshow);
                            }
                     } 
            });
            
            //to show day view
            $("#showdaybtn").click(function(e) {
                //document.location.href="#day";
                $("#caltoolbar div.fcurrent").each(function() {
                    $(this).removeClass("fcurrent");
                })
                $(this).addClass("fcurrent");
                var p = $("#gridcontainer").swtichView("day").BcalGetOp();
                if (p && p.datestrshow) {
                    $("#txtdatetimeshow").text(p.datestrshow);
                }
            });
            //to show week view
            $("#showweekbtn").click(function(e) {
                //document.location.href="#week";
                $("#caltoolbar div.fcurrent").each(function() {
                    $(this).removeClass("fcurrent");
                })
                $(this).addClass("fcurrent");
                var p = $("#gridcontainer").swtichView("week").BcalGetOp();
                if (p && p.datestrshow) {
                    $("#txtdatetimeshow").text(p.datestrshow);
                }
            });
            //to show month view
            $("#showmonthbtn").click(function(e) {
                //document.location.href="#month";
                $("#caltoolbar div.fcurrent").each(function() {
                    $(this).removeClass("fcurrent");
                })
                $(this).addClass("fcurrent");
                var p = $("#gridcontainer").swtichView("month").BcalGetOp();
                if (p && p.datestrshow) {
                    $("#txtdatetimeshow").text(p.datestrshow);
                }
            });
            
            $("#showreflashbtn").click(function(e){
                $("#gridcontainer").reload();
            });
            
            //Add a new event
            $("#faddbtn").click(function(e) {
                var url ="edit.php";
                OpenModelWindow(url,{ width: 500, height: 400, caption: "Create New Calendar"});
            });
            //go to today
            $("#showtodaybtn").click(function(e) {
                var p = $("#gridcontainer").gotoDate().BcalGetOp();
                if (p && p.datestrshow) {
                    $("#txtdatetimeshow").text(p.datestrshow);
                }
            });
            //previous date range
            $("#sfprevbtn").click(function(e) {
                var p = $("#gridcontainer").previousRange().BcalGetOp();
                if (p && p.datestrshow) {
                    $("#txtdatetimeshow").text(p.datestrshow);
                }
            });
            //next date range
            $("#sfnextbtn").click(function(e) {
                var p = $("#gridcontainer").nextRange().BcalGetOp();
                if (p && p.datestrshow) {
                    $("#txtdatetimeshow").text(p.datestrshow);
                }
            });
            
            
             //Document upload initialization
 $(".dib_client").hide();
            $(".dib_insurer").hide();
            
             $(".dib_customer_related").hide();
            


  $('#submit_save').click(function(e) {
    $('#submit_save').attr('disabled',true);
    if($("#customer_id").val()=='') {
         $(".customer_name").parent('.element').addClass('has-danger');
         $('#submit_save').attr('disabled',false);
    } else if($('#form_quote_request_add')[0].checkValidity()) {
         $(".customer_name").parent('.element').removeClass('has-danger');
        $('#submit_save').attr('disabled',true);
        $('#form_quote_request_add').submit();
    } else {
                $(".customer_name").parent('.element').removeClass('has-danger');
            $('#submit_save').attr('disabled',false); 
      
    }
    });


         
    
    
    
    
        $(document).off('change', '#activity_with');
        $(document).on('change', '#activity_with', function () {
            $(".dib_client").hide();
            $(".dib_insurer").hide();
            $(".preloader").show();
      
            if ($(this).val() == 1) {
                $(".dib_client").show();
                
                //client
            }  else if($(this).val() == 2) {
                $(".dib_insurer").show();
                //insurer
            } else {
            $(".dib_client").hide();
            $(".dib_insurer").hide();
            }
            $(".preloader").hide();

        });
            
            
            
        });
        function cal_beforerequest(type)
            {
                var t="Loading data...";
                switch(type)
                {
                    case 1:
                        t="Loading data...";
                        break;
                    case 2:                      
                    case 3:  
                    case 4:    
                        t="The request is being processed ...";                                   
                        break;
                }
                $("#errorpannel").hide();
                $("#loadingpannel").html(t).show();    
            }
            function cal_afterrequest(type)
            {
                switch(type)
                {
                    case 1:
                        $("#loadingpannel").hide();
                        break;
                    case 2:
                    case 3:
                    case 4:
                        $("#loadingpannel").html("Success!");
                        window.setTimeout(function(){ $("#loadingpannel").hide();},2000);
                    break;
                }              
               
            }
            function cal_onerror(type,data)
            {
                $("#errorpannel").show();
            }
            function Edit(data)
            {
              
        
  
                if(data)
                {
           
                    $("#db_activity_editpopup").remove();
          
                    
                        var template = _.template($("#activity_edit_template").html());      
                      
                        var activitydata = {'startdate':data[19],'enddate':data[20],'activityId':data[0],'activitytitle': data[1],'activitywith':data[11],'activitytype':data[12],'crmid':data[13],'erid':data[16],'claimId':data[17],'customerId':data[14],'insurerId': data[15],'description':data[18],'customername':data[21],'assignTo':data[25]};
                      
                        var result = template(activitydata);
                    
                   
                    
                $('body').append('<div id="db_activity_editpopup" title="Edit activity" style="display:none" >'+result+' </div>');
                    
                         var dialogElement = $("#db_activity_editpopup");

                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Edit": {
                            class: "primary btn waves-effect waves-light btn-rounded btn-success",
                            text:"Edit",
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                 
                           
                               if(validateActivityForm()) {//$("form#form_activity").submit();
                              $("form#form_activity").submit();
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
                       
        //activitywith selection
        //activitywith selection
        if(activitydata['assignTo']!='' && activitydata['assignTo']!== undefined) {
           $('.selectpicker').selectpicker('val', $.parseJSON(activitydata['assignTo']));
        } else {
        $('.selectpicker').selectpicker();
        }

        
        if(activitydata['activitywith'] !='' && activitydata['activitywith']!== undefined) { $('#activity_with option[value="'+activitydata['activitywith']+'"]').prop('selected', true);$('#activity_with').trigger('change'); }
        
        if(activitydata['activitytype'] !='' && activitydata['activitytype']!== undefined) {$('#activity_type option[value="'+activitydata['activitytype']+'"]').prop('selected', true);}
        if(activitydata['insurerId'] !='' && activitydata['insurerId']!== undefined) {$('#activity_insurer option[value="'+activitydata['insurerId']+'"]').prop('selected', true);}
        
        if(activitydata['customerId'] !='' && activitydata['customerId']!== undefined) {
          $(".dib_customer_related").show();
        } else {
        $(".dib_customer_related").hide();
        }
        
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
            
           $(".preloader").show();
 <!--        Policy request  -->

            var requesttemplate = _.template($("#request_template").html());  
              if(requestData[ui.item.value] !== undefined) {
               var data = {'requestDetails':requestData[ui.item.value],'selectedreq':activitydata['crmid']};
              } else {
               var data = {'requestDetails':'','selectedreq':activitydata['crmid']};
            }
            var result = requesttemplate(data);
            $("#activity_request").html(result);

<!--           EnD request  ---->

<!--        Endorsement request  -->

            var endrequesttemplate = _.template($("#endorsement_template").html());   
            if(endorsementReqData[ui.item.value] !== undefined) {
               var data = {'endrequestDetails':endorsementReqData[ui.item.value],'selectedreq':activitydata['erid']};
              } else {
               var data = {'endrequestDetails':'','selectedreq':activitydata['erid']};
            }
            
            var result = endrequesttemplate(data);
            $("#activity_endorsement").html(result);

<!--           EnD request  ---->

<!--        Claim details  -->

            var claimtemplate = _.template($("#claim_template").html());  
            if(claimData[ui.item.value] !== undefined) {
                var data = {'claimDetails':claimData[ui.item.value],'selectedreq':activitydata['claimId']};                
            } else {
             var data = {'claimDetails':'','selectedreq':activitydata['claimId']};               
            }
                var result = claimtemplate(data);
                $("#activity_claim").html(result);

<!--           EnD Claim details  ---->
        if($('#customer_id').val() !='') {
          $(".dib_customer_related").show();
        } else {
        $(".dib_customer_related").hide();
        }
        
       $(".preloader").hide();
            return false;
        },
       response: function( event, ui ) {
     
                $("#customer_id").val('');
                }
    }).data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item:{value:activitydata['customerId'],label:activitydata['customername']}});
                    }
                }); 
<!--                dialog function end-->
                    
             
                    
                    
                }
            }    
            function View(data)
            {
               
               var assign = (data[25] !='') ? $.parseJSON(data[25]):'' ;
                var activitydata = {'startdate':data[19],'enddate':data[20],'activityId':data[0],'activitytitle': data[1],'activitywith':data[11],'activitytype':data[12],'crmid':data[13],'erid':data[16],'claimId':data[17],'customerId':data[14],'insurerId': data[15],'description':data[18],'customername':data[21],'insurername':data[22],'requestno':data[23],'endorsenum':data[24],'assignto':assign};
               
                 var template = _.template($("#activity_view_template").html());
   
                var result = template(activitydata);
          
                $("#db_policy_issued_popup").remove();
                $('body').append('<div id="db_policy_issued_popup" title="Details"  >' + result + '</div>');
                var dialogElement = $("#db_policy_issued_popup");
                dialogElement.dialog({
                    width: 900,
                   
                    modal: true,
                    buttons: {
                            "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                                    text:"cancel",
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    }
                });
                
                

                           
            }    
            function Delete(data,callback)
            {           
                
                $.alerts.okButton="Ok";  
                $.alerts.cancelButton="Cancel";  
                hiConfirm("Are You Sure to Delete this Event", 'Confirm',function(r){ r && callback(0);});           
            }
            function wtd(p)
            {
               if (p && p.datestrshow) {
                    $("#txtdatetimeshow").text(p.datestrshow);
                }
                $("#caltoolbar div.fcurrent").each(function() {
                    $(this).removeClass("fcurrent");
                })
                $("#showdaybtn").addClass("fcurrent");
            }
            
            function validateActivityForm() {
                var errorArray =[];
                 var errorMessage = "";
                 var displayErrorMsg = "";
                $i=-1;
                if($.trim($('#activity_title').val()) =='') {
                  $i++;  
                  errorArray[$i] ='Title field is mandatory';   
                  errorMessage+="<b>Title field is mandatory</b><br/>";
                }
                if($.trim($('#activity_start_date').val()) =='' || $.trim($('#activity_end_date').val()) =='') {

                  $i++;  
                  errorArray[$i] ='Appointment time details are mandatory'; 
                  errorMessage+="<b>Appointment time details are mandatory</b><br/>";
                }
                if($.trim($('#activity_start_date').val()) >  $.trim($('#activity_end_date').val()) ) {

                  $i++;  
                  errorArray[$i] ='End time should be greater than start time'; 
                  errorMessage+="<b>End time should be greater than start time</b><br/>";
                }

                if($('#activity_with').val() ==1) {
                  if($.trim($('#customer_id').val()) =='') {
                    $i++;  
                    errorArray[$i] ='Customer field is mandatory'; 
                    errorMessage+="<b>Customer field is mandatory</b><br/>";
                  }

                } else if($('#activity_with').val()==2) {
                  if($.trim($('#activity_insurer').val()) =='') {
                    $i++;  
                    errorArray[$i] ='Insurer field is mandatory';  
                    errorMessage+="<b>Insurer field is mandatory</b><br/>";
                  }
                } else {

                }
                
               

                if($.trim($('#activity_description').val()) =='') {
                   console.log('enterrerrreer');
                    $i++;  
                    errorArray[$i] ='Description field is mandatory'; 
                    errorMessage+="<b>Description field is mandatory</b><br/>";

                }

                if(errorArray.length >0) { 
               displayErrorMsg = "<b>The following errors occurred while validating data:"+"</b><br/>"+errorMessage;
               DIB.alert(errorMessage,'Error!!!!');
                        return false;
                } else {
                return true;
                }
            }
    </script> 


 
@endsection


 
