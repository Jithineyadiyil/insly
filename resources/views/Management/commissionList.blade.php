@extends('layouts.elite')


@section('content')

<div class="panel panel-default open card">
    <div class="panel-heading card-body">

        <h1 class="card-title">Commission details<small></small></h1> 
    </div>
    <div class="panel-body"> 
            <div class="auto-scroll" style='width:100%;'>
                <table class="table table-bordered table-striped dpib_policy_list color-table info-table" >
                           <thead>
                        <tr>
                            <th style="width: 2%"></th>
                            <th style="width: 5%" class="nowrap">Customer</th>
                            <th style="width: 5%" class="nowrap">Policy number</th>                      
                            <th  style="width: 5%" class="nowrap" >Product</th>
                            <th  style="width: 5%"  >Diamond commission</th>
                            <th  style="width: 5%" class="nowrap" >Sales person</th>
                            <th  style="width: 5%" >Sales commission</th> 
                            <th  style="width: 5%" >Assigned by</th> 
                            @if(in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles)) 
                            <th  style="width: 5%" >Reject reason</th> 
                            @endif
                            <th  class="nowrap" >Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        
           
                   </tbody>
                </table>
            </div>
        </div> 
    
</div>
<script id='policy_commission_template' type='text/template'>
     {{ Form::open(array('route' => array('updatesalesperson'), 'name' => 'form_salesperson_add','id'=>'form_salesperson_add','files'=>'true' )) }}
    <table class="insly-form" style="margin-top:25px">
                    <tbody>
                      
               <input type="hidden" name="selectedpolicy" id="selectedpolicy" value=""/>

                        <tr >
                            <td style="width:20%"> Sales person</td>
                            <td style="text-align: center">

                                {{ Form::select('user_details',  array(""=>"--- not set ---")+$userDetails, null,array('name'=>'person_sales_person','id' =>'person_sales_person','required'=>'required','class'=>'personfld form-control required','error-message' =>"Select one sale person","data-role"=>"sales_person","style"=>"width: 95%","data-intext"=>"internal" ))}}     

                            </td>
                            
                        </tr>


                       
                    </tbody>
                </table>
                 {{ Form::close() }}   
    
    </script>
    
    <script id='policy_issued_template' type='text/template'>
    
 {{ Form::open(array('route' => array('approvesaleperson','##POLID##'), 'name' => 'form_policy_status_change','id'=>'form_policy_status_change','files'=>'true' )) }}

    <div class="dialogform"><table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_request_type" class="field">
                   
                        <td>
                            Do you really want to approve policy sales person?
                    
                                <input type='hidden' name='managerflag' id="managerflag" value="">
                                    
                            
                        </td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}   
    
    
</script>

    <script id='multiple_policy_issued_template' type='text/template'>
    
 {{ Form::open(array('route' => array('approvemultiplesaleperson'), 'name' => 'form_policy_commission_approve','id'=>'form_policy_commission_approve','files'=>'true' )) }}

    <div class="dialogform"><table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_request_type" class="field">
                                        
                        <td colspan="2">
                            Do you really want to approve policy sales person?
                    
                               <input type='hidden' name='selectedpolicies' id="selectedpolicies"  value="">
                                   @if (in_array('ROLE_MANAGEMENT_ADMIN', Auth::user()->roles))
                                   <input type='hidden' name='approvedBy' id="approvedBy"  value="2">
                                   @else
                                   <input type='hidden' name='approvedBy' id="approvedBy"  value="1">
                                   @endif
                                    
                            
                        </td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}   
    
    
</script>


<script id='multiple_saleperson_rejected_template' type='text/template'>
    
 {{ Form::open(array('route' => array('rejectmultiplesaleperson'), 'name' => 'form_multiple_policy_reject','id'=>'form_multiple_policy_reject','files'=>'true' )) }}

    <div class="dialogform">
    <table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_reject_reason" class="field">
                  
                        <td>
                            
                           Reject reason
                               
                                    <input type="hidden" id="selecteddisapprovepolicies" name="selecteddisapprovepolicies" value=""  >
                 
                        </td>
                        <td>
                            <div class="element"><textarea id="reject_reason" name="multiple_reject_reason" wrap="soft" rows="4" autocomplete="off" maxlength="255" class="editor col-md-12 form-control" required error-message="Reject reason is mandatory"></textarea>
<span id="error-message" style="display:none">Reject reason is mandatory</span></div>

                            <td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}   
    
    
</script>

<script id='saleperson_rejected_template' type='text/template'>
    
 {{ Form::open(array('route' => array('rejectsaleperson'), 'name' => 'form_policy_reject','id'=>'form_policy_reject','files'=>'true' )) }}

    <div class="dialogform">
    <table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_reject_reason" class="field">
                  
                        <td>
                            
                           Reject reason
                               
                                    <input type="hidden" id="reject_policyId" name="reject_policy_id" value="<%- policyId %>"  >
                 
                        </td>
                        <td>
                            <div class="element"><textarea id="reject_reason" name="reject_reason" wrap="soft" rows="4" autocomplete="off" maxlength="255" class="editor col-md-12 form-control" required error-message="Reject reason is mandatory"></textarea>
<span id="error-message" style="display:none">Reject reason is mandatory</span></div>

                            <td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}   
    
    
</script>



 


@endsection

 		
 @section('customcss')
<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }} ">
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}"> 
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/dataTable.select.min.css') }}"> 



@endsection

   @section('customscript') 
        
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTable.select.min.js') }}"></script>

<script src="{{ asset('js/global/datatable/moment.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/global/datatable/datetime.js') }}" type="text/javascript"></script>
    
@endsection

 @section('pagescript') 
       
<script>
    var columnDefs = []
    var policyTable = ''


   $(function(){
    var i =0;
        columnDefs.push({"name": 'customer',  "orderable": false,"targets": i++, data: function (row, type, val, meta) {
                
                           
                            row.displayData = '<input type="checkbox" name="policyIds[]"  value="'+row['salescomId']+'" data-policy-id="'+row['id']+'">'; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
        columnDefs.push({"name": 'customer',  "targets": i++, data: function (row, type, val, meta) {
                
                            var urlString = '{!! route("customeroverview",["##CID"]) !!}';
                            var clink = urlString.replace("##CID", row['customer_id']);
                            
                            var subject =    "<a href='"+clink+"'>"+ row['customerName']+"</a>";
                            row.sortData = row['customerName'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        columnDefs.push({"name": 'policyno',  "targets": i++, data: function (row, type, val, meta) {
                
                            var urlString = '{!! route("policyoverview",["##RID"]) !!}';
                            var link = urlString.replace("##RID", row['id']);
                            
                            var subject =   (row['policy_number'] !==null) ? "<a href='"+link+"'>"+ row['policy_number']+"</a>": "<a href='"+link+"'>"+"---not issued---"+"</a>";
                            row.sortData = row['policy_number'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
        columnDefs.push({"name": 'product',  "targets": i++, "orderable": false, data: function (row, type, val, meta) {
                            var subject =row['product'] ;
                            row.sortData = row['product'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
        columnDefs.push({"name": 'diamond',  "targets": i++, "orderable": false, data: function (row, type, val, meta) {
                            var subject =  row['commision'];
                            row.sortData = row['commision'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        columnDefs.push({"name": 'salesperson',  "targets": i++, "orderable": true, data: function (row, type, val, meta) {
                            var subject =  row['salesperson'];
                            row.sortData = row['salesperson'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
                    
                    
        columnDefs.push({"name": 'salescommission',  "targets": i++, data: function (row, type, val, meta) {
                       var subject = (row['commission'] > 0)  ?  row['commission']:0;
                           
                            
                            
                           // newString = (objectString !='') ? objectString.slice(0, -1) :'' ;
                            row.sortData = subject;
                            row.displayData = subject;                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                        
    columnDefs.push({"name": 'assignedbyperson',  "targets": i++, data: function (row, type, val, meta) {
                       var subject = (row['assignedbyperson'] != '')  ?  row['assignedbyperson']:'';
                           
                            
                            
                           // newString = (objectString !='') ? objectString.slice(0, -1) :'' ;
                            row.sortData = subject;
                            row.displayData = subject;                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                        
                       @if(in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles))  
                         columnDefs.push({"name": 'rejectreason',  "targets": i++, data: function (row, type, val, meta) {
                       var subject =   row['rejectReason'];
                           
                            
                            
                           // newString = (objectString !='') ? objectString.slice(0, -1) :'' ;
                            row.sortData = subject;
                            row.displayData = subject;                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                        @endif
                    
        columnDefs.push({"name": 'action',  "targets": i++, "orderable": false, data: function (row, type, val, meta) {
               if( row['approved_status'] ==0 || row['approved_status'] ==3) {
                 row.displayData = '<a class="dib-cursor-style dpib_policy_commission_accept"  manager-flag="1" policy_id =' + row['salescomId'] +  'data-toggle="tooltip" title="" data-original-title="Approve" data-placement="left" data-container=".panel-body"><span class="mdi mdi-thumb-up-outline" ></span></a>'+'<a class="dib-cursor-style dpib_salesperson_update"  data-policy-id =' + row['salescomId'] + ' data-toggle="tooltip" data-placement="left" title="" data-original-title="Edit saleperson" style="margin-left:10px" data-container=".panel-body"><span class="fas fa-edit text-blue"></span></a>';  
               } else if(row['approved_status'] ==1) {
                row.displayData = '<a class="dib-cursor-style dpib_policy_commission_accept"  manager-flag="2" policy_id =' + row['salescomId'] + ' data-toggle="tooltip" title="" data-original-title="Approve" data-placement="left" data-container=".panel-body"><span class="mdi mdi-thumb-up-outline" ></span></a>'+'<a class="dib-cursor-style dpib_salesperson_reject"  policy_id =' + row['salescomId'] + ' data-toggle="tooltip" data-placement="left" title="" data-original-title="Disapprove saleperson" style="margin-left:10px" data-container=".panel-body"><span class="mdi mdi-thumb-down-outline text-danger"></span></a>';  
               } else {
               row.displayData ='';
               }              
        
                            
    return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
        
       
      policyTable =   $('.dpib_policy_list').DataTable( {
                data: {!! $commissionData !!},
                autoWidth: true,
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
                order: [[4, "desc"]],
                pageLength: 10,
                displayLength: 10,
                autoFill: false,
                search: false,
                columnDefs:columnDefs,
                select: {
            style:    'os',
            selector: 'td:first-child'
        },
                language: {

                                paginate: {
                                    "first": '<i class="fa fa-angle-double-left"></i>',
                                    "last": '<i class="fa fa-angle-double-right"></i>',
                                    "next": '<i class="fa fa-angle-right"></i>',
                                    "previous": '<i class="fa fa-angle-left"></i>'
                                }
                            },
                dom: '<"toolbar">Bfrtip'
     
    } ); 
      @if (in_array('ROLE_MANAGEMENT_ADMIN', Auth::user()->roles))
     $("div.toolbar").html('<select name="action_type" style="margin-top:17px;position:absolute;width:150px;background-color: #fec1077a;" class="custom-select dib_action_select"> <option value="">--Actions--</option><option value="1">Approve</option><option value="2">Reject</option></select>');
   @else
   $("div.toolbar").html('<select name="action_type" style="margin-top:17px;position:absolute;width:150px;background-color: #fec1077a;" class="custom-select dib_action_select"> <option value="">--Actions--</option><option value="1">Approve</option></select>');
   @endif
                                                                    
        //Update salesperson details
     $(document).off('click','.dpib_salesperson_update');
    $(document).on('click','.dpib_salesperson_update',function(){
        var template = _.template($("#policy_commission_template").html());      
        var policyId = $(this).data('policyId');
        
        var data = {};
         var dialogElement =$("#db_salesperson_add_popup");
        var result = template(data);

            $("#db_salesperson_add_popup").remove();
                $('body').append('<div id="db_salesperson_add_popup" title="Update salesperson" class="col-lg-12" >' + result + '</div>');
              
                $("#db_salesperson_add_popup").dialog({
                                                            minWidth: 900,                                                            
                                                            modal:true,
                                                            height: 300,
                                                            buttons: {
                                                                    "Create": {
                                                                                class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                                text: "Update",                            
                                                                                click: function () {                               
                                                                                 var isValid = true;
                                                                                        var errorMessage = "";
                                                                                               var i=0;
                                                                                               
                                                                                               
                                                                                               $("form#form_salesperson_add .required:visible").each(function(){                
                                                                                                if($(this).val()=='') {
                                                                                                   isValid = false; 
                                                                                                   $(this).parent('.form-group').addClass('error');
                                                                                                   if( i==0 ) {
                                                                                                    errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                                                                                                    i++;
                                                                                                   }
                                                                                                   errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"

                                                                                                } else {
                                                                                                   $(this).removeClass('error'); 
                                                                                                }
                                                                                               });

                                                                                          
                                                                                           if(isValid) {
                                                                                               $(".preloader").show(); 
                                                                                                $("form#form_salesperson_add").submit();
                                                                                           } else {
                                                                                             DIB.alert(errorMessage,'Error!!!!');    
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
                                                             $("#person_sales_person").select2({dropdownParent: $("#db_salesperson_add_popup")});
                                                             $("#selectedpolicy").val(policyId);
                                                            }
});


    });
    
<!--    approve sales person-->
    
     $(document).off('click', '.dpib_policy_commission_accept');
        $(document).on('click', '.dpib_policy_commission_accept', function () {
            var policyId = $(this).attr('policy_id');
            var managerflag = $(this).attr('manager-flag');
         
                var template = _.template($("#policy_issued_template").html());
                var result = template();
                $("#db_policy_change_status_popup").remove();
                var replaceHtml = result.replace('##POLID##',policyId);
                $('body').append('<div id="db_policy_change_status_popup" title="Approve commission" style="display:none" >' + replaceHtml + '</div>');
                var dialogElement = $("#db_policy_change_status_popup");
                dialogElement.dialog({
                    width: 900,                    
                    modal: true,
                    buttons: {
                        "Activate": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:'Activate',
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                              
                                     $(".preloader").show(); 
                                    $("form#form_policy_status_change").submit();
                                 
                                
                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                             text:'Cancel',
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    },
                        
                        open:function() {
                                   $("#managerflag").val(managerflag);
                        }
                    
                });
                DIB.centerDialog();
           
       
        });
        
<!--        Reject salesperson by management-->
        
     $(document).off('click','.dpib_salesperson_reject');
    $(document).on('click','.dpib_salesperson_reject',function(){   
    
     var template = _.template($("#saleperson_rejected_template").html());
     
                var result = template({'policyId':$(this).attr('policy_id')});
                $("#db_policy_issued_popup").remove();
                $('body').append('<div id="db_policy_issued_popup" title="Reject sales person" style="display:none" >' + result + '</div>');
                var dialogElement = $("#db_policy_issued_popup");
                dialogElement.dialog({
                    width: 900,
                   
                    modal: true,
                    buttons: {
                        "Reject": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:"Reject",
                            click: function () {
                               $("#field_reject_reason").find('.element').removeClass('has-danger');
                               $("#error-message").hide();

                                if($.trim($("#reject_reason").val()) =='') {
                                    $("#field_reject_reason").find('.element').addClass('has-danger');
                                    $("#error-message").show();
                                
                                    return false;
                                }
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));                                
                                    
                                    $("form#form_policy_reject").submit();
                                  
                                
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
                    }
                });
                DIB.centerDialog();
                
       
            });
    


    
     $(document).off('change','.dib_action_select');
    $(document).on('change','.dib_action_select',function(){ 
        var selectedIds = [];
          if($(this).val() !='' && $('input[name="policyIds[]"]:checked').length >=1 ) {
             $('input[name="policyIds[]"]:checked').each(function(index) {
                   selectedIds[index] =  $(this).val();
            });
            
            <!-- APPROVE CASE  -->
            
            if($(this).val() ==1) {

               var template = _.template($("#multiple_policy_issued_template").html());
                var result = template();
                $("#db_policy_change_status_popup").remove();

                $('body').append('<div id="db_policy_change_status_popup" title="Approve commission" style="display:none" >' + result + '</div>');
                var dialogElement = $("#db_policy_change_status_popup");
                dialogElement.dialog({
                    width: 900,                    
                    modal: true,
                    buttons: {
                        "Yes": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:'Yes',
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                              
                                     $(".preloader").show(); 
                                    $("form#form_policy_commission_approve").submit();
                                 
                                
                            }
                        },
                        "No": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                             text:'No',
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    },
                        
                        open:function() {
                                   $("#selectedpolicies").val(JSON.stringify(selectedIds));
                        }
                    
                });
                DIB.centerDialog();
           
            } else {
               <!-- DISAPPROVE CASE  -->
               var template = _.template($("#multiple_saleperson_rejected_template").html());
                var result = template();
                $("#db_policy_change_status_popup").remove();

                $('body').append('<div id="db_policy_change_status_popup" title="Reject sales person" style="display:none" >' + result + '</div>');
                var dialogElement = $("#db_policy_change_status_popup");
                dialogElement.dialog({
                    width: 900,                    
                    modal: true,
                    buttons: {
                        "Yes": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:'Yes',
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                              
                                     $(".preloader").show(); 
                                    $("form#form_multiple_policy_reject").submit();
                                 
                                
                            }
                        },
                        "No": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                             text:'No',
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    },
                        
                        open:function() {
                                   $("#selecteddisapprovepolicies").val(JSON.stringify(selectedIds));
                        }
                    
                });
                DIB.centerDialog();
               
            }
            
            }

        });
    
       
   });
  


</script>
@endsection