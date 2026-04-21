
@extends((in_array('CUSTOMER_MANAGER', Auth::user()->roles) ||  in_array('CUSTOMER_OFFICER', Auth::user()->roles))? 'layouts.elite_client'  :'layouts.elite' )

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Filters</h4>
  
            {{ Form::open(array('route' => 'customersurveysendfilter', 'name' => 'customersurveysendfilter','id'=>'customersurveysendfilter','class'=>'') ) }}
            <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Period</label>
                <div class="col-5">
                    <input class="form-control" type="date" value="{{ (isset($formData['startdate']) && $formData['startdate'] !='' ) ? date('Y-m-d', strtotime($formData['startdate'])) :'' }}" id="startDate" name='startDate'>
                </div>
                <div class="col-5">
                    <input class="form-control" type="date" value="{{ (isset($formData['enddate']) && $formData['enddate'] !='' ) ? date('Y-m-d', strtotime($formData['startdate'])) :'' }}" id="endDate" name='endDate'>
                </div>
            </div>
      

            
            
            
            <button type="submit" class="btn btn-success mr-2">Generate report</button>
            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('customersurveyreportform')}}'>Cancel</button>

       {{ Form::close() }}
    </div>
</div>





     @isset($sendDetails)                
        <div class="card">
    <div class="card-body">
        <a href="{{ route('surveydetailsexport')}}"><button type="button" class="btn btn-info d-none d-lg-block m-l-15 pull-right"><i class="mdi mdi-file-export"></i> Export</button></a>
        <div class="auto-scroll" style="width:100%;padding-top:10px">
                                    <table class="table table-bordered table-striped dpib_claim_list color-table info-table">
                                              <thead>
                        <tr>
                            <th style="width: 5%" class="nowrap">Client name</th>
                            <th style="width: 5%" class="nowrap">Product</th>
                            <th style="width: 5%" class="nowrap">Email</th>    
                            <th style="width: 10%" class="nowrap">Mobile number</th>                           
                            <th  class="nowrap">Survey type</th>
                            <th  class="nowrap">Send date</th>
                            
                        </tr>
                    </thead>
                                        
                                    </table>
                                </div>
                                <!-- END DATA TABLE-->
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
    var claimTable = '';
   
   
   $(function(){
 @isset($sendDetails)  
 
                    
             columnDefs.push({"name": "customername",  "targets": 0, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['customer_name'];
                            row.sortData = row['customer_name'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    columnDefs.push({"name": "product",  "targets": 1, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['product_name'];
                            row.sortData = row['product_name'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});        
                    
                
        columnDefs.push({"name": "email",  "targets": 2, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['email'];
                            row.sortData = row['email'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        columnDefs.push({"name": 'phonenumber',  "targets": 3, "orderable": false, data: function (row, type, val, meta) {
                            var subject =  (row['mobile_number'] !=null)? row['mobile_number']:'';
                            row.sortData = row['mobile_number'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
        columnDefs.push({"name": 'surveytype',  "targets": 4, "orderable": false, data: function (row, type, val, meta) {
                            var subject  =  row['survey_type'];
                            row.sortData = row['survey_type'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});              
                    
  
                    
                    columnDefs.push({
  name: 'senddate',
  targets: 5,
  orderable: true,
  data: function (row, type, val, meta) {
    const rawDate = row['send_date'];
    row.sortData = rawDate || '';
    row.displayData = rawDate ? $.format.date(rawDate, "dd.MM.yyyy HH:mm") : '';
    return row;
  },
  render: {
    "_": 'sortData',
    "display": 'displayData',
    "filter": 'sortData'
  }
});

                    
        
                    
                   
                    

       
      claimTable =   $('.dpib_claim_list').DataTable( {
                data: {!! $sendDetails !!},
                autoWidth: true,
                stateSave: false,
                stateDuration: 60 * 60 * 24,
                responsive: true,
                deferRender: true,
                lengthChange: true,
                pagination: true,
                rowLength: true,
                scrollX: true,
                pagingType: 'simple_numbers',
                processing: false,
                serverSide: false,
                destroy: true,
                order: [[5, "desc"]],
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
                dom: "Bfrtip"
     
    } );
  @endisset
  
 
    
    $(document).on('click','#filterCancel',function(){
      window.location.href = $(this).attr('redirectUrl');
    })
    
  } );  
    
   

</script>
@endsection

