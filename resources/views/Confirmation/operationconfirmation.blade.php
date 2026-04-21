@extends('layouts.elite')
@section('content')

 {{ Form::open(array('route' => 'saveoperationconfirmdetails', 'name' => 'saveconfirmation','id'=>'saveconfirmation','class'=>'dpib-custom-form') ) }}
 <input type="hidden" name="previousFlag" value=@if($previousflag)1 @else 0 @endif />
 <div class="row">
         @if(!$previousflag)          
     <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Endorsement request status</h4>
                                <h6 class="card-subtitle">Previous month</h6>
                                <div class="table-responsive">
                                   
                             
                            
                          
                                
                              <table data-toggle="table" data-height="250" data-mobile-responsive="true"  class="table-striped" style="width:75%">
                            
                                    <tbody>
                                        <tr id="tr-id-1" class="tr-class-1">
                                            <td id="td-id-1" class="td-class-1"> Created </td>
                                             <td>{{$previousMonth['createdCount']}}</td>
                                             <td><input type="hidden" name="previous_totalCount" value="{{$previousMonth['createdCount']}}" /></td>
                                            <td></td>
                                           
                                            
                                        </tr>
                                        <tr id="tr-id-2" class="tr-class-2">
                                            <td id="td-id-2" class="td-class-2"> Pending</td>
                                            <td><a href="{{route('getoperationrequestfilter',[date('Y',strtotime($previousMonth['dateFrom'])), date('m',strtotime($previousMonth['dateFrom'])),0])}}" target='_blank'>  {{$previousMonth['pendingCount']}}</a></td>
                                            <td><input type="hidden" name="previous_pendingCount" value="{{$previousMonth['pendingCount']}}" /></td>
                                            <td></td>
                                            
                                        </tr>
                                        <tr id="tr-id-3" class="tr-class-3">
                                            <td id="td-id-3" class="td-class-3"> Send to finance </td>
                                            <td><a href="{{route('getoperationrequestfilter',[date('Y',strtotime($previousMonth['dateFrom'])), date('m',strtotime($previousMonth['dateFrom'])),1])}}" target='_blank'>  {{$previousMonth['sendFinanceCount']}}</a></td>
                                             <td><input type="hidden" name="previous_sendtofinanceCount" value="{{$previousMonth['sendFinanceCount']}}" /></td>
                                            <td></td>
                                           
                                        </tr>
                                        <tr id="tr-id-4" class="tr-class-4">
                                            <td id="td-id-4" class="td-class-4"> Rejected </td>
                                            <td><a href="{{route('getoperationrequestfilter',[date('Y',strtotime($previousMonth['dateFrom'])), date('m',strtotime($previousMonth['dateFrom'])),2])}}" target='_blank'> {{$previousMonth['rejectedCount']}}</a></td>
                                          <td><input type="hidden" name="previous_rejectedCount" value="{{$previousMonth['rejectedCount']}}" /></td>
                                            <td></td>
                                        </tr>
                                        <tr id="tr-id-5" class="tr-class-5">
                                            <td id="td-id-5" class="td-class-5"> Completed</td>
                                            <td><a href="{{route('getoperationrequestfilter',[date('Y',strtotime($previousMonth['dateFrom'])), date('m',strtotime($previousMonth['dateFrom'])),3])}}" target='_blank'> {{$previousMonth['completedCount']}}</a></td>
                                            <td><input type="hidden" name="previous_completedCount" value="{{$previousMonth['completedCount']}}" />
                                            <input type="hidden" name="previous_confirm_date_detail" value="{{date('Y-m-d',strtotime($previousMonth['dateFrom']))}}" />
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr id="tr-id-6" class="tr-class-6">
                                            <td id="td-id-6" class="td-class-6"></td>
                                           <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                   
                                        <tr id="tr-id-7" class="tr-class-7">
                                            @if($previousMonth['rejectedCount'] <=0 &&  $previousMonth['sendFinanceCount'] <=0 )
                                            <td id="td-id-7" class="td-class-7" style="text-align: center"><button type="submit" class="btn btn-primary" >Confirm</button></td>
                                          
                                            @else
                                        <td id="td-id-7" class="td-class-7" style="text-align: center"><button type="submit" class="btn btn-primary"  disabled="Disabled" title="disabled" >Confirm</button></td>
                                        @endif
                                        <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                       
                                       
                                    </tbody>
                                </table>  
                                
                            
                            
                            
                                </div>
                            </div>
                        </div>
                    </div>
     @endif
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                @if($previousflag) 
                                <h4 class="card-title">Endorsement request status</h4>
                                @endif
                                <h6 class="card-subtitle">Current month</h6>
                                <div class="table-responsive">
                                    <table data-toggle="table" data-height="250" data-mobile-responsive="true"  class="table-striped" style="width:75%">
                            
                                    <tbody>
                                        <tr id="tr-id-1" class="tr-class-1">
                                            <td id="td-id-1" class="td-class-1"> Created </td>
                                             <td>{{$currentMonth['createdCount']}}</td>
                                             <td><input type="hidden" name="totalCount" value="{{$currentMonth['createdCount']}}" /></td>
                                            <td></td>
                                           
                                            
                                        </tr>
                                        <tr id="tr-id-2" class="tr-class-2">
                                            <td id="td-id-2" class="td-class-2"> Pending</td>
                                            <td><a href="{{route('getoperationrequestfilter',[date('Y',strtotime($currentMonth['dateFrom'])), date('m',strtotime($currentMonth['dateFrom'])),0])}}" target='_blank'> {{$currentMonth['pendingCount']}}</a></td>
                                            <td><input type="hidden" name="pendingCount" value="{{$currentMonth['pendingCount']}}" /></td>
                                            <td></td>
                                            
                                        </tr>
                                        <tr id="tr-id-3" class="tr-class-3">
                                            <td id="td-id-3" class="td-class-3"> Send to finance </td>
                                            <td><a href="{{route('getoperationrequestfilter',[date('Y',strtotime($currentMonth['dateFrom'])), date('m',strtotime($currentMonth['dateFrom'])),1])}}" target='_blank'>{{$currentMonth['sendFinanceCount']}}</a></td>
                                             <td><input type="hidden" name="sendtofinanceCount" value="{{$currentMonth['sendFinanceCount']}}" /></td>
                                            <td></td>
                                           
                                        </tr>
                                        <tr id="tr-id-4" class="tr-class-4">
                                            <td id="td-id-4" class="td-class-4"> Rejected </td>
                                            <td><a href="{{route('getoperationrequestfilter',[date('Y',strtotime($currentMonth['dateFrom'])), date('m',strtotime($currentMonth['dateFrom'])),2])}}" target='_blank'>{{$currentMonth['rejectedCount']}}</a></td>
                                          <td><input type="hidden" name="rejectedCount" value="{{$currentMonth['rejectedCount']}}" /></td>
                                            <td></td>
                                        </tr>
                                        <tr id="tr-id-5" class="tr-class-5">
                                            <td id="td-id-5" class="td-class-5"> Completed</td>
                                            <td><a href="{{route('getoperationrequestfilter',[date('Y',strtotime($currentMonth['dateFrom'])), date('m',strtotime($currentMonth['dateFrom'])),3])}}" target='_blank'>{{$currentMonth["completedCount"]}}</a></td>
                                            <td><input type="hidden" name="completedCount" value="{{$currentMonth['completedCount']}}" />
                                            <input type="hidden" name="confirm_date_detail" value="{{date('Y-m-d',strtotime($currentMonth["dateFrom"]))}}" />
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr id="tr-id-6" class="tr-class-6">
                                            <td id="td-id-6" class="td-class-6"></td>
                                           <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                   @if($entryFlag<=0 && $previousflag)
                                        <tr id="tr-id-7" class="tr-class-7">
                                            @if($currentMonth['rejectedCount'] <=0 &&  $currentMonth['sendFinanceCount'] <=0 )
                                            <td id="td-id-7" class="td-class-7" style="text-align: center"><button type="submit" class="btn btn-primary" >Confirm</button></td>
                                          
                                            @else
                                        <td id="td-id-7" class="td-class-7" style="text-align: center"><button type="submit" class="btn btn-primary"  disabled="Disabled" title="disabled" >Confirm</button></td>
                                        @endif
                                        <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        @endif
                                       
                                    </tbody>
                                </table>  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
 {{ Form::close() }}

@endsection
@section('customcss')
<link href="{{ asset('elitedesign/assets/node_modules/bootstrap-table/dist/bootstrap-table.min.css') }}" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/dist/css/pages/ribbon-page.css') }} ">
@endsection
 
