 <li> <a class="waves-effect waves-dark" href="{{ route('salestargetboard') }}" aria-expanded="false"><i class="far fa-circle text-danger"></i><span class="hide-menu">Sales Dashboard</span></a></li> 

 <li> <a class="waves-effect waves-dark" href="{{ route('salesrevenue') }}" aria-expanded="false"><i class="far fa-circle text-danger"></i><span class="hide-menu">Sales analysis board</span></a></li>

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Customers</span></a>
    <ul aria-expanded="false" class="collapse">


        <li> 
            <a href="{{ route('managementdashboard') }}">
                <i class="mdi mdi-star-circle text-danger"></i>All customers</a>
        </li> 
        <li> 
            <a href="{{ route('renewalnotificationlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Upcoming renewals</a>
        </li> 
                               

    </ul>
</li> 

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Leads</span></a>
    <ul aria-expanded="false" class="collapse">


     <li> 
                                        <a href="{{ route('customeradd') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Add Lead</a>
                                    </li> 
     
                                    
                                    <li> 
                                        <a href="{{ route('leads') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Active Leads</a>
                                    </li> 
                                      <li> 
                                        <a href="{{ route('inactiveleads') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Inactive Leads</a>
                                    </li> 
                                    
                                   
                                    
                                    

    </ul>
</li> 




<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Requests</span></a>
                                <ul aria-expanded="true" class="collapse">
                                    <li> 
                                        <a href="{{ route('newrequest',0) }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Add request</a>
                                    </li> 
                                
                                     <li> 
                                        <a href="{{ route('salescrmlist') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>All request</a>
                                    </li> 
                            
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

<li> 
    <a href="{{ route('listpolicyfilter',2) }}">
        <i class="mdi mdi-star-circle text-danger"></i>Policies</a>
</li> 
<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Operation requests</span></a>
    <ul aria-expanded="true" class="collapse">
        <li> 
            <a href="{{ route('newendorsementrequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Add requests</a>
        </li> 

        <li> 
            <a href="{{ route('dashboardendorsementlist',0) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Pending<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['operationCountDetails'][0]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('dashboardendorsementlist',1) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Completed<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['operationCountDetails'][1]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('dashboardendorsementlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>All requests<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['operationCountDetails'][2]}}</span></a>
        </li>
        
        
        

    </ul>
</li>
<li> <a class="waves-effect waves-dark" href="{{ route('dashboardendorsementdetaillist') }}" aria-expanded="false"><i class="far fa-circle text-info"></i><span class="hide-menu">All Endorsements</span></a></li>                                    

<li> <a class="waves-effect waves-dark" href="{{ route('manangementcommissionlisting') }}" aria-expanded="false"><i class="mdi mdi-account-multiple-outline text-info"></i><span class="hide-menu">Source approval</span></a></li>

<li> <a class="waves-effect waves-dark" href="{{ route('dashboardcomplaintlist') }}" aria-expanded="false"><i class="far fa-circle text-info"></i><span class="hide-menu">Complaints</span></a></li>
<li>    <a href="{{ route('claimlist') }}">        <i class="mdi mdi-star-circle text-danger"></i>Claims</a></li> 


<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Reports</span></a>
    <ul aria-expanded="false" class="collapse">
        <li> 
            <a href="{{ route('corporatepipelinereport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Corporate pipeline report</a>
        </li>
        <li> 
            <a href="{{ route('financeproductionreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Production Report</a>
        </li>
        <li> 
            <a href="{{ route('renewalreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Renewal report</a>
        </li>
        <li> 
            <a href="{{ route('salesrequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Sales Request status</a>
        </li>
        <li> 
            <a href="{{ route('operationrequestreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Operation request report</a>
        </li>

        <li> 
            <a href="{{ route('reportrenewalrequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Renewal request report</a>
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
            <a href="{{ route('saleslead') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Leads Report</a>
        </li>
        <li> 
            <a href="{{ route('salescustomer') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Customer Report</a>
        </li>
        <li> 
            <a href="{{ route('exportlogfilterform') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Export log</a>
        </li>


    </ul>
</li>
