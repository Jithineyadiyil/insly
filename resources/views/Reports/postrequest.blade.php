@extends('layouts.elite',['notificationCount'=>0 ] )
@section('headtitle')
<h3 class="text-blue bold">Posted request report </h3>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Filters</h4>
<div class="alert alert-warning alert-block" style='display:none'>
                <button type="button" class="close" data-dismiss="alert">×</button>	
                <strong>Please select any period!!!!</strong>
        </div>
  
            {{ Form::open(array('route' => 'financepostrequestfilter', 'name' => 'salesrequestfilter','id'=>'salesrequestfilter','class'=>'') ) }}
            
                 <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Post date period</label>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['postStart']) && $formData['postStart'] !='' ) ? date('Y-m-d', strtotime($formData['postStart'])) :date('Y-m-d') }}" id="poststartdate" oninvalid="this.setCustomValidity('Must select a inception date range for process')" oninput="setCustomValidity('')" name='poststartdate' >
                </div>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['postEnd']) && $formData['postEnd'] !='' ) ? date('Y-m-d', strtotime($formData['postEnd'])) :date('Y-m-d') }}" id="postenddate" oninvalid="this.setCustomValidity('Must select a inception date range for process')" oninput="setCustomValidity('')" name='postenddate' >
                </div>
                <div class="col-1">
                    <input class="form-control checkbox-custom-width" type="checkbox" value="1" id="postdatecheck" {{ (isset($formData['postcheck']) && $formData['postcheck'] !='' ) ? 'checked' :'' }} name='postdatecheck' >
                </div>
            </div>
                 <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Approved date period</label>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['inceptionStart']) && $formData['inceptionStart'] !='' ) ? date('Y-m-d', strtotime($formData['inceptionStart'])) :date('Y-m-d') }}" id="startdate" oninvalid="this.setCustomValidity('Must select a inception date range for process')" oninput="setCustomValidity('')" name='startdate' >
                </div>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['inceptionEnd']) && $formData['inceptionEnd'] !='' ) ? date('Y-m-d', strtotime($formData['inceptionEnd'])) :date('Y-m-d') }}" id="enddate" oninvalid="this.setCustomValidity('Must select a inception date range for process')" oninput="setCustomValidity('')" name='enddate' >
                </div>
                <div class="col-1">
                    <input class="form-control checkbox-custom-width" type="checkbox" value="1" id="inceptioncheck" {{ (isset($formData['inceptioncheck']) && $formData['inceptioncheck'] !='' ) ? 'checked' :'' }} name='inceptioncheck' >
                </div>
            </div>
            <div class="form-group row ui-widget">
                <label for="customer_name" class="col-2 col-form-label">Customer</label>
                <div class="col-10">
                    <input  class='form-control' name='search' id="customer_name" value="{{ (isset($formData['customerName']) && $formData['customerName'] !='') ? $formData['customerName'] :'' }}">
                    <input type='hidden' name='customerId' id='customerId' value="{{ (isset($formData['customerId']) && $formData['customerId'] !='') ? $formData['customerId'] :0 }}" />
                    
                </div>

            </div>

             <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">End date period</label>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['endStart']) && $formData['endStart'] !='') ? date('Y-m-d', strtotime($formData['endStart'])) :date('Y-m-d') }}" id="end_startDate" name='end_startDate'>
                </div>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['endEnddate']) && $formData['endEnddate'] !='') ? date('Y-m-d', strtotime($formData['endEnddate'])) :date('Y-m-d') }}" id="end_endDate" name='end_endDate'>
                </div>
                <div class="col-1">
                    <input class="form-control checkbox-custom-width" type="checkbox" value="1" id="enddatecheck" {{ (isset($formData['enddatecheck']) && $formData['enddatecheck'] !='' ) ? 'checked' :'' }} name='enddatecheck' >
                </div>
            </div>
            
         <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Post status</label>
                <div class="col-10">
                   {{ Form::select('post_status', [''=>'---Select---']+ $poststatusArray, isset($formData['status']) ? $formData['status'] : '' ,array('id' =>'post_status','class'=>'custom-select col-12','error-message' =>"Gender field is mandatory" ))}} 
                </div>
                
            </div>

            
  <!--             <div class="form-group row">
                <label for="example-email-input" class="col-2 col-form-label">Production type</label>
                <div class="col-10">
                
                    {{ Form::select('production_type', [''=>'---Select---']+ $statusArray,  '' ,array('id' =>'production_type','class'=>'custom-select col-12','error-message' =>"Gender field is mandatory" ))}}  
                </div>
            </div> -->

            
            
            <button type="submit" class="btn btn-success mr-2">Generate report</button>
            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('financeproductionreport')}}'>Cancel</button>

       {{ Form::close() }}
    </div>
</div>


@isset($productionDetails)


<div class=" card">
    <div class="card-body">
        
 <a href="{{ route('postrequestreportexport')}}"><button type="button" class="btn btn-info d-none d-lg-block m-l-15 pull-right"><i class="mdi mdi-file-export"></i> Export</button></a>

        <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item dpip-pipeline-report"> <a class="nav-link active" data-toggle="tab" href="#home" role="tab"><span class="hidden-sm-up"><i class="mdi mdi-table"></i></span> <span class="hidden-xs-down">Policies</span></a> </li>
                                    <li class="nav-item dpip-issuance-report" > <a class="nav-link" data-toggle="tab" href="#profile" role="tab" ><span class="hidden-sm-up"><i class="mdi mdi-table"></i></span> <span class="hidden-xs-down">Endorsement</span></a> </li>
                                    
                                </ul>




    
                                <!-- Tab panes -->
 <div class="tab-content tabcontent-border" style='width:100%;'>
        <div class="tab-pane active" id="home" role="tabpanel">                    
                                        
            <div class="auto-scroll" style='width:100%;padding-top:10px'>
                 <table class="table table-bordered table-striped dpib_policy_list color-table info-table"  style="width:100%">
                    <thead>
                        <tr>
                            <th style="" class="nowrap">Policy no</th>                             
                            <th  class="">Validity</th>
                            <th  class="">Customer</th>
                            <th style="" class="nowrap">Inception date</th>
                            <th style="" class="nowrap">End date</th>
                            <th style="" class="nowrap">Status</th>
                            <th  class="">Amount</th>
                            <th>Vat</th>
                        </tr>
                    </thead>
                    <tbody>
           
                   </tbody>
                </table>
            </div>
        </div>



        <div class="tab-pane" id="profile" role="tabpanel">                    
                                        
            <div class="auto-scroll" style='width:100%;padding-top:10px'>
           <table class="table table-bordered table-striped dpib_endorsement_list color-table info-table"  style="width:100%">
                    <thead>
                        <tr>
                            <th style="" class="nowrap">Policy no</th> 
                            <th style="" class="nowrap">Endorsement number</th>
                            <th  class="">Validity</th>
                            <th  class="">Customer</th>
                            <th style="" class="nowrap">Inception date</th>
                            <th style="" class="nowrap">End date</th>
                            <th  class="">Amount</th>
                            <th>Vat</th>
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
    
    var complaintTable;
    var endorsementTable = '';
    var roleArray = @json(Auth::user()->roles);
   $(function(){
       
       
          
       $("#salesrequestfilter" ).submit(function( event ) {

                                    var isValid = true;
                                    
                                    if(!$('#inceptioncheck' ).is(":checked") && !$('#duedatecheck' ).is(":checked") && !$('#enddatecheck' ).is(":checked") && !$('#postdatecheck' ).is(":checked")){
                                      isValid = false;  
                                     $(".alert-warning").show();
                                    }
                                                                                           if(isValid) {
                                                                                           return;
                                                                                          }
                                                event.preventDefault();
});    
       
       
       
       
       
       


 $(document).on('click','#filterCancel',function(){
   window.location.href = "{{ route('financeproductionreport')}}";
    
})



$('a[data-toggle="tab"]').on("shown.bs.tab", function (e) {
$($.fn.dataTable.tables(true)).DataTable()
.columns.adjust()
.responsive.recalc();
});

       
    @isset($productionDetails)
    
   
                    columnDefs.push({"name": 'policynumber',  "targets": 0, data: function (row, type, val, meta) {
                            var subject = row['policy_number'];
                            row.sortData = row['policy_number'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    
                    columnDefs.push({"name": 'validity',  "targets": 1, data: function (row, type, val, meta) {
              
                        row.sortData = moment(row['start_date']).format('DD-MM-YYYY') +'-'+moment(row['end_date']).format('DD-MM-YYYY');
                        row.displayData =  moment(row['start_date']).format('DD-MM-YYYY') +'-'+moment(row['end_date']).format('DD-MM-YYYY');
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    columnDefs.push({"name": 'customer',  "targets":2, data: function (row, type, val, meta) {
              
                        row.sortData = row['customerName'];
                        row.displayData = row['customerName'];                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    columnDefs.push({"name": "issuedate",  "targets": 3, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  moment(row['issue_date']).format('DD-MM-YYYY');
                            row.sortData = moment(row['issue_date']).format('DD-MM-YYYY');
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});

                    columnDefs.push({"name": "endedate",  "targets": 4, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  moment(row['end_date']).format('DD-MM-YYYY');
                            row.sortData = moment(row['end_date']).format('DD-MM-YYYY');
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    columnDefs.push({"name": "status",  "targets": 5, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['statusString'] ;
                            row.sortData = row['statusString'];
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    columnDefs.push({"name": 'amount',  "targets": 6, "orderable": false, data: function (row, type, val, meta) {
                            var subject = ( parseFloat(row['premiumAmount'])>0)?  parseFloat(row['premiumAmount']).toFixed(2):0;
                            row.sortData =( parseFloat(row['premiumAmount'])>0)?  parseFloat(row['premiumAmount']).toFixed(2):0;
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    columnDefs.push({"name": "vat",  "targets": 7, "orderable": false,data: function (row, type, val, meta) {
                            var subject =  (row['policyvatAmount']>0)?  parseFloat(row['policyvatAmount']).toFixed(2):0; 
                            row.sortData =  (row['policyvatAmount']>0)?  parseFloat(row['policyvatAmount']).toFixed(2):0; 
                            row.displayData = subject;                       
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        
      complaintTable =   $('.dpib_policy_list').DataTable( {
                data: {!! $productionDetails !!},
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

//ENDORSEMENT REPORT
      columnDefs1.push({"name": 'policynumber',  "targets": 0, data: function (row, type, val, meta) {
                            var subject = row['policy_number'];
                            row.sortData = row['policy_number'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    columnDefs1.push({"name": 'endorsementnumber',  "targets": 1, data: function (row, type, val, meta) {
                                                            
                            var subject = (row['endorsement_number'] !='') ? row['endorsement_number']: '';
                            row.sortData = subject;
                            row.displayData = subject;                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
                    columnDefs1.push({"name": 'validity',  "targets": 2, data: function (row, type, val, meta) {
              
                        row.sortData =  moment(row['endorsementStart']).format('DD-MM-YYYY') +'-'+moment(row['expirydate']).format('DD-MM-YYYY') ;
                        row.displayData = moment(row['endorsementStart']).format('DD-MM-YYYY') +'-'+moment(row['expirydate']).format('DD-MM-YYYY') ;
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    columnDefs1.push({"name": 'customer',  "targets":3, data: function (row, type, val, meta) {
              
                        row.sortData = row['customerName'];
                        row.displayData = row['customerName'];                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                    columnDefs1.push({"name": "issuedate",  "targets": 4, "orderable": true,data: function (row, type, val, meta) {
                            var subject =   moment(row['endorsementStart']).format('DD-MM-YYYY');
                            row.sortData = moment(row['endorsementStart']).format('DD-MM-YYYY');
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    columnDefs1.push({"name": "enddate",  "targets": 5, "orderable": true,data: function (row, type, val, meta) {
                            var subject =   moment(row['expirydate']).format('DD-MM-YYYY');
                            row.sortData = moment(row['expirydate']).format('DD-MM-YYYY');
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
                    columnDefs1.push({"name": 'amount',  "targets": 6, "orderable": false, data: function (row, type, val, meta) {
                            var subject = parseFloat(row['premiumAmount']).toFixed(2);
                            row.sortData = parseFloat(row['premiumAmount']).toFixed(2);
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    columnDefs1.push({"name": "vat",  "targets": 7, "orderable": false,data: function (row, type, val, meta) {
                        var subject =   parseFloat(row['endorsementvatAmount']).toFixed(2);
                            row.sortData =   parseFloat(row['endorsementvatAmount']).toFixed(2);                            
                            row.displayData = subject;                       
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        
      endorsementTable =   $('.dpib_endorsement_list').DataTable( {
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
                order: [[4, "desc"]],
                pageLength: 10,
                displayLength: 10,
                autoFill: false,
                search: false,
                columnDefs:columnDefs1,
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