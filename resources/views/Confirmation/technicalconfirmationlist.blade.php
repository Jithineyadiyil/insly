           
@extends('layouts.elite')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Production confirmation - Technical  <select name='confirmYear' id='confirmYear' class="custom-select form-control" style="width:100px;margin-left: 15px" >
                    @foreach($yearArray as $year) 
                   @if($year ==date("Y"))
                    <option value='{{$year}}' selected>{{$year}}</option>
                   @else 
                   <option value='{{$year}}'>{{$year}}</option>
                   @endif 
                    @endforeach
                        </select></h4>

               
                

                <div id='confirm-data-display'>
                    <table data-toggle="table" data-height="250" data-mobile-responsive="true"  class="table full-color-table full-danger-table hover-table" style="width:75%" id='technicallist'>

                        <tbody>
                            @foreach($monthArray as $key =>$month)
                            <tr id="tr-id-1" class="tr-class-1">
                                <td id="td-id-1" class="td-class-1"> {{$month}} </td>
                                <td>
                                    @if ( isset($confirmationEntries[$key]) )
                                     <button type="button" class="btn waves-effect waves-light btn-info"  style="cursor:none">Confirmed</button>
                                    @else
                                    <button type="button" class="btn waves-effect waves-light btn-danger" style="cursor:none">Not Confirm</button>
                                    @endif

                                </td>
                                <td>
                                   @if ( isset($confirmationEntries[$key]) )
                                    <button type="button" class="btn waves-effect waves-light btn-success dpib_policy_production_confirm" data-year='{{$confirmationEntries[$key]}}' data-month='{{$key}}'>View</button>
                                    @endif  
                                    
                                </td>
                                <td>
                                  @if ( isset($filename[$key]) )
                                  
                                  <a href="{{ route('downloadmonthlyproduction',array($key,$confirmationEntries[$key],$filename[$key],1))}}"><button type="button" class="btn waves-effect waves-light btn-warning" >Export</button></a>
                                    @endif    
                                    
                                </td>


                            </tr>
                            @endforeach

                        </tbody>
                    </table>  

                </div>


            </div>
        </div>

        <!-- Table -->

        <!-- Table -->

    </div>
</div>



    <script id='policy_production_template' type='text/template'>
    
 {{ Form::open(array('route' => array('rejectpolicy'), 'name' => 'form_policy_reject','id'=>'form_policy_reject','files'=>'true' )) }}

    <div class="dialogform"><table class="table full-color-table full-info-table hover-table">
                <tbody>
                    
                    
                    
                    <tr  class="field">
                  
                        <td>
                            
                           Total
                               
                    
                 
                        </td>
                        <td>
                         <%- totalCount %>   

                        <td>
                    </tr>
                    
                       <tr  class="field">
                  
                        <td>
                            
                           Pending
                               
                                    
                 
                        </td>
                        <td>
                          <%- pendingCount %>    

                        <td>
                    </tr>
                                 <tr  class="field">
                  
                        <td>
                            
                           Send to finance
                               
                                   
                 
                        </td>
                        <td>
                          <%- sendtofinanceCount %>  

                        <td>
                    </tr>
                                 <tr  class="field">
                  
                        <td>
                            
                           Rejected
                               
                                  
                 
                        </td>
                        <td>
                          <%- rejectCount %>    

                        <td>
                    </tr>
                                 <tr  class="field">
                  
                        <td>
                            
                           Completed
                               
                                  
                 
                        </td>
                        <td>
                            
                            <%- completeCount %>  
                        <td>
                    </tr>
                    
                     <tr  class="field">
                  
                        <td>
                            
                           Confirm by
                               
                                  
                 
                        </td>
                        <td>
                            
                            <%- approvedBy %>  
                        <td>
                    </tr>
                     <tr  class="field">
                  
                        <td>
                            
                           Confirm date
                               
                                  
                 
                        </td>
                        <td>
                            
                            <%- approvedDate %>  
                        <td>
                    </tr>
                    
                    
                    

                </tbody>
                </table>
                </div>
    {{ Form::close() }}   
    
    
</script>



@endsection

@section('customcss')
<link href="{{ asset('elitedesign/assets/node_modules/bootstrap-table/dist/bootstrap-table.min.css') }}" rel="stylesheet" type="text/css" />
      <link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/dist/css/pages/ribbon-page.css') }}" rel="stylesheet" type="text/css">
@endsection

@section('pagescript')
<script>
    $(function () {
        $(document).off('change', '#confirmYear');
        $(document).on('change', '#confirmYear', function () {
            $(".preloader").show();
            $.ajax({
                url: "{!! route('yearlyconfirmationlist') !!}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "post",
                data: {'selectedYear': $(this).val()}

            }).done(function (data) {
                $(".preloader").hide();
    if (data.status) {
                   
        $("#confirm-data-display").empty();
                    $("#confirm-data-display").html(data.content);
                }

            });

        });
        
                     $(document).off('click','.dpib_policy_production_confirm');
    $(document).on('click','.dpib_policy_production_confirm',function(){   
     $(".preloader").show();
           $.ajax({
                url: "{!! route('getconfirmationdetails') !!}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "post",
                data: {'selectedYear': $(this).data('year'),'selectedMonth':$(this).data('month')}

            }).done(function (data) {
                $(".preloader").hide();
                if (data.status) {
                 var template = _.template($("#policy_production_template").html());
                 
                var result = template({'totalCount':data.resultdata.totalCount,'pendingCount':data.resultdata.pendingCount,'sendtofinanceCount':data.resultdata.sendtofinancecount,'rejectCount':data.resultdata.rejectedCount,'completeCount':data.resultdata.completedCount,'approvedBy':data.resultdata.approvedBy,'approvedDate':data.resultdata.approvedDate });
                $("#db_policy_issued_popup").remove();
                $('body').append('<div id="db_policy_issued_popup" title="Confirmed details" style="display:none" >' + result + '</div>');
                var dialogElement = $("#db_policy_issued_popup");
                dialogElement.dialog({
                    width: 900,
                   
                    modal: true,
                 
                });
                DIB.centerDialog();  
        
                }

            });
    
    
    
    
    
    
    
     
                
       
            });
        
        
        
        
        

    });
</script>
@endsection










