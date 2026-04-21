@extends('layouts.elite',['notificationCount'=>0 ] )
@section('headtitle')
<h3 class="text-blue bold">Payments</h3>
                     <div class="panel-heading">
        
        

            <ul class="panel-actions list-inline pull-right dib_head">

                                <li>
                                    <a class="large-size"  href='{!! route("paymentaddform") !!}'>
                                        <span class="icon-add fas fa-plus large-size" data-toggle="tooltip" title="Enter payments" data-original-title="Enter payments" ></span>
                                    </a>
                                </li>


            </ul>

        
       
    </div>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Filters</h4>
        <div class="alert alert-warning alert-block" style='display:none'>
                <button type="button" class="close" data-dismiss="alert">×</button>	
                <strong>Please select any period!!!!</strong>
        </div>

  
            {{ Form::open(array('route' => 'paymentfilter', 'name' => 'salesrequestfilter','id'=>'salesrequestfilter','class'=>'') ) }}
            
            
      

        
            <div class="form-group row">
                <label for="example-email-input" class="col-2 col-form-label">Policy</label>
                <div class="col-10">
                
            <input  class='form-control' name='policynumber' id="policynumber" value="{{ (isset($formData['policynumber']) && $formData['policynumber'] !='') ? $formData['policynumber'] :'' }}" >
                </div>
            </div>
            
           <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Entry date period</label>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['startdate']) && $formData['startdate'] !='' ) ? date('Y-m-d', strtotime($formData['startdate'])) :date('Y-m-d') }}" id="startdate" oninvalid="this.setCustomValidity('Must select a inception date range for process')" oninput="setCustomValidity('')" name='startdate' >
                </div>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['enddate']) && $formData['enddate'] !='' ) ? date('Y-m-d', strtotime($formData['enddate'])) :date('Y-m-d') }}" id="enddate" oninvalid="this.setCustomValidity('Must select a inception date range for process')" oninput="setCustomValidity('')" name='enddate' >
                </div>
                <div class="col-1">
                    <input class="form-control checkbox-custom-width" type="checkbox" value="1" id="inceptioncheck" {{ (isset($formData['inceptioncheck']) && $formData['inceptioncheck'] !='' ) ? 'checked' :'' }} name='inceptioncheck' >
                </div>
            </div>
            
            <div class="form-group row ui-widget">
                <label for="customer_name" class="col-2 col-form-label">Customer</label>
                <div class="col-10">
                    <input  class='form-control' name='search' id="customer_name" value="{{ (isset($formData['customerName']) && $formData['customerName'] !='') ? $formData['customerName'] :'' }}" >
                    <input type='hidden' name='customerId' id='customerId' value="{{ (isset($formData['customerId']) && $formData['customerId'] !='') ? $formData['customerId'] :0 }}" />
                    
                </div>

            </div> 
           

            <button type="submit" class="btn btn-success mr-2 btn-generate-report">Display</button>
            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('allpaymentlist')}}'>Cancel</button>

       {{ Form::close() }}
    </div>
</div>


@isset($paymentdetails)


<div class="card">
    <div class="card-body">
       
    
                                <!-- Tab panes -->
 <div class="tab-content tabcontent-border" style='width:100%;'>
        <div class="tab-pane active" id="home" role="tabpanel">                    
                                        
            <div class="auto-scroll" style='width:100%;padding-top:10px'>
                 <table class="table table-bordered table-striped dpib_policy_list color-table info-table"  style="width:100%">
                    <thead>
                        <tr>
                            <th style="width:15%" class="nowrap">Transaction date</th>
                            <th  style="width:4%">Policy</th>
                            <th style="" class="nowrap">Client</th>
                            <th style="width:4%" class="nowrap">Client code</th>
                            <th style="width:4%" class="nowrap">Account number</th>
                            <th style="width:4%" class="nowrap">Insurer</th>                           
                            <th  class="">Credit amount</th>
                            <th  class="">Description</th>
                            <th  class="">Invoice</th>
                            <th  class="" style="width:15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
           
                   </tbody>
                </table>
            </div>
        </div>
  
 </div>
</div>
</div>

@endisset

<script id='payment_edit_template' type='text/template'>
    
 {{ Form::open(array('route' => array('editpayment'), 'name' => 'form_payment_edit','id'=>'form_payment_edit','files'=>'true' )) }}

    <div class="dialogform">
    <table class="insly_dialogform">
        <tbody>

           <tr id="field_policy_details" class="field">
                <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Policy No:</span></div></td>
                <td><div class="element"> <input type="text" id="policy_number_1" name="policy_number" value="<%= policynumber %>" autocomplete="off" style="width: 100%"  error-message="Policy number is mandatory"  class='form-control dev_find_customer required' data-update="1" required>
                        
                    </div></td>
             </tr>


            <tr id="field_policy_installment_sum" class="field">
                <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Amount</span></div></td>
                <td><div class="element"><input type="text" id="policy_payment" name="policy_payment" value="<%= amount %>" autocomplete="off" style="width: 490px; width: 50%;" error-message="Payment amount is mandatory" class="numberfield currencyfield required" data-m-dec="2" required>
                    </div></td>
             </tr>
              
             


            <tr id="field_policy_installment_date" class="field" >
                <td class="">
                    <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Invoice date</span></div></td>
                <td><div class="element">
                        <input type="date" id="bill_date" name="bill_date" value="<%= paymentdate %>" maxlength="10" autocomplete="off" class="datefield required" error-message="Payment date is mandatory" style="margin-right: 0px !important" required >
                            
                       <input type="hidden" id="payment_id" name="payment_id" value="<%= paymentId %>"  > <div style="float: right; width: 40%; padding-left: 10px; padding-top: 9px; overflow: hidden"><div id="policy_installment_date_comment"></div>

                        </div></div></td>
            </tr>
            
           
            
                       <tr id="field_request_type" class="field">
                           
                          <td class="">
                    <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Customer name </span></div></td>
                <td>
                    <div class="element">
                  
                                                            <input type="text" id="policy_customer_1" name="policy_customer" value="<%= customername %>" autocomplete="off" style="width: 100%" maxlength="10" class='form-control required' error-message="Policy number is wrong!!!!"  disabled="disabled" >
                                                            <input type="hidden" id="policy_customer_id_1" name="policy_customer_id" value="<%= customerId %>" autocomplete="off" style="width: 100%"  class='form-control' >
                                                                <input type="hidden" id="policy_id_1" name="policy_id" value="<%= policyId %>" autocomplete="off" style="width: 100%"  class='form-control dev-policy-list'>
                                                           
            </div>
                            
                      </div></td>  
                           

                    </tr>
                    
           



        </tbody>
    </table>
</div>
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
    var columnDefs = [];
    var logUser = {{Auth::user()->id}};
    var roleArray = @json(Auth::user()->roles);
   $(function(){
       
       $("#salesrequestfilter" ).submit(function( event ) {

                                    var isValid = true;
                                    
//                                    if(!$('#inceptioncheck' ).is(":checked") && !$('#duedatecheck' ).is(":checked") && !$('#enddatecheck' ).is(":checked")){
//                                      isValid = false;  
//                                     $(".alert-warning").show();
//                                    }
                                                                                           if(isValid) {
                                                                                           return;
                                                                                          }
                                                event.preventDefault();
});
        
        
        
        
        
        
        
        
        $("#filterCancel").on('click',function(){
           
         window.location.href = "{!! route('allpaymentlist')  !!}";
           
       })



       
    @isset($paymentdetails)
    
   
                    columnDefs.push({"name": 'transactiondate',  "targets": 0, data: function (row, type, val, meta) {
                             row.sortData = row['transaction_date'] ;
                             
                             row.displayData =  (row['transaction_date'] != null) ? moment(row['transaction_date']).format('DD-MM-YYYY'):'' ;           
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    
                    columnDefs.push({"name": 'policy',  "targets": 1, data: function (row, type, val, meta) {
                            row.sortData = row['policy_number'];
                        row.displayData = row['policy_number'];                         
                           
                            return row;                    
                           
                  
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    columnDefs.push({"name": 'customer',  "targets":2, data: function (row, type, val, meta) {
              
                        row.sortData = row['customerName'];
                        row.displayData = row['customerName'];                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    columnDefs.push({"name": "clientId", "type":"date", "targets": 3, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['customer_id'];
                            row.sortData = row['customer_id'];
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});

                    columnDefs.push({"name": "accountnumber",  "targets": 4, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['account_number'];
                            row.sortData = row['account_number'];
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                     columnDefs.push({"name": "insurer",  "targets": 5, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['insurer_name'];
                            row.sortData = row['insurer_name'];
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                   
                    
                    columnDefs.push({"name": "credit",  "targets": 6, "orderable": true,data: function (row, type, val, meta) {
                             var subject =  parseFloat(row['credit_amount']).toFixed(2);
                            row.sortData = parseFloat(row['credit_amount']).toFixed(2);
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    columnDefs.push({"name": 'description',  "targets":7, data: function (row, type, val, meta) {
              
                        row.sortData = row['description'];
                        row.displayData = row['description'];                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                     columnDefs.push({"name": 'filename',  "targets":8, data: function (row, type, val, meta) {
              
                        row.sortData = row['file_name'];
                        var convertdate = moment(row['created_date']).format('DD-MM-YYYY');
                        var link ='';
                        if(row['file_name'] != null && row['file_name'] !=''){
                          var linkString = "<a href='{!! route('downloadmonthlyproduction',['##MONTH','1','##FILE',3]) !!}'>"+row['file_name']+"</a>";   
                        
                           link = linkString.replace("##MONTH", convertdate).replace("##FILE", row['file_name']);  
                        }
                        
                        
                        row.displayData =  link;
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    columnDefs.push({"name": 'action',  "targets":9, "orderable": false,data: function (row, type, val, meta) {
              
                        row.sortData = '';
                        var deleteUrl = '{{route("deletebalancesheetentry")}}';
                        var approveUrl ='{{route("approvepayment")}}';
                        var displayString = '';
                         let rawData =  row;
                       delete rawData['displayData'];
                       let allData ="'"+ JSON.stringify(rawData)+ "'";
                        
                        @if(in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles))
                         //delete
                          if(row['approved_status'] ==0)  { 
                            displayString ='<span  style="width:3px;height:10px;" class="dib-cursor-style dpib_crm_request_approve"  data-placement="left" data-toggle="tooltip" title="" data-original-title="Approve payment" approve-url="'+approveUrl+'" return-url="{!! route("allpaymentlist") !!}" approve-id="'+row['id']+'"><i class="mdi mdi-thumb-up-outline dib-cursor-style" ></i></span>';
                           displayString  = displayString + "<span style='width:5px;margin-left:5px;height:10px;' class='dpib_edit_payment dib-cursor-style' data-placement='left' data-toggle='tooltip'  data-original-title='Edit payment' delete-url='"+deleteUrl+"' return-url='{!! route('allpaymentlist') !!}' data-all="+allData+" ><i class='fas fa-edit text-success'></i></span>";
                           displayString = displayString +'<span  style="width:5px;margin-left:5px;height:10px;" class="dpib_crm_request_delete dib-cursor-style" data-placement="left" data-toggle="tooltip" title="" data-original-title="Delete payment" delete-url="'+deleteUrl+'" return-url="{!! route("allpaymentlist") !!}" delete-id="'+row['id']+'"><i class="fas fa-archive text-danger"></i></span>'; 
                        } 
                        
                        else {
                         
                            displayString ='<div  style="width:3px" class="dpib_crm_request_delete dib-cursor-style" data-placement="left" data-toggle="tooltip" title="" data-original-title="Delete payment" delete-url="'+deleteUrl+'" return-url="{!! route("allpaymentlist") !!}" delete-id="'+row['id']+'"><i class="fas fa-archive text-danger"></i></div>';   
                            displayString  = displayString + "<span style='width:5px;margin-left:5px;height:10px;' class='dpib_edit_payment dib-cursor-style' data-placement='left' data-toggle='tooltip'  data-original-title='Edit payment' delete-url='"+deleteUrl+"' return-url='{!! route('allpaymentlist') !!}' data-all="+allData+" ><i class='fas fa-edit text-success'></i></span>";
                        }
                             
                                   
                        @else
                            
                           if( row['created_by'] ==logUser &&  row['approved_status'] ==0)
                           {
//                             displayString = "<span style='width:5px;margin-left:5px;height:10px;' class='dpib_edit_payment dib-cursor-style' data-placement='left' data-toggle='tooltip'  data-original-title='Edit payment' delete-url='"+deleteUrl+"' return-url='{!! route('allpaymentlist') !!}' data-all='"+JSON.stringify(row)+"' ><i class='fas fa-edit text-success'></i></span>" ;   
//                             displayString  = displayString + '<div  style="width:3px" class="dpib_crm_request_delete dib-cursor-style" data-placement="left" data-toggle="tooltip" title="" data-original-title="Delete payment" delete-url="'+deleteUrl+'" return-url="{!! route("allpaymentlist") !!}" delete-id="'+row['id']+'"><i class="fas fa-archive text-danger"></i></div>';
                            
                             
                           displayString  =  "<span style='width:5px;margin-left:5px;height:10px;' class='dpib_edit_payment dib-cursor-style' data-placement='left' data-toggle='tooltip'  data-original-title='Edit payment' delete-url='"+deleteUrl+"' return-url='{!! route('allpaymentlist') !!}' data-all="+allData+"><i class='fas fa-edit text-success'></i></span>";
                           displayString = displayString +'<span  style="width:5px;margin-left:5px;height:10px;" class="dpib_crm_request_delete dib-cursor-style" data-placement="left" data-toggle="tooltip" title="" data-original-title="Delete payment" delete-url="'+deleteUrl+'" return-url="{!! route("allpaymentlist") !!}" delete-id="'+row['id']+'"><i class="fas fa-archive text-danger"></i></span>'; 
    }
                           
                        @endif    
                        
                        
                        
                        row.displayData = displayString;                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        
      complaintTable =   $('.dpib_policy_list').DataTable( {
                data: {!! $paymentdetails !!},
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
                order: [[0, "asc"]],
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
                dom: "Brtip"
     
    } ); 





    
          
    
    
    
    @endisset
    
      $("#customer_name").autocomplete({
  disabled: false,
   position: { my : "right top", at: "right bottom" },
      source: function( request, response ) {
        $.ajax( {
          url: '{!! route("seachcustomer",["customer"]) !!}',
          headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          dataType: "json",
          data: {
            search: request.term
          },
          success: function( data ) {
 
                    
                    
        response($.map(data, function (item)
                    {
                        return{
                            label: item.name,
                            value: item.id,
                            id:item.name
                           
                        }
                    }))

          }
        } );
      },
      minLength: 2,
      select: function( event, ui ) {
          $('#customer_name').val(ui.item.label); // display the selected text
          $('#customerId').val(ui.item.value);
           $('#customername').attr('selected-id',ui.item.value);
           $("#customerId").trigger('change');
   
   return false;
      }
    } );
    
    /******* Delete payment from the list ******/
     $(document).off('click','.dpib_crm_request_delete');
        $(document).on('click','.dpib_crm_request_delete',function() {
         
        var deleteUrl = $(this).attr('delete-url');
        var returnUrl = $(this).attr('return-url');
        var deleteId = $(this).attr('delete-id');
        $("#db_crm_endorsement_request_deletepopup").remove();
                $('body').append('<div id="db_crm_endorsement_request_deletepopup" title="Remove payment" style="display:none" > Do you really want to remove payment entry ?</div>');
                var dialogElement = $("#db_crm_endorsement_request_deletepopup");
                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Delete": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:'Delete',
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                $(".preloader").show(); 
                                 $.ajax({
                                 url: deleteUrl,
                                  headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                     type: "post",
                                data: {'deleteId': deleteId}


                               }).done(function (data) {
                                   $(".preloader").hide(); 
                                    if(data.status) {
                                     location.replace(returnUrl);
                                   }
                                       
                                  })
                               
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
                    }
                }); 
                    DIB.centerDialog();
    });
    
    
    /******* Approve payment from the list ******/
     $(document).off('click','.dpib_crm_request_approve');
        $(document).on('click','.dpib_crm_request_approve',function() {
         
        var approveUrl = $(this).attr('approve-url');
        var returnUrl = $(this).attr('return-url');
        var deleteId = $(this).attr('approve-id');
        $("#db_crm_endorsement_request_approvepopup").remove();
                $('body').append('<div id="db_crm_endorsement_request_approvepopup" title="Approve payment" style="display:none" > Do you really want to approve payment entry ?</div>');
                var dialogElement = $("#db_crm_endorsement_request_approvepopup");
                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Approve": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:'Approve',
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                 $(".preloader").show(); 
                                $.ajax({
                                 url: approveUrl,
                                  headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                     type: "post",
                                data: {'approveId': deleteId}


                               }).done(function (data) {
                                   $(".preloader").hide(); 
                                    if(data.status) {
                                     location.replace(returnUrl);
                                   }
                                       
                                  })
                               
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
                    }
                }); 
                    DIB.centerDialog();
    });
    
    
    
    
    
//     $(document).off('change', '#customerId');
//    $(document).on('change', '#customerId', function () {
//        $.ajax({
//            url: "{!! route('getpolicyaccountnumber') !!}",
//            headers: {
//                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//            },
//            type: "post",
//            data: {'customer_id': $(this).val(), 'selectedoption': '','activeFlag':true}
//
//        }).done(function (data) {
//            if (data.status) {
//                $("#policy").empty().html(data.optionstring);
//                $("#policy").val($("#policy").attr('selected_id'))
//            }
//
//        });
//
//    });
    
            <!--    Edit payment    --->
    $(document).off('click','.dpib_edit_payment');
    $(document).on('click','.dpib_edit_payment',function(){
        var template = _.template($("#payment_edit_template").html());      
//     var due_date = $(this).data('date');
//     var instalId = $(this).data('id');
//     var instaamount =$(this).data('amount');
//var allData = JSON.parse($(this).data('all'));
    
var allData = $(this).data('all');
    
        var data = {'customername':allData.customerName,'customerId':allData.customer_id,'paymentId':allData.id,'policynumber':allData.policy_number,'policyId':allData.policyId,'paymentdate':allData.transaction_date,'amount':allData.credit_amount};
         var dialogElement =$("#db_salesperson_add_popup");
        var result = template(data);
       
            $("#db_salesperson_add_popup").remove();
                $('body').append('<div id="db_salesperson_add_popup" title="Edit payment" class="col-lg-12" >' + result + '</div>');
              
                $("#db_salesperson_add_popup").dialog({
                                                            minWidth: 900,                                                            
                                                            modal:true,
                                                            height: 350,
                                                            buttons: {
                                                                    "Create": {
                                                                                class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                                text: "Edit",                            
                                                                                click: function () {                               
                                                                                 var isValid = true;
                                                                                        var errorMessage = "";
                                                                                               var i=0;
                                                                                               
                                                                                               
                                                                                               $("form#form_payment_edit .required:visible").each(function(){                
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
   
                                                                                               if($("#policy_payment").val()== 0 ) {
                                                                                                  errorMessage+="<b>Please enter payment amount</b><br/>";
                                                                                                  isValid = false; 
                                                                                                } 
                                                                                           if(isValid) {
                                                                                               $(".preloader").show(); 
                                                                                            $("form#form_payment_edit").submit();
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
                                                            FORM.setDatePicker("#form_payment_edit input:text.datefield");
                                                            }
});


    });
    
    
    
    
          $(document).off('blur', '.dev_find_customer');
        $(document).on('blur', '.dev_find_customer', function () {
            var updatenumber = $(this).data('update');
           
           if($.trim($(this).val()) !='') {
                       $.ajax({
            url: "{!! route('findcustomer') !!}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "post",
            data: {'policynumber': $(this).val()}

        }).done(function (data) {
            if (data.status) {
             
             $('#policy_customer_'+updatenumber).val(data.customerName);
              $('#policy_customer_id_'+updatenumber).val(data.customerId);
               $('#policy_id_'+updatenumber).val(data.policyId);
            } else {
            $('#policy_customer_'+updatenumber).val('');
              $('#policy_customer_id_'+updatenumber).val('');
               $('#policy_id_'+updatenumber).val('');
            
             }
            

        });  
               
           } 
          
             
        });
    
    
       
   });
   




</script>



@endsection