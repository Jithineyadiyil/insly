@extends('layouts.elite' )
@section('content')
<div class="panel panel-default open card">
    <div class="panel-heading card-body" >

       
    </div>
    <div class="panel-body"> 
            <div class="auto-scroll table-responsive" style='width:100%;'>
                
        
                <table class="table table-bordered table-striped dpib_leads_table color-table info-table" >
                    <thead>
                        <tr>
                            <th style="width: 15%" class="nowrap">customerName</th>
                                            
                            <th  style="width: 15%" class="nowrap">customer_customercode</th>
                            <th  style="width: 15%" class="nowrap">customer_type</th>
                            <th  style="width: 15%" class="nowrap">customer_email</th>
                            <th  style="width: 15%" class="nowrap">customer_phone</th>
                            
                            <th  style="width: 15%" class="nowrap">customergroup_name</th>
                            <th  style="width: 15%" class="nowrap">createdDate</th>
                            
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

    var columnDefs1 = [];
    var customersTable = '';

      var roleArray = @json(Auth::user()->roles);
      
          var selectedColumns = [{"name":"customerName","rowName":"name","title":"Name","linkFlag":true},         
         {"name":"customer_customercode","rowName":"customer_code","title":"Code"},
         {"name":"customer_type","rowName":"type","manipulationFlag":true,"manipulation":{0:"Individual",1:"Company"},"title":"Customer type"},
         {"name":"customer_email","rowName":"email","title":"E-mail address"},
         {"name":"customer_phone","rowName":"phone","title":"Phone"},        
         {"name":"customergroup_name","rowName":"customer_group","title":"Customer group"},
         {"name":"createdDate","rowName":"created_at","title":"Created date","format":1}
         ];


   $(function(){
       
          $.each(selectedColumns,function(columnNum,value){
     
        columnDefs1.push({"name": value.name,  "title":value.title,"targets": columnNum, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row[value.rowName];
                       
                           if(value['format'] && value.format) {
                           
                                                                
                                  
                                    const rawDate = row[value.rowName]; // e.g. "2025-10-28 13:45:00"
console.log(rawDate);
                                    const m = moment(rawDate, 'YYYY-MM-DD HH:mm:ss', true); // true = strict parse

                                    if (m.isValid()) {
                                        subject = m.locale('ar').format('DD.MM.YYYY');
                                        row.sortData = m.locale('ar').format('YYYY/MM/DD');
                                    } else {
                                        subject = '';         // fallback so DataTable doesn't show "Invalid date"
                                        row.sortData = '';
                                    }
                                 
                                  
                           } else {
                             row.sortData = row[value.rowName];  
                           }
                            
                            
                            if (value['manipulationFlag'] && value.manipulationFlag) {
                              row.displayData = (value['manipulation'][row['type']] ==1) ? value['manipulation'][row['type']]:value['manipulation'][row['type']];  
                            } else if(value['linkFlag']) {                                
                                var linkString = "<a href='{!! route('customeroverview','##Id##') !!}'>"+row[value.rowName]+"</a>";
                                var link = linkString.replace("##Id##", row['id']);                                
                                row.displayData = link;
                            } else {
                               row.displayData = subject; 
                            }
                           
                          // console.log(row.sortData) ;
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
            if(value['format'] && value.format)   {
             columnDefs1[columnNum].type = "date";   
            }     
       
   });


      customersTable =   $('.dpib_leads_table').DataTable({
                data: {!! $customers !!},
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
                order: [[0, "desc"]],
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
                dom: "Blftip"
     
    } ); 
    

    
   

    
    
   });
   
     

</script>
 @endsection
