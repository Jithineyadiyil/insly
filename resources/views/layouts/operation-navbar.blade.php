                         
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
       @if(in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles) )                   
         <li> 
            <a href="{{ route('selfhandledcustomer') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Self-handled customers</a>
        </li>  
      @endif
      

    </ul>
</li>  

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Policies</span></a>
    <ul aria-expanded="false" class="collapse">

        <li> 
            <a href="{{ route('technicalPolicyDetails') }}">
                <i class="mdi mdi-star-circle text-danger"></i>All policies</a>
        </li>
        <li> 
            <a href="{{ route('listpolicyfilter',1) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Posted</a>
        </li>
        <li> 
            <a href="{{ route('renewalnotificationlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Pending for renewals</a>
        </li> 



    </ul>
</li>



<!-- <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">New sales</span></a>
<ul aria-expanded="false" class="collapse">
   <li> 
   <a href="{{ route('newrequest',0) }}">
           <i class="mdi mdi-star-circle text-danger"></i>Add request</a>
   </li> 
   
<li> 


       <a href="{{route('dashboardrequestfilter',['new',0]) }}">
           <i class="mdi mdi-star-circle text-danger"></i>Pending</a>
   </li> 
   <li> 
       <a href="{{route('dashboardrequestfilter',['new',1]) }}">
           <i class="mdi mdi-star-circle text-danger"></i>Completed</a>
   </li> 
   
    <li> 
       <a href="{{route('dashboardrequestfilter',['new',2]) }}">
           <i class="mdi mdi-star-circle text-danger"></i>Lost</a>
   </li>  


</ul>
</li>   -->                                






<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Renewal request</span></a>
    <ul aria-expanded="false" class="collapse">
        <li> 
            <a href="{{ route('newrequest',0) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Add request</a>
        </li> 

        @if(in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles) )
        <li> 
            <a href="{{ route('salescrmlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>All request</a>
        </li> 
        @endif

        <li> 


            <a href="{{route('dashboardrequestfilter',['renewal',0]) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Pending <span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['renewal'][0]}}</span></a>
        </li> 
        <li> 
            <a href="{{route('dashboardrequestfilter',['renewal',1]) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Completed<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['renewal'][1]}}</span></a>
        </li> 
        <li><a href="{{route('dashboardrequestfilter',['renewal',3]) }}">Rejected<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['renewal'][3]}}</span></a></li>
                                    
        <li> 
            <a href="{{route('dashboardrequestfilter',['renewal',2]) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Lost<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['requestcountDetails']['renewal'][2]}}</span></a>
        </li>  


    </ul>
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
            <a href="{{ route('dashboardendorsementlist',2) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Awaiting finance approval<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['operationCountDetails'][3]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('dashboardendorsementlist',3) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Awaiting invoice<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['operationCountDetails'][4]}}</span></a>
        </li>
        <li> 
            <a href="{{ route('dashboardendorsementlist',4) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Canceled<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['operationCountDetails'][5]}}</span></a>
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



<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Policy request</span></a>
    <ul aria-expanded="true" class="collapse">
        <li> 
            <a href="{{ route('newmalpraciserequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Add request</a>
        </li> 
        <li> 
            <a href="{{ route('listassignedmalrequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>List</a>
        </li> 



    </ul>
</li>  

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Endorsements</span></a>
    <ul aria-expanded="true" class="collapse">
        <li> 
            <a href="{{ route('endorsementlist',0) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Pending<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['endorsementCountDetails'][0]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('endorsementlist',1) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Rejected<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['endorsementCountDetails'][1]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('endorsementlist',2) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Completed<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['endorsementCountDetails'][2]}}</span></a>
        </li>


    </ul>
</li>  


<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Claims</span></a>
    <ul aria-expanded="true" class="collapse">
        <li> 
            <a href="{{ route('newclaim') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Add claims</a>
        </li> 
        <li> 
            <a href="{{ route('customerclaimfilter',14) }}">
                <i class="mdi mdi-star-circle text-danger"></i>New<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['claimCountDetails'][0]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('customerclaimfilter',1) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Opened<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['claimCountDetails'][1]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('customerclaimfilter',2) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Closed<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['claimCountDetails'][2]}}</span></a>
        </li> 


        <li> 
            <a href="{{ route('claimlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>All claims<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['claimCountDetails'][3]}}</span></a>
        </li> 


    </ul>
</li>                       

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Complaint</span></a>
    <ul aria-expanded="true" class="collapse">
        <li> 
            <a href="{{ route('newcomplaint') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Add complaint</a>
        </li> 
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

<!--<li> <a class="waves-effect waves-dark" href="{{ route('allpaymentlist') }}" aria-expanded="false"><i class="far fa-circle text-info"></i><span class="hide-menu">Payments</span></a></li>-->

@if( Auth::user()->id ==19)                   
<li> <a class="waves-effect waves-dark" href="{{ route('commissionlisting') }}" aria-expanded="false"><i class="mdi mdi-account-multiple-outline text-info"></i><span class="hide-menu">Source approval</span></a></li>                
@endif
@if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)) 
<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Production confirmation</span></a>
    <ul aria-expanded="false" class="collapse">


        <li> 
            <a href="{{ route('operationconfirmview') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Confirm</a>
        </li> 
        <li> 
            <a href="{{ route('operationconfirmationlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>List of confirmation</a>
        </li> </ul>

</li>   
@endif

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-layout-grid2"></i><span class="hide-menu">Reports</span></a>
    <ul aria-expanded="false" class="collapse">
        <li> 
            <a href="{{ route('operationrequestreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Operation request report</a>
        </li>
        <li> 
            <a href="{{ route('operationliferequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Life policy request report</a>
        </li>

        <li> 
            <a href="{{ route('salescustomer') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Customer Report</a>
        </li>
        @if(in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) )
        <li> 
            <a href="{{ route('financeproductionreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Production Report</a>
        </li>

        @endif
         @if(in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles))
        
         <li> 
                                        <a href="{{ route('allpolicyreportlist') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Policy report</a>
                                    </li> 
        
        @endif
        <li> 
            <a href="{{ route('policycompliant') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Complaint report</a>
        </li>
        <li> 
            <a href="{{ route('claimreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Claim report</a>
        </li>
        <li> 
            <a href="{{ route('endorsementreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Endorsement report</a>
        </li>
        <li> 
            <a href="{{ route('reportrenewalrequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Renewal request report</a>
        </li>
        <li> 
            <a href="{{ route('renewalreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Renewal report</a>
        </li>

    </ul>
</li>           

