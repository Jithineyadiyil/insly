 <li> <a class="waves-effect waves-dark" href="{{ route('salestargetboard') }}" aria-expanded="false"><i class="far fa-circle text-danger"></i><span class="hide-menu">Target Board</span></a></li>
 @if(in_array('ROLE_SALES_MANAGER', Auth::user()->roles) )
 <li> <a class="waves-effect waves-dark" href="{{ route('salesrevenue') }}" aria-expanded="false"><i class="far fa-circle text-danger"></i><span class="hide-menu">Sales analysis board</span></a></li>
 @endif

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Leads</span></a>
                                <ul aria-expanded="false" class="collapse">
                                    <li> 
                                        <a href="{{ route('customeradd') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Add Lead</a>
                                    </li>
                                     <li> 
                                        <a href="{{ route('leadsimportform') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Import Leads</a>
                                    </li>
                                    
                                    <li> 
                                        <a href="{{ route('leads') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Active Leads</a>
                                    </li> 
                                    @if(in_array('ROLE_SALES_MANAGER', Auth::user()->roles) )
                                  <li> 
                                        <a href="{{ route('inactiveleads') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Inactive Leads</a>
                                    </li>
                                   @endif
                                    
                                    
 </ul>
                            </li>
                            
                            
                            
   <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Customers</span></a>
                                <ul aria-expanded="false" class="collapse">
                                     <li> 
                                        <a href="{{ route('dashboardcustomers') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All customers</a>
                                    </li> 
                                       
                                    
 </ul>
                            </li>  
                            
                            
    <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Policies</span></a>
                                <ul aria-expanded="false" class="collapse">
                                     <li> 
                                        <a href="{{ route('technicalPolicyDetails') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All policies</a>
                                    </li>
                                    
                                    @if(in_array('ROLE_SALES_MANAGER', Auth::user()->roles) )
                                   <li> 
                                        <a href="{{ route('listpolicyfilter',6)  }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Rejected</a>
                                    </li>
                                   @endif
                                       <li> 
                                        <a href="{{ route('renewalnotificationlist') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Pending for renewals</a>
                                    </li> 
                                    
 </ul>
                            </li>                          
                            
                            

                            
        <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Requests</span></a>
                                <ul aria-expanded="true" class="collapse">
                                    <li> 
                                        <a href="{{ route('newrequest',0) }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Add request</a>
                                    </li> 
                                    @if(in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles))
                                     <li> 
                                        <a href="{{ route('salescrmlist') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All request</a>
                                    </li> 
                                  @endif
                                  <li> <a class="has-arrow" href="javascript:void(0)" aria-expanded="false">New Sales</a>
                                    <ul aria-expanded="false" class="collapse">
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
                             @if(in_array('ROLE_SALES_MANAGER', Auth::user()->roles) )
                             <li> <a class="waves-effect waves-dark" href="{{ route('commissionlisting') }}" aria-expanded="false"><i class="mdi mdi-account-multiple-outline text-info"></i><span class="hide-menu">Source approval</span></a></li> 
                            @endif
      
            <li> <a class="waves-effect waves-dark" href="{{ route('allpaymentlist') }}" aria-expanded="false"><i class="far fa-circle text-info"></i><span class="hide-menu">Payments</span></a></li>                  
          
            
 <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Reports</span></a>
                                <ul aria-expanded="false" class="collapse">
                                    <li> 
                                        <a href="{{ route('salesrequest') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Request status</a>
                                    </li>
                                    <li> 
                                        <a href="{{ route('saleslead') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Leads Report</a>
                                    </li>
                                    <li> 
                                        <a href="{{ route('salescustomer') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Customer Report</a>
                                    </li>
                                    @if(in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles))
                                    
                                    <li> 
                                        <a href="{{ route('contactsreport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Contacts report</a>
                                    </li>
                                    <li> 
                                        <a href="{{ route('corporatepipelinereport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Corporate pipeline report</a>
                                    </li>
                                    @endif
                                     @if(in_array('ROLE_SALES_MANAGER', Auth::user()->roles) )
                                    <li> 
                                        <a href="{{ route('financeproductionreport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Production Report</a>
                                    </li>
                                    @endif
                                    
                                </ul>
                            </li>                        
                            
 