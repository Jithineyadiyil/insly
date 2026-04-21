@extends('layouts.elite',['notificationCount'=>0 ] )
@section('headtitle')
<h3 class="text-blue bold">Open balance entry </h3>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Filters</h4>
        <div class="alert alert-warning alert-block" style='display:none'>
                <button type="button" class="close" data-dismiss="alert">×</button>	
                <strong>Please select any period!!!!</strong>
        </div>
  
            {{ Form::open(array('route' => 'openbalancefilter', 'name' => 'salesrequestfilter','id'=>'salesrequestfilter','class'=>'') ) }}
            
            <div class="form-group row ui-widget">
                <label for="customer_name" class="col-2 col-form-label">Customer</label>
                <div class="col-10">
                    <input  class='form-control' name='search' id="customer_name" value="{{ (isset($formData['customerName']) && $formData['customerName'] !='') ? $formData['customerName'] :'' }}">
                    <input type='hidden' name='customerId' id='customerId' value="{{ (isset($formData['customerId']) && $formData['customerId'] !='') ? $formData['customerId'] :0 }}" />
                    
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

        
                 <div class="form-group row">
                <label for="example-email-input" class="col-2 col-form-label">Policy</label>
                <div class="col-10">
                
                   <select id="policy" name="policynumber" selected_id="" class='form-control' required="required">
                                                <option value=''>--- Select policy---</option>
                                                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-success mr-2 btn-generate-report">Display</button>
            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('openbalancelist')}}'>Cancel</button>

       {{ Form::close() }}
    </div>
</div>


@isset($openbalancedetails)


<div class="card">
    <div class="card-body">
           <div class="panel-heading">
        
        

            <ul class="panel-actions list-inline pull-right dib_head" >

                                <li ><a class="large-size"  href='{!! route("openbalanceentryform") !!}'><span class="icon-add fas fa-plus large-size" data-toggle="tooltip" title="Enter openbalance" data-original-title="Enter openbalance" ></span></a></li>


            </ul>

        
       
    </div> 
    
                                <!-- Tab panes -->
 <div class="tab-content tabcontent-border" style='width:100%;'>
        <div class="tab-pane active" id="home" role="tabpanel">                    
                                        
            <div class="auto-scroll" style='width:100%;padding-top:10px'>
                 <table class="table table-bordered table-striped dpib_policy_list color-table info-table"  style="width:100%">
                    <thead>
                        <tr>
                            <th style="width:15%" class="nowrap">Entry date</th>
                            <th  style="width:4%">Policy</th>
                             <th style="" class="nowrap">Client</th>
                            <th style="width:4%" class="nowrap">Client code</th>
                            <th style="width:4%" class="nowrap">Account number</th>
                            <th style="width:4%" class="nowrap">Insurer</th>
                            <th  style="width:4%">Debit amount</th>
                            <th  class="">Credit amount</th>
                            <th  class="">Description</th>
                            <th  class="">Action</th>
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
    var columnDefs1 = [];
    var columnDefs2 = [];
    
    var complaintTable;
    var endorsementTable = '';
    var allProductionTable = '';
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
           
         window.location.href = "{!! route('collectionfilterform')  !!}";
           
       })



       
    @isset($openbalancedetails)
    
   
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
                    columnDefs.push({"name": 'debit',  "targets": 6, "orderable": false, data: function (row, type, val, meta) {
                            var subject =  parseFloat(row['debit_amount']).toFixed(2);
                            row.sortData = parseFloat(row['debit_amount']).toFixed(2);             
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    columnDefs.push({"name": "credit",  "targets": 7, "orderable": true,data: function (row, type, val, meta) {
                             var subject =  parseFloat(row['credit_amount']).toFixed(2);
                            row.sortData = parseFloat(row['credit_amount']).toFixed(2);
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    columnDefs.push({"name": 'description',  "targets":8, data: function (row, type, val, meta) {
              
                        row.sortData = row['description'];
                        row.displayData = row['description'];                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
                    columnDefs.push({"name": 'action',  "targets":9, "orderable": false,data: function (row, type, val, meta) {
              
                        row.sortData = '';
                         var deleteUrl = '{{route("deletebalancesheetentry")}}';
                        row.displayData = '<div  style="width:5px" class="dpib_crm_request_delete dib-cursor-style" data-placement="left" data-toggle="tooltip" title="" data-original-title="Delete open balance" delete-url="'+deleteUrl+'" return-url="{!! route("openbalancelist") !!}" delete-id="'+row['id']+'"><i class="fas fa-archive text-danger"></i></div>';                                                 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        
      complaintTable =   $('.dpib_policy_list').DataTable( {
                data: {!! $openbalancedetails !!},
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
                dom: "Blftip"
     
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
    
   $(document).off('click','.dpib_crm_request_delete');
        $(document).on('click','.dpib_crm_request_delete',function() {
         
        var deleteUrl = $(this).attr('delete-url');
        var returnUrl = $(this).attr('return-url');
        var deleteId = $(this).attr('delete-id');
        $("#db_crm_endorsement_request_deletepopup").remove();
                $('body').append('<div id="db_crm_endorsement_request_deletepopup" title="Remove open balance entry" style="display:none" > Do you really want to remove openbalance entry ?</div>');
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
                                 $.ajax({
                                 url: deleteUrl,
                                  headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                     type: "post",
                                data: {'deleteId': deleteId}


                               }).done(function (data) {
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
    
        
  $(document).off('change', '#customerId');
    $(document).on('change', '#customerId', function () {
        $.ajax({
            url: "{!! route('getpolicyaccountnumber') !!}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "post",
            data: {'customer_id': $(this).val(), 'selectedoption': '','activeFlag':true}

        }).done(function (data) {
            if (data.status) {
                $("#policy").empty().html(data.optionstring);
                $("#policy").val($("#policy").attr('selected_id'))
            }

        });

    });
    
    
    
       
   });
   




</script>



@endsection