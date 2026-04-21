                         
<li> <a class="waves-effect waves-dark" href="http://dib.fortiddns.com:8086/auth/autologin?id=1" aria-expanded="false" target="_blank"><i class="far fa-circle text-danger"></i><span class="hide-menu">Accounting</span></a></li>   

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Customers</span></a>
    <ul aria-expanded="false" class="collapse">
        <li> 
            <a href="{{ route('customeradd') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Add Lead</a>
        </li>
        <li> 
            <a href="{{ route('dashboardcustomers') }}">
                <i class="mdi mdi-star-circle text-danger"></i>All customers</a>
        </li> 

        <li> 
            <a href="{{ route('leads') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Leads</a>
        </li> 

    </ul>
</li>  








<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Policies</span></a>
    <ul aria-expanded="true" class="collapse">
        <li> 
            <a href="{{ route('technicalPolicyDetails') }}">
                <i class="mdi mdi-star-circle text-danger"></i>All policies</a>
        </li>
        <li> 
            <a href="{{ route('dashboardfinancepolicylist',0) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Pending <span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['policyCountDetails'][0]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('dashboardfinancepolicylist',1) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Rejected<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['policyCountDetails'][2]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('dashboardfinancepolicylist',2) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Completed<span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['policyCountDetails'][1]}}</span></a>
        </li>


    </ul>
</li>

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Endorsements</span></a>
    <ul aria-expanded="true" class="collapse">
        <li> 
            <a href="{{ route('financeendorsementlist',0) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Pending <span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['endorsementCountDetails'][0]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('financeendorsementlist',1) }}">
                <i class="mdi mdi-star-circle text-danger"></i>Rejected <span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['endorsementCountDetails'][1]}}</span></a>
        </li> 
        <li> 
            <a href="{{ route('financeapprovedendorsementlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Completed <span class="badge badge-pill badge-primary ml-auto">{{$navbarValues['endorsementCountDetails'][2]}}</span></a>
        </li>


    </ul>
</li>

<!--         <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Collection</span></a>
                                <ul aria-expanded="false" class="collapse">
                                    <li> 
                                        <a href="{{ route('invoicelist') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Invoices</a>
                                    </li>
                                    <li> 
                                        <a href="{{ route('invoicepayment') }}">
                                            <i class="mdi mdi-star-circle text-danger"></i>Payments</a>
                                    </li>
                                </ul>
                            </li>-->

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


<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Collection</span></a>
    <ul aria-expanded="false" class="collapse">
        <li> 
            <a href="{{ route('collectionfilterform') }}">
                <i class="mdi mdi-star-circle text-danger"></i>SOA</a>
        </li>
         <li> 
            <a href="{{ route('ageingreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Aging Report</a>
        </li>
        <li> 
            <a href="{{ route('allpaymentlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Payments</a>
        </li>
        <li> 
            <a href="{{ route('openbalancelist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Open balance</a>
        </li>
         <li> 
            <a href="{{ route('paymentimportform') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Import payments</a>
        </li>
    </ul>
</li>  

@if(in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_SUPERVISOR', Auth::user()->roles))
<li> <a class="waves-effect waves-dark" href="{{ route('setperiodlock') }}" aria-expanded="false" ><i class=" fas fa-lock text-danger"></i><span class="hide-menu">Accounting period</span></a></li>   
@endif   

<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Production confirmation </span></a>
    <ul aria-expanded="false" class="collapse">


        <li> 
            <a href="{{ route('technicalconfirmationlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Technical</a>
        </li> 
        <li> 
            <a href="{{ route('operationconfirmationlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Operation</a>
        </li> </ul>

</li>                                                                                                                                  



<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Reports</span></a>
    <ul aria-expanded="false" class="collapse">
        <li> 
            <a href="{{ route('allpolicyreportlist') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Policy report</a>
        </li> 

        <li> 
            <a href="{{ route('invoicereport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Invoice Report</a>
        </li>
       
        <li> 
            <a href="{{ route('financeproductionreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Production Report</a>
        </li>

        <li> 
            <a href="{{ route('installmentreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Installment Report</a>
        </li>
        <li> 
            <a href="{{ route('financepostrequestreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Post request report</a>
        </li>
        <li> 
            <a href="{{ route('reportrenewalrequest') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Renewal request report</a>
        </li>
        <li> 
            <a href="{{ route('operationrequestreport') }}">
                <i class="mdi mdi-star-circle text-danger"></i>Operation request report</a>
        </li>

    </ul>
</li>
