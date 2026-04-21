@extends('layouts.elite',['notificationCount'=>$notificationCount ] )


@section('content')
<div class="panel panel-default open card">
    <div class="panel-heading card-body">

        

        <h1 class="card-title">{{$title}}<small></small></h1> 
    </div>
    <div class="panel-body"> 
            <div class="auto-scroll" style='width:100%;'>
                <table class="table table-bordered table-striped dpib_endorsement_list color-table info-table" >
                    <thead>
                        <tr>
                            <th style="width: 5%" class="nowrap">Endorsement number</th>             
                             <th style="width: 10%" class="nowrap">Policy</th>   
                            
                            <th style="width: 40%" class="nowrap">Customer</th>
                            <th>Insurance</th>
                            <th>Type</th>
                            <th style="width: 20%" class="nowrap">Issue date</th> 
                           
                            <th  class="nowrap" >Due date</th>
                            <th  class="nowrap" >Amount</th>
                             <th  class="nowrap" >Vat</th>
                            <th  class="nowrap" >Vat amount</th>
                            <th  class="nowrap" >Total Amount</th>  
                            <th>Added by</th>
                            <th>Status</th>
                            
                           @if($status ==0)
                            <th  style="width:15%" class="nowrap" >Action</th>
                            @endif
                            
                        </tr>
                    </thead>
                    <tbody>
           
                   </tbody>
                </table>
            </div>
        </div> 

</div>



<script id='endorsement_issued_template' type='text/template'>
    
 {{ Form::open(array('route' => array('issueendorsement'), 'name' => 'form_endorsement_issue','id'=>'form_endorsement_issue','files'=>'true' )) }}

    <div class="dialogform"><table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_request_type" class="field">
                  
                        <td>
                            
                            Do you really want to issue endorsement?.
                                <input type='hidden' name='endorsement_id' value="<%- endorsementId %>">
                                    <input type="hidden" id="policyId" name="endorsement_policy_id" value="<%- policyId %>"  >
                 
                        </td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}   
    
    
</script>

<script id='endorsement_rejected_template' type='text/template'>
    
 {{ Form::open(array('route' => array('rejectendorsement'), 'name' => 'form_endorsement_reject','id'=>'form_endorsement_reject','files'=>'true' )) }}

    <div class="dialogform"><table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_reject_reason" class="field">
                  
                        <td>
                            
                           Reject reason
                                <input type='hidden' name='reject_endorsement_id' value="<%- endorsementId %>">
                                    <input type="hidden" id="reject_policyId" name="reject_endorsement_policy_id" value="<%- policyId %>"  >
                 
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


@endsection

@section('customscript') 
        
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('js/global/datatable/moment.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/global/datatable/datetime.js') }}" type="text/javascript"></script>

    
@endsection

@section('pagescript') 
     
<script>
    var columnDefs =[] , 
    columnDefs1 = [];
  
    var endorsementlistTable = '';
    var approvedendorsementlistTable ='';
    var roleArray = @json(Auth::user()->roles);
   $(function(){
    
          columnDefs.push({"name": 'enorsenumber',  "targets": 0, data: function (row, type, val, meta) {
                        
                            var urlString = '{!! route("overviewendorsement",["##EID"]) !!}';
                            var link = urlString.replace("##EID", row['id']);
                            var linkFlag = true; 
                        
                            var subject = "<a href='"+link+"'>"+ row['endorsement_number']+"</a>";

                          
                            row.sortData = row['endorsement_number'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        columnDefs.push({"name": 'policynumber',  "targets": 1, data: function (row, type, val, meta) {
                            var urlString = '{!! route("overviewendorsement",["##RID"]) !!}';
                            var link = urlString.replace("##RID", row['id']);
                            var subject = (row['policy_number'] !==null) ? row['policy_number']: "---not issued---";
                            var subject =   (row['policy_number'] !==null) ? "<a href='"+link+"'>"+ row['policy_number']+"</a>": "<a href='"+link+"'>"+"---not issued---"+"</a>";
                            row.sortData = row['policy_id'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 

columnDefs.push({"name": "customer",  "targets": 2, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['customerName'];
                            row.sortData = row['customerName'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});


columnDefs.push({"name": "insurance",  "targets": 3, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['insurer_name'];
                            row.sortData = row['insurer_name'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});




        columnDefs.push({"name": "endorse_type",  "targets": 4, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['typeString'];
                            row.sortData = row['typeString'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        columnDefs.push({"name": 'issueDate',  "targets": 5, "orderable": true, data: function (row, type, val, meta) {
                            var subject =row['formatted_issueDate'] ;
                            row.sortData = row['issue_date'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
        columnDefs.push({"name": 'due_date',  "targets": 6, "orderable": true, data: function (row, type, val, meta) {
                            var subject = (row['due_date'] !=null) ? moment(row['due_date']).format('DD.MM.YYYY'):'-';
                            row.sortData = (row['due_date'] !=null) ? moment(row['due_date']).format('DD.MM.YYYY'):'-';
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});   
                 columnDefs.push({"name": 'sum',  "targets": 7, data: function (row, type, val, meta) {
              
                        row.sortData = parseFloat(row['amount']).toFixed(2);
                        row.displayData = parseFloat(row['amount']).toFixed(2);                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});          
                    
        columnDefs.push({"name": 'vat',  "targets": 8, "orderable": true, data: function (row, type, val, meta) {
                            var subject =  row['vat_percentage'];
                            row.sortData = row['vat_percentage'];
                            row.displayData = row['vat_percentage']+'%';                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        columnDefs.push({"name": 'vatAmount',  "targets": 9, "orderable": true, data: function (row, type, val, meta) {
                            var subject =  parseFloat(row['vat_amount']).toFixed(2);
                            row.sortData = parseFloat(row['vat_amount']).toFixed(2);
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                   
      columnDefs.push({"name": 'totalAmount',  "targets": 10, "orderable": true, data: function (row, type, val, meta) {
                             var subject = (parseFloat(row['amount'])+parseFloat(row['vat_amount'])).toFixed(2);
                            row.sortData = (parseFloat(row['amount'])+parseFloat(row['vat_amount'])).toFixed(2);
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
    columnDefs.push({"name": 'addedby',  "targets": 11, "orderable": true, data: function (row, type, val, meta) {
                            var subject =  row['createdby'];
                            row.sortData = row['createdby'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});               
                    
                    
                    
                    
                    
     columnDefs.push({"name": 'status',  "targets": 12, "orderable": true, data: function (row, type, val, meta) {
                            var subject =  row['statusString'];
                            row.sortData = row['endorsement_status'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});             
                    
                    
   @if($status ==0)
                    
      columnDefs.push({"name": 'actions',  "targets": 13, "orderable": false, data: function (row, type, val, meta) {
                            row.displayData = '<a class="dib-cursor-style dpib_endorsement_edit" endorsement_id=' + row['id'] + ' policy_id =' + row['policy_id'] + ' ><span class="mdi mdi-thumb-up-outline" data-toggle="tooltip" title="" data-original-title="Activate endorsement" data-placement="left"></span></a><a class="dib-cursor-style dpib_endorsement_reject" endorsement_id=' + row['id'] + ' policy_id =' + row['policy_id'] + ' style="margin-left:10px"><span class="mdi mdi-thumb-down" data-toggle="tooltip" data-placement="left" title="" data-original-title="Reject endorsement"></span></a>' ;
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                        
                        
   @endif         
       
      endorsementlistTable =   $('.dpib_endorsement_list').DataTable( {
                data: {!! $endorsementDetails !!},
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
                order: [[3, "desc"]],
                pageLength: 10,
                displayLength: 10,
                autoFill: false,
                search: false,
                columnDefs:columnDefs,
                language: {

                                paginate: {
                                    "first": '<i class="fa fa-angle-double-left"></i>',
                                    "last": '<i class="fa fa-angle-double-right"></i>',
                                    "next": '<i class="fa fa-angle-right"></i>',
                                    "previous": '<i class="fa fa-angle-left"></i>'
                                }
                            },
                dom: "Blftip"
     
    } ); 
    

    
    
    
    
    
    
    
    
     $(document).off('click','.dpib_endorsement_edit');
    $(document).on('click','.dpib_endorsement_edit',function(){   
    
     var template = _.template($("#endorsement_issued_template").html());
     
                var result = template({'endorsementId':$(this).attr('endorsement_id'),'policyId':$(this).attr('policy_id')});
                $("#db_endorsement_issued_popup").remove();
                $('body').append('<div id="db_endorsement_issued_popup" title="Issue policy endorsement" style="display:none" >' + result + '</div>');
                var dialogElement = $("#db_endorsement_issued_popup");
                dialogElement.dialog({
                    width: 900,
                   
                    modal: true,
                    buttons: {
                        "Issue": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:"Issue",
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                                    $("#endorsement_number").removeClass('error');
                                    $("form#form_endorsement_issue").submit();
                                    $("#endorsement_number").removeClass('error');
                                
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

     $(document).off('click','.dpib_endorsement_reject');
    $(document).on('click','.dpib_endorsement_reject',function(){   
    
     var template = _.template($("#endorsement_rejected_template").html());
     
                var result = template({'endorsementId':$(this).attr('endorsement_id'),'policyId':$(this).attr('policy_id')});
                $("#db_endorsement_issued_popup").remove();
                $('body').append('<div id="db_endorsement_issued_popup" title="Reject policy endorsement" style="display:none" >' + result + '</div>');
                var dialogElement = $("#db_endorsement_issued_popup");
                dialogElement.dialog({
                    width: 900,
                   
                    modal: true,
                    buttons: {
                        "Issue": {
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
                                    
                                    $("form#form_endorsement_reject").submit();
                                  
                                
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
            
          
   
       
   });



</script>
@endsection