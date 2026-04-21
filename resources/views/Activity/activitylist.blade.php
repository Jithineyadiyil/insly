@extends('layouts.elite' )

@section('content')
     
<!--                  content here  -->
<div id="filter-insly_customer" class="panel-filter open extend-filter">
 				<form method="post"  id="dpib_event_filter">
                                    <table class="table-filter filtersperrow4">
                                        <tbody>
                                            <tr>
                                                <td id="filter_customer_name" class=" filterlevel1"><div><label for="filter_event_start_date">Date from:</label><div><input type="date" autocomplete="off" id="filter_event_start_date" name="filter_event_start_date" value="" class=""></div></div></td>
                                                <td id="filter_customer_idcode" class=" filterlevel1"><div><label for="filter_event_end_date">Date to:</label><div><input type="date" autocomplete="off" id="filter_event_end_date" name="filter_event_end_date" value="" class="">
                                                        @if($userId >0)
                                                        <input type="hidden" autocomplete="off" id="filter_user_id" name="filter_user_id" value="{{$userId}}" >
                                                        @endif
                                                    
                                                        </div></div></td>
                                                
                                            </tr>
 <tr>
     <td id="filter_saleperson" class=" filterlevel2"><div><label for="filter_event_salesperson">Attendee:</label><div>
                 {{ Form::select('filter_attendeeperson', [''=>'---- not set ----'] +   $employees , null,array('id' =>'filter_attendeeperson',"error-message"=>''))}} 
             
             
             </div></div></td>
                                                <td id="filter_customer_idcode" class=" filterlevel1"></td>
                                                
                                            </tr>
                                           
                                            <tr>
                                                <td colspan="4" class="panel-buttons"><button type="button" class="btn btn-danger" id="filter_clear" name="filter_clear" value="filter_clear">Clear filters</button><button type="button" class="btn btn-warning" id="customer_filter_submit" name="filter_submit" value="filter_submit">Apply filters</button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </form>
 			</div>

<div class="panel panel-default open card row">
    <div class="panel-heading card-body">

        <ul class="panel-actions list-inline pull-right">


            <li>
                <a href="{{route('exportactivity')}}" >
                  <span class="panel-action-download" onclick="" data-toggle="tooltip" title="" data-original-title="Export to Excel"><span class="fas fa-download"></span></span>
                </a>
            </li>
            <li>
                <a class="dpib_user_activity_add" id='dpib_user_activity_add'>
                   <span class="icon-add fas fa-plus large-size" data-toggle="tooltip" title="add appointments"></span>
                </a>
            </li>

          </ul>
        

            

        
                            <h1 class="panel-title" ></h1>
    </div>
</div>


<div class="auto-scroll" style="width:100%;padding-top:10px">
    <table class="table table-bordered table-striped table-hovered" id="dib_event_list_table">
       
            <thead>
                        <tr>
                            <th style="width:2%" class="nowrap">No:</th>
                            <th style="width: 5%" class="nowrap">Activity with</th> 
                             <th style="width: 5%" class="nowrap">Type</th> 
                            <th  class="nowrap" >Client</th>
                            <th  class="nowrap" >Insurer</th>
                            <th  class="nowrap" >Start time</th>
                            <th  class="nowrap" >End time</th> 
                            <th  class="nowrap" >Description</th> 
                            <th  class="nowrap" >Attendee</th>
                            <th  class="nowrap" >Status</th>
                            <th  class="nowrap" >Result</th>
                            <th  class="nowrap" >Action</th>
<!--                            <th  style="width: 100%"class="nowrap" >Assignee</th>-->
                        </tr>
                    
        </thead><tbody>
           
        </tbody>
    </table>
</div>



<script id='activity_view_template' type='text/template'>
    <div class="dialogform">
      <table class="insly-form">
                                <tbody>
              
                               
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Event</span></div></td><td>
                                                <div class="element">
                                                
                                                
                                                 <% if(activitytype ==1)  { %>
                                                    <i class="fas fa-users"></i> Meeting
                                                  <% }  else if(activitytype ==2) { %>    
                                                 <i class="mdi mdi-wallet-travel"></i>Visit 
                                                  <% }  else if(activitytype ==3) { %> 
                                                    <i class="mdi mdi-phone-in-talk"></i>Call   
                                                  <% } else { %>
                                                   <i class="fa fa-tasks"></i>Task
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
                            <tr id="field_customer_oid" class="field hide"><td class=""><div class="label"><span class="title">Request no</span></div></td><td>
                                                <div class="element">
                                                    
                                                    &nbsp;&nbsp;<%- requestno %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            <% } %>
                             <% if(erid) { %>
                            <tr id="field_customer_oid" class="field hide"><td class=""><div class="label"><span class="title">Endorsement no</span></div></td><td>
                                                <div class="element">
                                                    
                                                   &nbsp;&nbsp; <%- endorsenum %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            <% } %>
                            
                             <% if(claimId) { %>
                            <tr id="field_customer_oid" class="field hide"><td class=""><div class="label"><span class="title">Claim no:</span></div></td><td>
                                                <div class="element">
                                                    
                                                   &nbsp;&nbsp; <%- claimId %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            <% } %>
                                <% } %>
                                    
                             <% if(_.size(assignto)>0) { %>
                            <tr id="field_customer_oid" class="field hide"><td class=""><div class="label"><span class="title">Assign to:</span></div></td><td>
                                                <div class="element">
                                                    
                                                   &nbsp;&nbsp; <% _.each( assignto, function( name,key ){  if(currentUser !=name) {%>
                                                 <%- employeesdata[name] %>,&nbsp;
                                                <% }})%>  
                                                </div>

                                            </td>
                            </tr>
                            <% } %>        
                            
                            <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Description</span></div></td><td>
                                                <div class="element">&nbsp;&nbsp;
                                                    
                                                   <%- description %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                            
                              <tr id="field_customer_oid" class="field"><td class=""><div class="label"><span class="title">Result</span></div></td><td>
                                                <div class="element">&nbsp;&nbsp;
                                                    
                                                   <%- result %>
                                                    
                                                </div>

                                            </td>
                            </tr>
                                    
                                    
                                </tbody>
                            </table>
</div>

</script>

<script id='activity_edit_template' type='text/template'>
    
 {{ Form::open(array('route' => array('saveactivity'), 'name' => 'form_activity','id'=>'form_activity','files'=>'true' )) }}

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
                                                 <input type="text" id="activity_title" name="activity_title" value="" autocomplete="off" maxlength="255" class='form-control' required>
                                                 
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
                                               
                                             

                                               

                                              {{ Form::select('activity_with', array(''=>'--Select---',1 => 'Client',2=>'Insurer'),"",array('id' =>'activity_with','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'Type field is mandatory'))}}                                                    

                                            </div>
                                        </td>
                                    </tr> 
                                    
                               
                           <tr id="field_customer_oid" class="field hide dib_client dib_customer_related"><td class=""><div class="label"><span class="title">Customer</span></div></td><td>
                                                <div class="element">
                                                    
                                                    <input type="text" id="customer_name" class='form-control' name="customer_name" value=""   >
                                                    <input type="hidden" name="customer_id" id="customer_id" value=""  />
                                                    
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
                                                {{ Form::select('activity_insurer', [''=>'---- select user ----'] +$insurer, '',array('id' =>'activity_insurer','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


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
                                               
                                                {{ Form::select('activity_type', array(1 => 'Meeting',2=>'Visit',3=>'call',4=>'Task'),"1",array('id' =>'activity_type','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                  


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
                                                <input type="datetime-local" id="activity_start_date" name="activity_start_date" value="" autocomplete="off" maxlength="255" class='form-control'>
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
                                                 <input type="datetime-local" id="activity_end_date" name="activity_end_date" value="" autocomplete="off" maxlength="255" class='form-control'>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    
<!--                                    <tr id="field_user" class="field hide dib_customer_related dib_client">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Requests</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_request', [''=>'---- select request ----'] , '',array('id' =>'activity_request','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>-->
                                    
                                    
                                    
<!--                                    <tr id="field_user" class="field hide dib_customer_related dib_client">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Endorsement request</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_endorsement', [''=>'---- select endorsement ----'] , '',array('id' =>'activity_endorsement','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>
                                    -->
                                    
<!--                                    <tr id="field_user" class="field hide dib_customer_related dib_client">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Claims</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_claim', [''=>'---- select claim ----'] , '',array('id' =>'activity_claim','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>-->
                                    
                                    
                                   
                                    
<!--                                    <tr id="field_subject" class="field dib_task">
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
                                                <textarea class="note_add_entry full-width" name="activity_description" rows="10" wrap="soft" id="activity_description"></textarea>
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

<script id='edit_activity_status_template' type='text/template'>

        {{ Form::open(array('route' => array('editeventstatus'), 'name' => 'form_event_status_edit','id'=>'form_event_status_edit','files'=>'true' )) }}
				     <div class="col-lg-12">
                                <div class="card">
                          
                                    <div class="card-body card-block">
                                        <div class="form-group">
                                            <label for="company" class="form-control-label">Status</label>
                                           
                                         <select name="new_status" id="new_status"  class="form-control custom-select" required>
                                             <option value="">Select status....</option>
                                             <option value="2">Completed</option>
                                             <option value="3">Postponed</option>
                                             </select>   
                                   
                                            <input type="hidden" name="edit_activity_id" value='<%- editId %>' />
                                        </div>

                                        <div class="form-group" style="display:none" id="event_start_time">
                                            <label for="vat" class="form-control-label">Start time</label>
                                           <input type="datetime-local" id="activity_start_date" name="activity_start_date" value="" autocomplete="off" maxlength="255" class='form-control'>
                                        </div>   
                                        
                                        <div class="form-group" style="display:none" id="event_end_time">
                                            <label for="vat" class="form-control-label">End time</label>
                                             <input type="datetime-local" id="activity_end_date" name="activity_end_date" value="" autocomplete="off" maxlength="255" class='form-control'>
                                        </div> 
                                        <div class="form-group"  id="event_comment">
                                            <label for="vat" class="form-control-label">Comment</label>
                                            <textarea class="form-control full-width" name="activity_comment" rows="5" wrap="soft" ></textarea>
                                        </div> 
                                        
                                        
                                    </div>
                                </div>
                            </div>
                            {{Form::close()}}
			
</script>

@endsection

@section('customcss')
<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }} ">
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}"> 
 <link href="{{asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.css')}}" rel="stylesheet" type="text/css"/>
     <style>

               #form_activity  .bootstrap-select:not([class*=col-]):not([class*=form-control]):not(.input-group-btn) {
                  width: 649px;
               }   

        
    </style>


@endsection

@section('customscript') 
        
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>


<script src="{{ asset('js/dibcustom/customerscript.js') }}" type="text/javascript"></script>

    
@endsection

@section('pagescript') 
  <script src="{{asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.js')}}" type="text/javascript"></script>
 <script  src="{{asset('elitedesign/assets/node_modules/multiselect/js/jquery.multi-select.js')}}" type="text/javascript"></script>




<script>
    
    var columnDefs = [];
    var editor;
    var table_opt;
    var customerListTable;
    var selectedColumns =[];
    var iCount =0 ;
    var employeesdata = @json($employees);
    var currentUser = {{Auth::user()->id}}
        
    var requestData   = @json($requestDetails); 
    var endorsementReqData =  @json($endorsementReqDetails);
    var claimData =  @json($claimDetails);
    var roleArray = @json(Auth::user()->roles);
        
 columnDefs.push({"name": 'no:',  "targets": 0, data: function (row, type, val, meta) {
                            iCount = iCount+1;
                            var dataStr = iCount;
                            var subject =  dataStr;
                            row.sortData = dataStr;
                            row.displayData = "<a href='javascript:void(0)' onclick='View("+JSON.stringify(row)+")'>"+subject+"</a>"; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        columnDefs.push({"name": "Activitywith",  "targets": 1, data: function (row, type, val, meta) {
                            var subject = 'Client';
                            if(row['activity_with'] ==2) {
                              subject ='Insurer';  
                            }
                            row.sortData = row['activity_with'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
         columnDefs.push({"name": "Activitytype",  "targets": 2, data: function (row, type, val, meta) {
                            var subject = '';
                            if(row['activity_type'] ==1) {
                              subject ='Meeting';  
                            } else if(row['activity_type'] ==1) {
                               subject ='Visit';  
                            } else if(row['activity_type'] ==1) {
                              subject ='Call';   
                            } else {
                              subject ='Task';   
                            }
                            row.sortData = row['activity_type'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});            
                    
                    
        columnDefs.push({"name": 'Client',  "targets": 3,  data: function (row, type, val, meta) {
                            var subject = row['customername'] ;
                            row.sortData = row['customername'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
        columnDefs.push({"name": 'Insurer',  "targets": 4,  data: function (row, type, val, meta) {
                            var subject =  row['insurername'];
                            row.sortData = row['insurername'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});              
                    
        columnDefs.push({"name": 'starttime',  "targets": 5, data: function (row, type, val, meta) {
                       var subject = row['event_start_date'];
                           
                            
                           
                            row.sortData = row['event_start_date'] ;
                            row.displayData = subject ;                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});                
                    
        columnDefs.push({"name": 'endtime',  "targets": 6,  data: function (row, type, val, meta) {
                            var subject = row['event_end_date'];
                            row.sortData = row['event_end_date'] ;
                            row.displayData = subject ; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
                    columnDefs.push({"name": 'description',  "targets": 7,  data: function (row, type, val, meta) {
                            var subject =  row['description'];
                            row.sortData = row['description'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                     columnDefs.push({"name": 'createdby',  "targets": 8,  data: function (row, type, val, meta) {
                            var subject =  row['username'];
                            row.sortData = row['username'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    columnDefs.push({"name": 'Status',  "targets": 9,  data: function (row, type, val, meta) {
                            var subject =  row['activitystatus'];
                                                             
                            row.sortData = row['activitystatus'];
                            if(row['status'] ==1) {
                               row.displayData =' <span class="badge badge-warning badge-pill">'+ row['activitystatus']+'</span>' ; 
                            } else if(row['status'] ==2){
                              row.displayData =' <span class="badge badge-success badge-pill">'+ row['activitystatus']+'</span>' ; 
                            } else {
                               row.displayData =' <span class="badge badge-info badge-pill">'+ row['activitystatus']+'</span>' ; 
                            }
                                                       
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                        columnDefs.push({"name": 'result',  "targets": 10,  data: function (row, type, val, meta) {
                            var subject =  row['result'];
                            row.sortData = row['result'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
//                    columnDefs.push({"name": 'assignto',  "targets": 9, "width": "100%", "orderable": false, data: function (row, type, val, meta) {
//                            var subject =  '';
//                            if(row['assign_to'] !='') {
//                              var assignArray = $.parseJSON(row['assign_to']); 
//                            
//                              $.each(assignArray,function(key,name){
//                               
//                                if(name !=currentUser) {
//                                  subject= subject+employeesdata[name]+",";   
//                                 }
//                                  
//                               });
//                              
//                            }
//                            row.sortData = subject;
//                            row.displayData = subject;                           
//                            
//                            return row;
//                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});

    columnDefs.push({"name": 'result',  "targets": 11, "orderable": false, data: function (row, type, val, meta) {
                        
                            var link ='';
                            if(($.inArray("ROLE_TECHNICAL_MANAGER", roleArray ) > -1) || ($.inArray("ROLE_SALES_MANAGER", roleArray ) > -1) || ($.inArray("ROLE_FINANCE_MANAGER", roleArray )> -1) || ($.inArray("ROLE_OPERATION_MANAGER", roleArray )> -1) || row['created_by'] == currentUser) {
                               link = '<a class="edit_activity_status dib-cursor-style" data-edit-id="'+row['id']+'" ><span class="fas fa-edit text-blue" data-toggle="tooltip" title="" data-original-title="Edit appointment"></span></a>';
                                
                            }
                            
                           
                             row.displayData = link
                            return row;
                          
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
    
    $(function () {
        
                       
        
        
        tab1_opt = getOptVlaues();
                         tab1_opt.columnDefs = columnDefs;
                        tab1_opt.ajax = {
                            url: "{{ route('getactivitydetails') }}",
                            type: "GET",
                            cache: false,
                            data :''
                        }
                        @if($userId >0)
                          tab1_opt.ajax.data = {'userId':{{$userId}}};
       
                        @endif    
                       
                        //DATATABLE INITIALIZATION
                        customerListTable = $('#dib_event_list_table').DataTable(tab1_opt);
                        
                        $(document).off('click',"#customer_filter_submit");
                        $(document).on('click',"#customer_filter_submit",function(){
                           
                                                    tab1_opt = getOptVlaues();
                                                    tab1_opt.ajax = {
                                                        url: "{{route('activityfilter')}}",
                                                        type: "GET",
                                                        cache: false,
                                                        data: {
                                                                "formData": $('#dpib_event_filter').serializeArray()
                                                                
                                                            }
                                                    }
                        tab1_opt.columnDefs = columnDefs;
                        customerListTable = $('#dib_event_list_table').DataTable(tab1_opt);

                            
                        });
                        
                        $(document).on('click',"#filter_clear",function(){                           
                              window.location.replace( "{!! route('listactivity') !!}"); 
                            
                        });
                        
                        
                        
                        
                        
           $(document).on('click','#dpib_user_activity_add',function(){
                      
              $("#db_activity_createpopup").remove();
                        
                   
                        var template = _.template($("#activity_edit_template").html());      
                        
                        var result = template();
       
      
                $('body').append('<div id="db_activity_createpopup" title="Create activity" style="display:none" >'+result+' </div>');
                    
                         var dialogElement = $("#db_activity_createpopup");

                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Create": {
                            class: "primary btn waves-effect waves-light btn-rounded btn-success",
                            text:"Create",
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

        $('.selectpicker').selectpicker();
       
        $(".dib_customer_related").hide();
      
        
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
               var data = {'requestDetails':requestData[ui.item.value],'selectedreq':''};
              } else {
               var data = {'requestDetails':'','selectedreq':''};
            }
            var result = requesttemplate(data);
            $("#activity_request").html(result);

<!--           EnD request  ---->

<!--        Endorsement request  -->

            var endrequesttemplate = _.template($("#endorsement_template").html());   
            if(endorsementReqData[ui.item.value] !== undefined) {
               var data = {'endrequestDetails':endorsementReqData[ui.item.value],'selectedreq':''};
              } else {
               var data = {'endrequestDetails':'','selectedreq':''};
            }
            
            var result = endrequesttemplate(data);
            $("#activity_endorsement").html(result);

<!--           EnD request  ---->

<!--        Claim details  -->

            var claimtemplate = _.template($("#claim_template").html());  
            if(claimData[ui.item.value] !== undefined) {
                var data = {'claimDetails':claimData[ui.item.value],'selectedreq':''};                
            } else {
             var data = {'claimDetails':'','selectedreq':''};               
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
   });
                    }
                }); 
<!--                dialog function end-->
                    
                      
           })  ;
           
           $(document).off('change','#new_status');
 $(document).on('change','#new_status',function(){
    $("#event_start_time").hide();
    $("#event_end_time").hide();
    if($(this).val()==3) {
        $("#event_start_time").show();
        $("#event_end_time").show(); 
        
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
        
        $(document).off('click','.edit_activity_status');
    $(document).on('click','.edit_activity_status',function(){
    console.log($(this).data('editId'));
     var template = _.template($("#edit_activity_status_template").html());
        var data = {'editId':$(this).data('editId')};
         var dialogElement =$("#db_edit_activity_popup");
        var result = template(data);
        

            $("#db_edit_activity_popup").remove();
                $('body').append('<div id="db_edit_activity_popup" title="Change status" class="col-lg-12" >' + result + '</div>');
              
                $("#db_edit_activity_popup").dialog({
                                                            minWidth: 600,                                                            
                                                            modal:true,
                                                            buttons: {
                                                                    "Update": {
                                                                                class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                                text: "Save",                            
                                                                                click: function () {                               
                                                                                  if($("#new_status").val() !=''){
                                                                                   $("form#form_event_status_edit").submit();                             
                                                                                }
                                                                                }
                                                                               },
                                                                        "cancel": {
                                                                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                                    text: "Cancel",
                                                                           click:function(){  $(this).dialog("close"); }

                                                                        }
                                                            },
                                                            open:function() {
                                                            $('.modal-backdrop').remove();
                                                            //FORM.setDatePicker('.datefield');
                                                           
                                                            }
});
    });
    
    
                        
                   
                        
       
      
    });
    
     function getOptVlaues() {
                        var opt = {

                            language: {

                                paginate: {
                                    "first": '<i class="fa fa-angle-double-left"></i>',
                                    "last": '<i class="fa fa-angle-double-right"></i>',
                                    "next": '<i class="fa fa-angle-right"></i>',
                                    "previous": '<i class="fa fa-angle-left"></i>'
                                }
                            },
                            lengthMenu: [10, 20, 50, 100, 200],
                            paging: true,
                            scrollCollapse: true,
                            dom: "Blftip",
                            autoWidth: false,
                            stateSave: false,
                            stateDuration: 60 * 60 * 24,
                            responsive: true,
                            deferRender: true,
                            lengthChange: true,
                            pagination: true,
                            rowLength: true,
                            scrollX: true,
                            pagingType: 'full_numbers',
                            processing: true,
                            serverSide: false,
                            destroy: true,
                            order: [[5, "desc"]],
                            pageLength: 10,
                            displayLength: 10,
                            autoFill: false,
                            search: {
                                "search": ""
                            },

                            drawCallback: function (settings) {
                                //requestTable.columns.adjust().draw()
                            },
                            initComplete: function (settings, json) {
                               
                            },

                        };

                        return opt;
                    }
                    
     function View(data)
            {
               var assign = (data['assign_to'] !='') ? $.parseJSON(data['assign_to']):'' ;
               var activitydata = {'startdate':data['event_start_date'],'enddate':data['event_end_date'],'activityId':data['id'],'activitytitle': data['event_title'],'activitywith':data['activity_with'],'activitytype':data['activity_type'],'crmid':data['activity_type'],'erid':data['activity_type'],'claimId':data['claim_id'],'customerId':data['customerId'],'insurerId': data['insurer_id'],'description':data['description'],'customername':data['customername'],'insurername':data['insurername'],'requestno':data['crmReq'],'endorsenum':data['endReq'],'assignto':assign,'result':data['result']};
               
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