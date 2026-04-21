                         
   <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Customers</span></a>
                                <ul aria-expanded="false" class="collapse">
                                                                        
                                    <li> 
                                        <a href="{{ route('dashboardcustomers') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All customers</a>
                                    </li> 
                                    <li> 
                                        <a href="{{ route('leads') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All Leads</a>
                                    </li> 
                                    <li> 
                                        <a href="{{ route('customeradd') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Add Lead</a>
                                    </li>
                                    
 </ul>
 </li>  

                            
         <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Sales Requests</span></a>
                                <ul aria-expanded="true" class="collapse">
 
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
                            
                             
                  <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Operation requests</span></a>
    <ul aria-expanded="true" class="collapse">
        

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
</li>          
                            
                        
                            
                            

                            
                            
        <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Policies</span></a>
                                <ul aria-expanded="false" class="collapse">
                                    
                                    <li> 
                                        <a href="{{ route('renewalnotificationlist') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Pending for renewals</a>
                                    </li> 
                                     <li> 
                                        <a href="{{ route('listpolicyfilter',1) }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Posted</a>
                                    </li> 
                                       <li> 
                                        <a href="{{ route('listpolicyfilter',2) }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Issued</a>
                                    </li> 
                                    <li> 
                                        <a href="{{ route('listpolicyfilter',6)  }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Rejected</a>
                                    </li>
                                    <li> 
                                        <a href="{{ route('technicalPolicyDetails') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All policies</a>
                                    </li>
                                                                        
 </ul>
                            </li>    
                            
                @if(in_array('ROLE_QUALITY_MANAGER', Auth::user()->roles) )             
             <li> <a class="waves-effect waves-dark" href="{{ route('dashboardendorsementdetaillist') }}" aria-expanded="false"><i class="far fa-circle text-info"></i><span class="hide-menu">All Endorsements</span></a></li>                
                @endif
     <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Claims</span></a>
    <ul aria-expanded="true" class="collapse">
        
        <li> 
            <a href="{{ route('claimlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>All claims</a>
        </li> 


    </ul>
</li>                       

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Complaint</span></a>
    <ul aria-expanded="true" class="collapse">
       
        <li> 
            <a href="{{ route('dashboardcomplaintlist',1) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Pending</a>
        </li> 

        <li> 
            <a href="{{ route('dashboardcomplaintlist',2) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Completed</a>
        </li> 


    </ul>
</li>   
<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-layout-grid2"></i><span class="hide-menu">Reports</span></a>
    <ul aria-expanded="false" class="collapse">
        
        <li> 
            <a href="{{ route('reportrenewalrequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Renewal request report</a>
        </li>
         <li> 
                                        <a href="{{ route('renewalreport') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Renewal report</a>
        </li>

        <li> 
            <a href="{{ route('policycompliant') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Complaint report</a>
        </li>
        <li> 
            <a href="{{ route('claimreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Claim report</a>
        </li>
        
        <li> 
            <a href="{{ route('operationrequestreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Operation request report</a>
        </li>
         <li> 
            <a href="{{ route('endorsementrequestslafilter') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Operation SLA report</a>
        </li>
                  
              <li> 
            <a href="{{ route('customersurveyreportform') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Customer survey send report</a>
        </li>
               
        
        

    </ul>
</li>         

                 