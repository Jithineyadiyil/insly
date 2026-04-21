@extends('layouts.elite_fullwidth' )


@section('content')



<div class="panel panel-default open card row">
    <div class="panel-heading card-body">

      
                            <h1 class="panel-title" ><small>Requests</small></h1>
    </div>
                            <div class="panel-body"> 
            <div class="auto-scroll table-responsive" style='width:100%;'>
                
        
                <table class="table table-bordered table-striped dpib_quote_request_list color-table info-table">
     <thead>
                        <tr>
                            <th style="width: 10%" class="nowrap">Request id</th>
                            <th style="width: 10%" class="nowrap">Practitioner name</th>                           
                            <th  class="nowrap" style="width: 10%">National Id/Iqama</th>
                            <th  class="nowrap" style="width: 15%">Created date</th>
                            <th  class="nowrap" style="width: 15%">Created by</th>
                            <th  class="nowrap" style="width: 10%">Status</th>
                            <th  class="nowrap" style="width: 5%">Last modified date</th>
                           
                        </tr>
                    </thead>
                    <tbody>           
                   </tbody>
                </table>
            </div>
        </div> 

</div>
                 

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
    var quoterequestTable = '';


      var roleArray = @json(Auth::user()->roles);     

   $(function(){
    
        columnDefs.push({"name": 'requetid',  "targets": 0, data: function (row, type, val, meta) {
                
                            var urlString = '{!! route("requestoverview",["##RID"]) !!}';
                            var link = urlString.replace("##RID", row['id']);
                            var linkFlag = true; 
                            

                            var subject = (linkFlag) ?  "<a class='dp_quote_request_overview' openUrl='"+link+"' href='"+link+"'>"+row['request_number']+"</a>" : row['request_number'];
                            row.sortData = row['id'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        columnDefs.push({"name": "practitionername",  "targets": 1, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['name'];
                            row.sortData = row['name'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        columnDefs.push({"name": 'nationalid',  "targets": 2, "orderable": false, data: function (row, type, val, meta) {
                            
                            row.sortData = row['national_id'];
                            row.displayData = row['national_id'];                       
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
        columnDefs.push({"name": 'createdDate',  "targets": 3, "orderable": false, data: function (row, type, val, meta) {
                            var subject = (row['created_date'] !=null)? moment(row['created_date']).format('DD.MM.YYYY hh:mm'):'-';
                            row.sortData = row['created_date'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});              
                    columnDefs.push({"name": 'createdBy',  "targets": 4, "orderable": true, data: function (row, type, val, meta) {
                            var subject = row['createdperson'];
                            row.sortData = row['createdperson'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        columnDefs.push({"name": 'status',  "targets": 5, data: function (row, type, val, meta) {
                       
                            row.sortData = row['statusString'];
                            
                            row.displayData = row['statusString'];                      
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});                
                    
        columnDefs.push({"name": 'updatedDate',  "targets": 6, "orderable": false, data: function (row, type, val, meta) {
                            var subject = (row['updated_date'] !=null)? moment(row['updated_date']).format('DD.MM.YYYY hh:mm'):'-';
                            row.sortData = row['updated_date'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
       
      quoterequestTable =   $('.dpib_quote_request_list').DataTable( {
                data: {!! $requestData !!},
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
                order: [[6, "desc"]],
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
    

    
 
    


   });
  


</script>


@endsection