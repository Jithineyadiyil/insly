                         
   <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Customers</span></a>
                                <ul aria-expanded="false" class="collapse">
                                     <li> 
                                        <a href="{{ route('customeradd') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Add leads</a>
                                    </li> 
                                       <li> 
                                        <a href="{{ route('leads') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All leads</a>
                                    </li> 
                                    
                                    <li> 
                                        <a href="{{ route('dashboardcustomers') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All customers</a>
                                    </li> 
                                    
 </ul>
 </li>  

                            
         <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Requests</span></a>
                                <ul aria-expanded="true" class="collapse">
                                    <li> 
                                        <a href="{{ route('newrequest',0) }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Add request</a>
                                    </li> 
                                    @if(in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles))
                                     <li> 
                                        <a href="{{ route('salescrmlist') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All request</a>
                                    </li> 
                                  @endif
                                  <li> <a class="has-arrow active" href="javascript:void(0)" aria-expanded="false">New Sales</a>
                                    <ul aria-expanded="false" class="collapse in">
                                        <li><a href="{{route('dashboardrequestfilter',['new',0]) }}">Pending <span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['new'][0]}}</span></a></li>
                                        <li><a href="{{route('dashboardrequestfilter',['new',1]) }}">Completed<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['new'][1]}}</span></a></li>
                                        <li><a href="{{route('dashboardrequestfilter',['new',3]) }}">Rejected<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['new'][3]}}</span></a></li>
                                        <li><a href="{{route('dashboardrequestfilter',['new',2]) }}">Lost<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['new'][2]}}</span></a></li>
                                        
                                    </ul>
                                 </li>
                                  <li> <a class="has-arrow" href="javascript:void(0)" aria-expanded="false">Renewals</a>
                                    <ul aria-expanded="false" class="collapse">
                                         <li><a href="{{route('dashboardrequestfilter',['renewal',0]) }}">Pending<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['renewal'][0]}}</span></a></li>
                                        <li><a href="{{route('dashboardrequestfilter',['renewal',1]) }}">Completed<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['renewal'][1]}}</span></a></li>
                                        <li><a href="{{route('dashboardrequestfilter',['renewal',3]) }}">Rejected<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['renewal'][3]}}</span></a></li>
                                        <li><a href="{{route('dashboardrequestfilter',['renewal',2]) }}">Lost<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['renewal'][2]}}</span></a></li>
                                    </ul>
                                </li>

                                  
                                </ul>
                            </li>   
                            
               @if(in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles))              
<!--                  <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Operation requests</span></a>
    <ul aria-expanded="true" class="collapse">
        <li> 
            <a href="{{ route('newendorsementrequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Add requests</a>
        </li> 

        <li> 
            <a href="{{ route('dashboardendorsementlist',0) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Pending</a>
        </li> 
        <li> 
            <a href="{{ route('dashboardendorsementlist',1) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Completed</a>
        </li> 
        <li> 
            <a href="{{ route('dashboardendorsementlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>All requests</a>
        </li>
        
        
        

    </ul>
</li>          -->
                            
   @endif                         
                            
                            

                            
                            
        <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Policies</span></a>
                                <ul aria-expanded="false" class="collapse">
                                   @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)) 
<!--                                    <li> 
                                        <a href='{!! route("createpolicy") !!}'>
                                            <i class="mdi mdi-star-circle text-danger"></i>Add policies</a>
                                    </li>-->
                                    @endif
                                    
                                        
                                    <li> 
                                            <a href="{{ route('listpolicyfilter',7) }}">
                                                <i class="mdi mdi-star-circle text-danger"></i>Review <span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['policyCountDetails'][4]}}</span></a>
                                    </li> 
                                    @if(in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles))
                                    
                                    
                                     <li> 
                                        <a href="{{ route('listpolicyfilter',1) }}">
                                                <i class="mdi mdi-star-circle text-danger"></i>Posted <span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['policyCountDetails'][0]}}</span></a>
                                    </li> 
                                       <li> 
                                           <a href="{{ route('listpolicyfilter',6)  }}">
                                               <i class="mdi mdi-star-circle text-danger"></i>Rejected<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['policyCountDetails'][2]}}</span></a>
                                       </li>
                                    @else
                                     
                                        <li> 
                                            <a href="{{ route('listpolicyfilter',8)  }}">
                                                <i class="mdi mdi-star-circle text-danger"></i>Rejected<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['policyCountDetails'][3]}}</span></a>
                                        </li>
                                    
                                    @endif
                                                                       
                                    <li> 
                                        <a href="{{ route('listpolicyfilter',2) }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Issued<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['policyCountDetails'][1]}}</span></a>
                                    </li> 
                                    <li> 
                                            <a href="{{ route('renewalnotificationlist') }}">
                                                <i class="mdi mdi-star-circle text-danger"></i>Pending for renewals</a>
                                    </li>
                                    <li> 
                                        <a href="{{ route('technicalPolicyDetails') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All policies</a>
                                    </li>
                                                                        
 </ul>
                            </li>    
                            
                            
<!--             <li> <a class="waves-effect waves-dark" href="{{ route('dashboardendorsementdetaillist') }}" aria-expanded="false"><i class="far fa-circle text-info"></i><span class="hide-menu">All Endorsements</span></a></li>  -->
             <li> <a class="waves-effect waves-dark" href="{{ route('allpaymentlist') }}" aria-expanded="false"><i class="far fa-circle text-info"></i><span class="hide-menu">Payments</span></a></li>               
<!--             <li> <a class="waves-effect waves-dark" href="{{ route('dashboardquoteslist') }}" aria-expanded="false"><i class="far fa-circle text-info"></i><span class="hide-menu">All Quotes</span></a></li>-->
             
              @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)) 
     <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Production confirmation</span></a>
                                <ul aria-expanded="false" class="collapse">
                                
                                    
                                    <li> 
                                        <a href="{{ route('technicalconfirmview') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Confirm</a>
                                    </li> 
                                     <li> 
                                        <a href="{{ route('technicalconfirmationlist') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>List of confirmation</a>
                                     </li> </ul>
                                    
                            </li>  
                       
    
     
        <li> <a class="waves-effect waves-dark" href="{{ route('commissionlisting') }}" aria-expanded="false"><i class="mdi mdi-account-multiple-outline text-info"></i><span class="hide-menu">Source approval</span></a></li>                
                            
     @endif               
     <li> <a class="waves-effect waves-dark" href="{{ route('smelistform') }}" aria-expanded="false"><i class="mdi mdi-account-multiple-outline text-info"></i><span class="hide-menu">Memberlist creation</span></a></li>                       
  <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Reports</span></a>
                                <ul aria-expanded="false" class="collapse">
                                    <li> 
                                        <a href="{{ route('allpolicyreportlist') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Policy report</a>
                                    </li> 
                                    <li> 
                                        <a href="{{ route('corporatepipelinereport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Corporate pipeline report</a>
                                    </li>
                                     @if(in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles))
                                   <li> 
                                        <a href="{{ route('financeproductionreport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Production Report</a>
                                    </li>
                                     @endif 
                                    <li> 
                                        <a href="{{ route('renewalreport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Renewal report</a>
                                    </li>
                                    <li> 
                                        <a href="{{ route('quotesreport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Quotes report</a>
                                    </li>
<!--                                    <li> 
            <a href="{{ route('reportrenewalrequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Renewal request report</a>
        </li>-->
                                    <li> 
                                        <a href="{{ route('salesrequest') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Request status</a>
                                    </li>

                                          @if(in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles))
                                    <li> 
                                        <a href="{{ route('conversionreport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Conversion ratio</a>
                                    </li>
                                     <li> 
                                        <a href="{{ route('conversionratioreport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Request Conversion ratio</a>
                                    </li>
                                    
                                    <li> 
                                        <a href="{{ route('samareport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Sama report</a>
                                    </li>
                                    
                                     <li> 
                                        <a href="{{ route('technicalportfoliodisplay') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Portfolio</a>
                                    </li>
                                    
                                 @endif
                             
                                </ul>
                            </li>  
                 