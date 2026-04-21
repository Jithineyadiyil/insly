@extends('layouts.elite',['notificationCount'=>0 ] )
@section('headtitle')
<h3 class="text-blue bold">Collection report </h3>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Filters</h4>
        <div class="alert alert-warning alert-block" style='display:none'>
                	
                <strong>Please select any period!!!!</strong>
        </div>
        
        <div class="alert alert-danger" id="fieldError" >
		
        <span id="error-text">Policy number is wrong!!!!!!!!</span>
</div>
  
            {{ Form::open(array('route' => 'collectiondatafilter', 'name' => 'salesrequestfilter','id'=>'salesrequestfilter','class'=>'') ) }}
            
              <div class="form-group row ui-widget">
                <label for="customer_name" class="col-2 col-form-label">Customer</label>
                <div class="col-10">
<!--                    <input  class='form-control' name='search' id="customer_name" value="{{ (isset($formData['customerName']) && $formData['customerName'] !='') ? $formData['customerName'] :'' }}">
                    <input type='hidden' name='customerId' id='customerId' value="{{ (isset($formData['customerId']) && $formData['customerId'] !='') ? $formData['customerId'] :'' }}" />-->
                    
                     {{ Form::select('customerId', [''=>'---- Select customer ----']+$allCustomers, (isset($formData['customerId']) ) ? $formData['customerId'] :'',array('name'=>'customerId','id' =>'customerId','class'=>'form-control','error-message' =>"Insurance company field is mandatory",'style'=>'width:100%'))}}
                    
                </div>

            </div>  
            
            <div class="form-group row">
                <label for="example-email-input" class="col-2 col-form-label">Policy</label>
                <div class="col-10">
<!--                 <input  class='form-control dev_find_customer' name='policynumber' id="policynumber" value="{{ (isset($formData['policy']) && $formData['policy'] !='') ? $formData['policy'] :'' }}" >
                  <input type='hidden' name='policyId' id='policyId' value="{{ (isset($formData['policyId']) && $formData['policyId'] !='') ? $formData['policyId'] :'' }}" /> -->
                  
                  {{ Form::select('policyId', [''=>'---- Select policy ----']+$allpolicies, (isset($formData['policyId']) ) ? $formData['policyId'] :'',array('name'=>'policyId','id' =>'policyId','class'=>'form-control','error-message' =>"Insurance company field is mandatory",'style'=>'width:100%'))}} 
                  
                </div>
            </div>
            
      
            
            <div class="form-group row ui-widget">
                <label for="customercode" class="col-2 col-form-label">Client code </label>
                <div class="col-10">
                    <input  class='form-control' name='customercode' id="customercode" value="{{ (isset($formData['customercode']) && $formData['customercode'] !='') ? $formData['customercode'] :'' }}">
                   
                     
                </div>

            </div>  
            <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Date period</label>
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
                <label for="example-email-input" class="col-2 col-form-label">Insurer</label>
                <div class="col-10">
                
                    {{ Form::select('insurer', [''=>'---Select---']+ $insuranceCompanies,  isset($formData['insurer']) ? $formData['insurer'] : '' ,array('id' =>'insurer','class'=>'custom-select col-12','error-message' =>"Insurer field is mandatory" ))}}  
                </div>
            </div>
            
            <div class="form-group row">
            <label for="example-email-input" class="col-2 col-form-label">Status</label>
            <div class="col-10">
              
                {{ Form::select('policy_status', [''=>'---Select---','1'=>'Active','0'=>'In Active'],  isset($formData['status']) ? $formData['status'] : '' ,array('id' =>'policy_status','class'=>'custom-select col-12','error-message' =>"Insurer field is mandatory" ))}}  
                
            </div>
        </div>

            <button type="submit" class="btn btn-success mr-2 btn-generate-report">Display</button>
            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('collectionfilterform')}}'>Clear</button>
            

       {{ Form::close() }}
    </div>
</div>


@isset($collectionDetails)


<div class="card">
    <div class="card-body">
        
 <a href="{{ route('collectionexport')}}"><button type="button" class="btn btn-info d-none d-lg-block m-l-15 pull-right"><i class="mdi mdi-file-export"></i> Export Excel</button></a>
 <a href="{{ route('collectionexportpdf')}}"><button type="button" class="btn btn-info d-none d-lg-block m-l-15 pull-right"><i class="mdi mdi-file-export"></i> Export PDF</button></a>






    
                                <!-- Tab panes -->
 <div class="tab-content tabcontent-border" style='width:100%;'>
        <div class="tab-pane active" id="home" role="tabpanel">                    
                                        
            <div class="auto-scroll" style='width:100%;padding-top:10px'>
                 <table class="table table-bordered table-striped dpib_policy_list color-table info-table"  style="width:100%">
                    <thead>
                        <tr>
                            <th style="width:15%" class="nowrap">Transaction date</th>
                            <th  style="width:4%">DOC</th>
                             <th style="" class="nowrap">Source</th>
                            <th style="width:4%" class="nowrap">Policy</th>
                            <th style="width:4%" class="nowrap">Client code</th>
                            <th  style="width:4%">Client</th>
                            <th  class="">Description</th>
                            <th  class="">Due date</th>
                            <th  class="">Debit</th>
                            <th  class="">Credit</th>
                            <th  class="">Balance</th>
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
       
        
        $("#policyId").select2({dropdownParent: $(document.body)});
        $("#customerId").select2({dropdownParent: $(document.body)});
         $("#insurer").select2({dropdownParent: $(document.body)});
//        $("#customercode").select2({dropdownParent: $("#salesrequestfilter")});


    $(document).off('change', '#customerId');
    $(document).on('change', '#customerId', function () {
      if($(this).val() !=='') {
        $.ajax({
            url: "{!! route('clientpoliciesaccountnumber') !!}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "post",
            data: {'customer_id': $(this).val(), 'selectedoption': '','allFlag':true}

        }).done(function (data) {
            if (data.status) {
                $("#policyId").empty().html(data.optionstring);
                $("#policyId").val($("#complaint_policy").attr('selected_id'))
                $("#policyId").select2({dropdownParent: $(document.body)});
            } else {
              $("#policyId").empty().html("<option value=''>---Select policy----</option>");
               $("#policyId").select2({dropdownParent: $(document.body)});
            }

        });  
      } 
        

    });
        
        
        
        
        
        $("#fieldError").hide();
       $("#salesrequestfilter" ).submit(function( event ) {

                                    var isValid = true;
         $("#error-text").html('');
         $("#fieldError").hide();
        
                                      
                                        
                                        if($("#customerId").val() =='' && $("#policyId").val() =='' && $("#insurer").val()=='' && $("#customercode").val()=='' &&  !$('#inceptioncheck' ).is(":checked")) {
                                           isValid = false;  
                                            $("#error-text").html('Please select any period!!!');
                                            $("#fieldError").show();
                                        }
                                        
//                                        if($("#policynumber").val() !='' && $("#policyId").val() =='')  {
//                                          isValid = false;
//                                          $("#error-text").html('Policy number is wrong');
//                                          $("#fieldError").show();
//                                        } 



                                                                                           if(isValid) {
                                                                                           return;
                                                                                          }
                event.preventDefault();                                
});
        
        
        
        
        
        
        
        
        $("#filterCancel").on('click',function(){
           
         window.location.href = "{!! route('collectionfilterform')  !!}";
           
       })




       
    @isset($collectionDetails)
    
   
                    columnDefs.push({"name": 'transactiondate',  "targets": 0, data: function (row, type, val, meta) {
                           if(row['entry_type'] !='4'){  
                                row.sortData = row['transaction_date'] ;                             
                                row.displayData =  (row['transaction_date'] != null) ? moment(row['transaction_date']).format('DD-MM-YYYY'):'' ;           
                         }  else {
                                 row.sortData = '' ;                             
                                row.displayData =  '' ; 
                         }
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    
                    columnDefs.push({"name": 'doc',  "targets": 1, data: function (row, type, val, meta) {
                            var docstring = 'INV';
                            if(row['entry_type'] =='3'){
                               docstring = 'PMT';  
                            }  else if(row['entry_type'] =='2' && row['amount_type']==2) {
                               docstring = 'CM'; 
                            }  else if(row['entry_type'] =='4'){
                               docstring = 'OPEN';  
                            } else {
                               var docstring = 'INV'; 
                            }
                    
                          row.sortData = docstring;
                        row.displayData = docstring;                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    columnDefs.push({"name": 'accountnumber',  "targets":2, data: function (row, type, val, meta) {
              
                        row.sortData = row['account_number'];
                        row.displayData = row['account_number'];                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    columnDefs.push({"name": "policy", "type":"date", "targets": 3, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['policy_number'];
                            row.sortData = row['policy_number'];
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});

                    columnDefs.push({"name": "clientcode",  "targets": 4, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['customerId'];
                            row.sortData = row['customerId'];
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
                    columnDefs.push({"name": 'clientname',  "targets": 5, "orderable": false, data: function (row, type, val, meta) {
                            var subject =  row['name'];
                            row.sortData = row['name'];
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    columnDefs.push({"name": "description",  "targets": 6, "orderable": true,data: function (row, type, val, meta) {
                            row.sortData = row['description'] ;
                             row.displayData =  row['description'] ;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    columnDefs.push({"name": "duedate",  "targets": 7, "orderable": true,data: function (row, type, val, meta) {
                            if(row['entry_type'] !='4' && row['entry_type'] !='3'){ 
                             row.sortData = row['due_date'] ;
                             row.displayData =  moment(row['due_date']).format('DD-MM-YYYY') ; 
                         } else {
                             row.sortData = '' ;
                             row.displayData =  '' ;
                         }     
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                     columnDefs.push({"name": "debitamount",  "targets": 8, "orderable": false,data: function (row, type, val, meta) {
                             var subject =  parseFloat(row['debit_amount']+row['debit_vat_amount']).toFixed(2);
                            row.sortData = parseFloat(row['debit_amount']+row['debit_vat_amount']).toFixed(2);             
                            row.displayData = subject;
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                     columnDefs.push({"name": "creditamount",  "targets": 9, "orderable": false,data: function (row, type, val, meta) {
                              var subject =  parseFloat(row['credit_amount']+row['credit_vat_amount']).toFixed(2);
                            row.sortData = parseFloat(row['credit_amount']+row['credit_vat_amount']).toFixed(2);
                            row.displayData = subject;
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                     columnDefs.push({"name": "balance",  "targets": 10, "orderable": false,data: function (row, type, val, meta) {
                            var subject =  parseFloat(row['Balance']).toFixed(2);
                            row.sortData =  parseFloat(row['Balance']).toFixed(2);              
                            row.displayData = subject;
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        
      complaintTable =   $('.dpib_policy_list').DataTable( {
                data: {!! $collectionDetails !!},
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
    
    
    
//  $(document).off('change', '#customerId');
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
             $(document).off('blur', '.dev_find_customer');
        $(document).on('blur', '.dev_find_customer', function () {
            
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
               $('#customerId').val(data.customerId);
               $('#policyId').val(data.accountNumber);
               
            } else {
           
              $('#customerId').val('');
               $('#policyId').val('');
            
             }
            

        });  
               
           } 
          
             
        }); 
    
   
    
    
    
       
   });
   




</script>



@endsection