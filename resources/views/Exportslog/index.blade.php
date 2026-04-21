@extends('layouts.elite',['notificationCount'=>0 ] )
@section('headtitle')
<h3 class="text-blue bold">Export log report</h3>
@endsection


@section('content')


<div class="card">
    <div class="card-body">
        <h4 class="card-title">Filters</h4>

  
            {{ Form::open(array('route' => 'exportlogfiltersubmit', 'name' => 'exportlogfilter','id'=>'exportlogfilter','class'=>'') ) }}
            <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Date period</label>
                <div class="col-5">
                    <input class="form-control" type="date" value="" id="startDate" name='startDate'>
                </div>
                <div class="col-5">
                    <input class="form-control" type="date" value="" id="endDate" name='endDate'>
                </div>
            </div>

            <div class="form-group row">
                <label for="example-email-input" class="col-2 col-form-label">Employee</label>
                <div class="col-10">
                     <input  class='form-control' name='employee' id="employee_name">
                    <input type='hidden' name='employeeId' id='employeeId' value=0 />
                   
                </div>
            </div>
            
            
            
            <button type="submit" class="btn btn-success mr-2">Generate report</button>
            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('exportlogfilterform')}}'>Cancel</button>

       {{ Form::close() }}
    </div>
</div>

@isset($exportlogDetails)
<div class="card">
    <div class="card-body">
        <a href="{{ route('exportlogexport')}}"><button type="button" class="btn btn-info d-none d-lg-block m-l-15 pull-right"><i class="mdi mdi-file-export"></i> Export</button></a>
        <div class="auto-scroll" style="width:100%;padding-top:10px">
        <table class="table table-bordered table-striped dpib_quote_request_list color-table info-table" >
                    <thead>
                        <tr>
                            <th  class="nowrap">Report name</th>
                            <th  class="nowrap">Exported by</th>
                            <th  class="nowrap" style="width: 10%">Export date</th>
                            <th  class="nowrap" style="width: 10%">File</th>
                           
                          
                        </tr>
                    </thead>
                    <tbody>
           
                   </tbody>
                </table>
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

    var roleArray = @json(Auth::user()->roles);  
$(function(){
    
                columnDefs.push({"name": 'reportname',  "targets": 0, data: function (row, type, val, meta) {
                
                            
                              
                            row.sortData = row['report_type'];
                            row.displayData = row['report_type']; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                columnDefs.push({"name": "exportby",  "targets": 1, "orderable": true,data: function (row, type, val, meta) {
                            
                            row.sortData = row['name'];
                            row.displayData = row['name'];                    
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
                    
                    columnDefs.push({
    "name": 'exporttime',
    "targets": 2,
    "orderable": true,
    data: function (row, type, val, meta) {
        if (row['download_time']) {
            let formattedTime = moment(row['download_time']).format("DD-MM-YYYY HH:mm");
            return {
                sortData: formattedTime,
                displayData: formattedTime
            };
        }
        return { sortData: "-", displayData: "-" }; // Handle null values gracefully
    },
    render: {
        "_": 'sortData',
        "display": 'displayData',
        'filter': 'sortData'
    }
});

                columnDefs.push({"name": 'exportfile',  "targets": 3, "orderable": false, data: function (row, type, val, meta) {
                            
                            let subject = row['downloadfile'];
                            row.sortData = row['downloadfile'];
                            linkString = "<a href='{!! route('getexportedfile',['##FILE']) !!}'>"+subject+"</a>";
                             var link = linkString.replace("##FILE", subject);
                            row.displayData = link;
                            return row;
                            
                            
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
               
                    
                
                    
                
                    
       
                    
                   
        @isset($exportlogDetails)
        
       
      leadTable =   $('.dpib_quote_request_list').DataTable( {
                data: {!! $exportlogDetails !!},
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
                order: [[2, "desc"]],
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
   
 
    
    $("#employee_name").autocomplete({
  disabled: false,
   position: { my : "right top", at: "right bottom" },
      source: function( request, response ) {
        $.ajax( {
          url: '{!! route("searchuser") !!}',
          headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          dataType: "json",
          data: {
            username: request.term,
            activeflag:1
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
          $('#employee_name').val(ui.item.label); // display the selected text
          $('#employeeId').val(ui.item.value);
   
   return false;
      }
    } );
    
    
    
    
    $(document).on('click','#filterCancel',function(){
      window.location.href = $(this).attr('redirectUrl');
    })
    
    
    
  } );  
  
 
   
     
    
    



</script>
@endsection