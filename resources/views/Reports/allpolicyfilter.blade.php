@extends('layouts.elite',['notificationCount'=>0 ] )
@section('headtitle')
<h3 class="text-blue bold">Policy filter </h3>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Filters</h4>
        <div class="alert alert-warning alert-block" style='display:none'>
                <button type="button" class="close" data-dismiss="alert">×</button>	
                <strong>Please select any period!!!!</strong>
        </div>
  
            {{ Form::open(array('route' => 'allpolicyreportfilter', 'name' => 'salesrequestfilter','id'=>'salesrequestfilter','class'=>'') ) }}
            
              <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Inception date period</label>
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
            <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Due date period</label>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['inceptionStart']) && $formData['inceptionStart'] !='' ) ? date('Y-m-d', strtotime($formData['inceptionStart'])) :date('Y-m-d') }}" id="ins_startDate" oninvalid="this.setCustomValidity('Must select a inception date range for process')" oninput="setCustomValidity('')" name='ins_startDate'>
                </div>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['inceptionEnd']) && $formData['inceptionEnd'] !='' ) ? date('Y-m-d', strtotime($formData['inceptionEnd'])) :date('Y-m-d') }}" id="ins_endDate" oninvalid="this.setCustomValidity('Must select a inception date range for process')" oninput="setCustomValidity('')" name='ins_endDate' >
                </div>
                <div class="col-1">
                    <input class="form-control checkbox-custom-width" type="checkbox" value="1" id="duedatecheck" {{ (isset($formData['duedatecheck']) && $formData['duedatecheck'] !='' ) ? 'checked' :'' }} name='duedatecheck' >
                </div>
            </div>
            
            <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Issue date period</label>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['issuestartdate']) && $formData['issuestartdate'] !='' ) ? date('Y-m-d', strtotime($formData['issuestartdate'])) :date('Y-m-d') }}" id="ins_issueDate_start" oninvalid="this.setCustomValidity('Must select a inception date range for process')" oninput="setCustomValidity('')" name='ins_issueDate_start'>
                </div>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['issueenddate']) && $formData['issueenddate'] !='' ) ? date('Y-m-d', strtotime($formData['issueenddate'])) :date('Y-m-d') }}" id="ins_issuedate_end" oninvalid="this.setCustomValidity('Must select a inception date range for process')" oninput="setCustomValidity('')" name='ins_issuedate_end' >
                </div>
                <div class="col-1">
                    <input class="form-control checkbox-custom-width" type="checkbox" value="1" id="issuedatecheck" {{ (isset($formData['issuedatecheck']) && $formData['issuedatecheck'] !='' ) ? 'checked' :'' }} name='issuedatecheck' >
                </div>
            </div>


             <div class="form-group row">
                <label for="example-email-input" class="col-2 col-form-label">Status</label>
                <div class="col-10">
                
                    
                    <select name="post_status" id="post_status" class="custom-select col-12">
                        <option value=''>---Select---</option>
                         <option value='2'>Active</option>
                          <option value='4'>Expired</option>
                           <option value='5'>Renewed</option>
                    </select>
                </div>
            </div>
            
            
            <div class="form-group row ui-widget">
                <label for="customer_name" class="col-2 col-form-label">Customer</label>
                <div class="col-10">
                    <input  class='form-control' name='search' id="customer_name" value="{{ (isset($formData['customerName']) && $formData['customerName'] !='') ? $formData['customerName'] :'' }}">
                    <input type='hidden' name='customerId' id='customerId' value="{{ (isset($formData['customerId']) && $formData['customerId'] !='') ? $formData['customerId'] :0 }}" />
                    
                </div>

            </div>
            
            
            
        
            
            
            
            <button type="submit" class="btn btn-success mr-2 btn-generate-report">Generate report</button>
            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('financeproductionreport')}}'>Cancel</button>

       {{ Form::close() }}
    </div>
</div>


@isset($policyDetails)


<div class=" card">
    <div class="card-body">
        
 <a href="{{ route('allpolicyexport')}}"><button type="button" class="btn btn-info d-none d-lg-block m-l-15 pull-right"><i class="mdi mdi-file-export"></i> Export</button></a>





    
                                <!-- Tab panes -->
 <div class="tab-content tabcontent-border" style='width:100%;'>
                        
                                        
            <div class="auto-scroll" style='width:100%;padding-top:10px'>
                 <table class="table table-bordered table-striped dpib_policy_list color-table info-table"  style="width:100%">
                    <thead>
                        <tr>
                            <th style="" class="nowrap">Policy no</th>                             
                            <th  class="">Validity</th>
                            <th  class="">Customer</th>
                            <th  class="">Insurer</th>
                            <th style="" class="nowrap">Issu date</th>                           
                            <th  class="">Amount</th>
                            <th>Vat</th>
                            <th>Installment</th>
                        </tr>
                    </thead>
                    <tbody>
           
                   </tbody>
                </table>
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
                                    
                                    if(!$('#inceptioncheck' ).is(":checked") && !$('#duedatecheck' ).is(":checked") && !$('#issuedatecheck' ).is(":checked")){
                                      isValid = false;  
                                      $(".alert-warning").show();
                                    }
                                                                                           if(isValid) {
                                                                                           return;
                                                                                          }
                                                event.preventDefault();
});
        
        
        
        
        
        
        
        
        $("#filterCancel").on('click',function(){
           
         window.location.href = "{!! route('allpolicyreportlist')  !!}";
           
       })


$('a[data-toggle="tab"]').on("shown.bs.tab", function (e) {
$($.fn.dataTable.tables(true)).DataTable()
.columns.adjust()
.responsive.recalc();
});

       
    @isset($policyDetails)
    
   
                    columnDefs.push({"name": 'policynumber',  "targets": 0, data: function (row, type, val, meta) {
                            var subject = row['policy_number'];
                            row.sortData = row['policy_number'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    
                    columnDefs.push({"name": 'validity',  "targets": 1, data: function (row, type, val, meta) {
              
                        row.sortData = moment(row['inceptiondate']).format('DD-MM-YYYY') +'-'+moment(row['expirydate']).format('DD-MM-YYYY');
                        row.displayData =  moment(row['inceptiondate']).format('DD-MM-YYYY') +'-'+moment(row['expirydate']).format('DD-MM-YYYY');
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    columnDefs.push({"name": 'customer',  "targets":2, data: function (row, type, val, meta) {
              
                        row.sortData = row['customerName'];
                        row.displayData = row['customerName'];                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    columnDefs.push({"name": "insurer",  "targets": 3, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['insurer_name'];
                            row.sortData = row['insurer_name'];
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
                    columnDefs.push({"name": "issuedate", "type":"date", "targets": 4, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  moment(row['policyissuedate']).format('DD-MM-YYYY');
                            row.sortData = moment(row['policyissuedate']).format('DD-MM-YYYY');
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});

                    
                    
                    columnDefs.push({"name": 'amount',  "targets": 5, "orderable": false, data: function (row, type, val, meta) {
                            var subject = parseFloat(row['gross_amount']).toFixed(2);
                            row.sortData =parseFloat(row['gross_amount']).toFixed(2);
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    columnDefs.push({"name": "vat",  "targets": 6, "orderable": false,data: function (row, type, val, meta) {
                            var subject = parseFloat( row['vat_amount']).toFixed(2);
                            row.sortData =  parseFloat(row['vat_amount']).toFixed(2);
                            row.displayData = subject;                       
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    columnDefs.push({"name": "installment",  "targets": 7, "orderable": false,data: function (row, type, val, meta) {
                            var subject = row['installmentcount'];
                            row.sortData =  row['installmentcount'];
                            row.displayData = subject;                       
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        
      complaintTable =   $('.dpib_policy_list').DataTable( {
                data: {!! $policyDetails !!},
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
   
   return false;
      }
    } );
    
   
    
    
    
       
   });
   




</script>



@endsection