@extends('layouts.elite' )


@section('content')

<div class="panel panel-default open card">
    <div class="panel-heading card-body">
        <h1 class="panel-title">Operation requests<small></small></h1> </div><div class="panel-body"> 
            <div class="auto-scroll table-responsive" style='width:100%;'>
                <table class="table table-bordered table-striped dpib_policy_list color-table info-table" >
                    <thead>
                        <tr>
                            <th style="width: 10%" class="nowrap">Request Id</th>                                                      
                            <th style="width: 10%">Type</th>
                            <th style="width: 20%" class="nowrap">Policy</th>
                            <th style="width: 20%" class="nowrap">Customer</th>
                            <th style="width: 20%" class="nowrap">Description</th> 
                            <th  class="nowrap" style="width: 10%">Status</th>
                            <th  class="nowrap" style="width: 10%">Created by</th>
                            <th  class="nowrap" style="width: 10%">Assign to</th>  
                             <th  class="nowrap" style="width: 10%">Processor</th> 
                            <th  class="nowrap" style="width: 10%">Updated date</th>
                             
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
<script src="{{ asset('js/dibcustom/dib-quote-request.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/dibcustom/dib-policy-add.js') }}" type="text/javascript"></script>
@endsection
 		
@section('pagescript')


 		

       
<script>
    var columnDefs = [];
    var quoterequestTable = '';
    var roleArray = @json(Auth::user()->roles);
   $(function(){
    
        columnDefs.push({"name": 'requestid',  "targets": 0, data: function (row, type, val, meta) {
                
                            var urlString = '{!! route("overviewendorsementcrmrequest",["##RID","##PID"]) !!}';
                            var link = urlString.replace("##PID", row['id']).replace("##RID", row['policy_id']);
                            var linkFlag = true; 
                        
                            var subject = "<a href='"+link+"'>"+ row['request_id']+"</a>";
                            row.sortData = row['request_id'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        columnDefs.push({"name": "request_type",  "targets": 1, "orderable": true,data: function (row, type, val, meta) {
                            var subject = getRequestType(row['type'])
                            row.sortData = subject;
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
       columnDefs.push({"name": "policies",  "targets": 2, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['policy']['policy_number'];
                            row.sortData = row['policy']['policy_number'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        columnDefs.push({"name": 'customer',  "targets": 3, "orderable": true, data: function (row, type, val, meta) {
                           
                            row.sortData = row['policy']['customer']['name'];                           
                            var linkString = "<a href='{!! route('customeroverview','##Id##') !!}'>"+row['policy']['customer']['name']+"</a>";
                            var link = linkString.replace("##Id##", row['policy']['customer_id']);     
                            row.displayData = link; 
                            return row;             
                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        columnDefs.push({"name": 'description',  "targets": 4, "orderable": true, data: function (row, type, val, meta) {
                            var subject =row['description'] ;
                            row.sortData = row['description'];
                            row.displayData = subject;                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
      columnDefs.push({"name": 'status',  "targets": 5, data: function (row, type, val, meta) {
              
                        row.sortData = row['endorsementstatus']['title'];
                        row.displayData = row['endorsementstatus']['title'] ;                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        columnDefs.push({"name": 'createdby',  "targets": 6, "orderable": true, data: function (row, type, val, meta) {
                            var subject =  row['creater']['name'];
                            row.sortData = row['creater']['name'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});              
       columnDefs.push({"name": 'assignTo',  "targets": 7, "orderable": true, data: function (row, type, val, meta) {
                            var subject =  (row['assign_to'] !=null) ? row['assignee']['name']:'-';
                            row.sortData = subject;
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                 columnDefs.push({"name": 'processby',  "targets": 8, "orderable": true, data: function (row, type, val, meta) {
                            var subject =  (row['processed_by'] !=null && row['processed_by'] !='') ? row['processor']['name']:'-';
                            row.sortData = subject;
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});          
                    
               
                    columnDefs.push({
            name: 'updatedDate',
            targets: 9,
            orderable: true,
            data: function (row, type, val, meta) {
                if (row['updated_at'] != null) {
                    var formattedDate = moment(row['updated_at'], 'YYYY-MM-DD HH:mm:ss').format('DD.MM.YYYY HH:mm');
                    return (type === 'sort' || type === 'filter') ? moment(row['updated_at']).unix() : formattedDate;
                }
                return '-';
            }
        });
                    
           
                  
                    
        
       
      quoterequestTable =   $('.dpib_policy_list').DataTable( {
                data: {!! $endorsementscrm !!},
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
                order: [[9, "desc"]],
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


   });
   function getRequestType(typeId) {
             var requestTypeArray =  @json(config('endorsement_crm_typedetails'));
             return requestTypeArray[typeId];
   
   }


</script>
     

@endsection