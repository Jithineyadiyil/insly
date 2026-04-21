
@extends('layouts.elite_fullwidth',['sidemenustatus' => array(),'countDetails'=>array(),'notificationCount'=>array() ] )


@section('content')

     
<!--                  content here  -->
<!--TAB AREA-->
<div class="row">
   @section('headtitle')
Customer <i class="fas fa-angle-double-right"></i><span class='text-blue' style='font-size:25px'> @if(!empty($customers->customerName)) {{$customers->customerName}} @endif</span>
@endsection
 
    
    
    
    
    
    
    <div class="col-md-12 card" >
        
        
        <ul class="nav nav-tabs" role="tablist">
            <li id="tab_overview" class="nav-item" onclick="TAB.select('overview', null, 1,'customeroverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'overview' ? 'active' : '' }}" data-toggle="tab" href="#content_overview" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Overview</span></a> </li>
            @if($policyCount >0)
                <li id="tab_policy" class="nav-item" onclick="TAB.select('policy', '{{route('policylisting', $customers->customId)}}', 0,'customeroverviewtab')"> <a class="nav-link {{ !empty($overviewTab) && $overviewTab == 'policy' ? 'active' : '' }}" data-toggle="tab" href="#content_policy" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Policies ({{$policyCount}})</span></a> </li>
            @endif

            @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles))  
                <li id="tab_quotes" class="nav-item" onclick="TAB.select('quotes', '{{route('quotelisting', $customers->customId)}}', 0,'customeroverviewtab')"> <a class="nav-link {{ !empty($overviewTab) && $overviewTab == 'quote' ? 'active' : '' }}" data-toggle="tab" href="#content_quotes" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Quotes ({{$quoteCount}})</span></a> </li>
            @endif



            <li id="tab_crm" class="nav-item" onclick="TAB.select('crm', '{{route('quoterequestlist', $customers->customId)}}', 0,'customeroverviewtab')"> <a class="nav-link {{ !empty($overviewTab) && $overviewTab == 'crm' ? 'active' : '' }}" data-toggle="tab" href="#content_crm" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Requests ({{$requestData}})</span></a> </li>
            <li id="tab_document" class="nav-item" onclick="TAB.select('document', '{{route('customerdocdata', $customers->customId)}}', 0,'customeroverviewtab')"> <a class="nav-link {{ !empty($overviewTab) && $overviewTab == 'document' ? 'active' : '' }}" data-toggle="tab" href="#content_document" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Documents ({{$documentcount}})</span></a> </li>
            <li id="tab_log" class="nav-item" onclick="TAB.select('log', '{{route('customerlogdata', $customers->customId)}}', 0,'customeroverviewtab')"> <a class="nav-link {{ !empty($overviewTab) && $overviewTab == 'log' ? 'active' : '' }}" data-toggle="tab" href="#content_log" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Log</span></a> </li>
            <li id="tab_timeline" class="nav-item" onclick="TAB.select('timeline', '{{route('customertimeline',[$customers->customId,date('Y')])}}', 0, 'customeroverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'timeline' ? 'active' : '' }}" data-toggle="tab" href="#content_timeline" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="fa fa-th-list"></i></span> <span class="hidden-xs-down">Timeline</span></a> </li>
            <li id="tab_users" class="nav-item" onclick="TAB.select('users', null, 0, 'customeroverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'users' ? 'active' : '' }}" data-toggle="tab" href="#content_users" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="fas fa-users"></i></span> <span class="hidden-xs-down">Active users</span></a> </li>
            <li id="tab_activity" class="nav-item" onclick="TAB.select('activity', null, 0, 'customeroverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'activity' ? 'active' : '' }}" data-toggle="tab" href="#content_activity" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="fas fa-users"></i></span> <span class="hidden-xs-down">Activities</span></a> </li>
            <li id="tab_management" class="nav-item" onclick="TAB.select('management', null, 0, 'customeroverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'management' ? 'active' : '' }}" data-toggle="tab" href="#content_activity" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="fas fa-users"></i></span> <span class="hidden-xs-down">Customer management</span></a> </li>
            <li id="tab_management" class="nav-item" onclick="TAB.select('emails', null, 0, 'customeroverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'emails' ? 'active' : '' }}" data-toggle="tab" href="#content_emails" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="fas fa-users"></i></span> <span class="hidden-xs-down">Emails</span></a> </li>

        </ul>
        

    </div>
</div>
<!--TAB CONTENT AREA-->
<div class="row card">

        <div id="content_overview" class="tabcontent col-md-12 card-body  ribbon-wrapper-reverse card" >
            @if($policyCount >0)
            @php
            if(!is_null($policyAmountDetails['active'])) {
            $totalAmount = $policyAmountDetails['active']->grossAmount+$policyAmountDetails['active']->endorsementAmount;
            } else {
                $totalAmount = 0;
            }
             
            
            @endphp
            @if($totalAmount <=500000)
             <div class="ribbon ribbon-bookmark ribbon-right ribbon-danger">Small</div>
            @elseif($totalAmount <=3000000)
             <div class="ribbon ribbon-bookmark ribbon-right ribbon-danger">Medium</div>
            @elseif($totalAmount <=10000000)
             <div class="ribbon ribbon-bookmark ribbon-right ribbon-danger">Large</div>
            @elseif($totalAmount >10000000)
             <div class="ribbon ribbon-bookmark ribbon-right ribbon-danger">Key account</div>
            @endif
           
            @endif
            <div class="row">
  
                
                
                <div id="main-content" class="col-md-7">
                    <div id="panel-customer_overview" class="panel panel-default open">
                        <div class="panel-heading">
            @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)  || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles)|| in_array("ROLE_OPERATION_HEAD", Auth::user()->roles) || in_array("ROLE_OPERATION_LEAD", Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || Auth::user()->id == $customers->sales_person || Auth::user()->id == $customers->created_user)                
            <ul class="panel-actions list-inline pull-right">
               
                <li ><a href="{{ route('editcustomer',$customers->customId)}}"><button type="button" class="btn btn-success btn-rounded"><i class="fas fa-edit"></i> Edit</button></a></li>
                 <li ><a href="{{ route('newrequest',$customers->customId)}}"><button type="button" class="btn btn-success btn-rounded"><i class="fas fa-plus"><div class="notify" > <span class="heartbit" style='top:-16px;'></span> <span class="point" style='top:-4px;'></span> </div></i>Add request</button></a></li>
                 @if( $customerflag == false && $customers->company_status == 1 &&  $customers->approve_status == 1 &&  (  in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles)  ||   Auth::user()->id == $customers->sales_person || Auth::user()->id == $customers->created_user))
                    <li><a href="javascript:void(0)" class="leadbutton" submit_url="{{ route('changeleadstatus')}}" data-action="4"><button type="button" class="btn btn-success btn-rounded"><i class="fas fa-edit"></i> Lost</button></a></li>
                 @endif 
                 @if( $customerflag == false && $customers->company_status == 0  &&  in_array('ROLE_SALES_MANAGER', Auth::user()->roles) )
                  <li><a href="javascript:void(0)" class="leadbutton" submit_url="{{ route('changeleadstatus')}}" data-action="2"><button type="button" class="btn btn-success btn-rounded"><i class="fas fa-delete"></i>Activate</button></a></li>
                 @endif 
                 
           </ul>
            @elseif(in_array('ROLE_MANAGEMENT_ADMIN', Auth::user()->roles) && $customerflag == false )
            <ul class="panel-actions list-inline pull-right">
               @if($customers->approve_status == 0 && $customers->company_status == 1)
                <li><a href="javascript:void(0)" class="leadbutton" submit_url="{{ route('changeleadstatus')}}" data-action="1"><button type="button" class="btn btn-success btn-rounded"><i class="fas fa-edit"></i> Approve</button></a></li>
                @elseif($customers->company_status == 1 &&  $customers->approve_status == 1 )
                <li><a href="javascript:void(0)" class="leadbutton" submit_url="{{ route('changeleadstatus')}}" data-action="3"><button type="button" class="btn btn-success btn-rounded"><i class="fas fa-delete"></i>Lost</button></a></li>
                @elseif($customers->company_status == 0 )
                <li><a href="javascript:void(0)" class="leadbutton" submit_url="{{ route('changeleadstatus')}}" data-action="2"><button type="button" class="btn btn-success btn-rounded"><i class="fas fa-delete"></i>Activate</button></a></li>
                @endif 
           </ul>
              @endif              
                            <h3 class="panel-title">Customer info</h3></div>
            <div id="customer_overview" class="panel-collapse panel-body">
                
                                    
                                   
                          
                <table class="info-table">
                    <tbody>
                        <tr><td style='width:55%'>Customer type:</td><td>{{ ($customers->type ==1) ? 'Company' : 'Individual' }}</td></tr>
                        <tr><td>Customer category:</td><td>{{$customers->customer_category}}</td></tr>
                        <tr><td>Name:</td><td>{{$customers->customerName}}</td></tr>
                        <tr><td>ID code / reg no:</td><td>{{$customers->id_code}}</td></tr>
                        <tr><td>Customer code:</td><td>{{$customers->customer_code}}</td></tr>
                         <tr><td>Province:</td><td>{{$customers->province}}</td></tr>
                          <tr><td>Region:</td><td>{{$customers->region}}</td></tr>
                        <tr><td>City:</td><td>{{$customers->city}}</td></tr>
                        <tr class="subtitle"><th colspan="2" style='font-weight:600'>Contact info</th></tr>
                        <tr><td>E-mail address:</td><td><a>{{$customers->customerEmail}}</a></td></tr>
                        <tr><td>Phone:</td><td class="phoneNumber">{{$customers->customerPhone}}</td></tr>
                        <tr><td>Mobile phone:</td><td class="phoneNumber">{{$customers->mobile}}</td></tr>
                        <tr><td>Preferred communication channel:</td><td>{{$customers->prefered_communication_type}}</td></tr>
                        <tr class="subtitle"><th colspan="2" style='font-weight:600'>Customer management</th></tr>
                        <tr><td><span style="color:red">Sale person:</span></td><td><span class="person-popover" style="color:red" data-toggle="popover" data-title="Sale person" data-content="{{$customers->saleperson}}" data-original-title="" title="">{{$customers->saleperson}}</span></td></tr>
                        <tr><td><span style="color:red"> Customer relation officer:</span></td><td><span class="person-popover" style="color:red" data-toggle="popover" data-title="CRO" data-content="{{$customers->accountManager}}" data-original-title="" title="">{{$customers->accountManager}}</span></td></tr>
                        <tr><td><span style="color:red"> Policy admin:</span></td><td><span class="person-popover" style="color:red" data-toggle="popover" data-title="POLICY ADMIN" data-content="{{$customers->policyAdmin}}" data-original-title="" title="">{{$customers->policyAdmin}}</span></td></tr>
                        <tr><td><span style="color:red"> Renewal officer:</span></td><td><span class="person-popover" style="color:red" data-toggle="popover" data-title="RENEWAL OFFICER" data-content="{{$renewalofficer}}" data-original-title="" title="">{{$renewalofficer}}</span></td></tr>
                        <tr><td>Channel:</td><td>{{ucfirst($customers->channel)}}</td></tr>
                         <tr><td>Source:</td><td>{{ucfirst($customers->source)}}</td></tr>
                         
                        <tr><td>Sale person:</td><td><span class="person-popover" data-toggle="popover" data-title="Sale person" data-content="{{$customers->saleperson}}" data-original-title="" title="">{{$customers->saleperson}}</span></td></tr>
                         @if($customers->customer_assignedby !='')
                        <tr><td>Assigned by:</td><td><span class="person-popover" data-toggle="popover" data-title="Assigned By" data-content="{{$customers->assignedby}}" data-original-title="" title="">{{$customers->assignedby}}</span></td></tr>
                        @endif
                        <tr><td>Customer group:</td><td>{{$customers->customer_group}}</td></tr>
                        <tr><td>Language:</td><td>english</td></tr>
                        <tr><td>Created date:</td><td>{{date("d.m.Y H:i",strtotime($customers->created_at))}}</td></tr>
                        <tr><td>Last updated date:</td><td>{{date("d.m.Y H:i",strtotime($customers->updated_at))}}</td></tr>
                        
                    </tbody>
                </table>
            </div></div>
                    
<!--                 Existing policy details   -->
<div id="panel-customer_address" class="panel panel-default open">
                <div class="panel-heading">
            
<h3 class="panel-title">Existing policy details</h3>
                </div>
<div id="customer_exist_policydetails" class="panel-collapse panel-body">
    
    
              <table class="info-table">
                    <tbody>
                        <tr><td style='width:55%'>Product</td><td>{{ $customers->currentLob  }}</td></tr>
                        <tr><td>Inception date</td><td>{{ ($customers->policy_inception_date !='') ? date('d.m.Y', strtotime($customers->policy_inception_date)):'' }} </td></tr>
                        <tr><td>Current Insurer</td><td>{{$customers->currentIns}}</td></tr>
                        <tr><td>Premium</td><td>{{$customers->current_premium}}</td></tr>
                        
                        <tr><td>No of object</td><td>  {{$customers->current_object_count}}</td></tr>
                       
                    </tbody>
                </table>

   </div>
</div>

                    
                    
 <!--                 Existing policy details   -->                   
                    
                    
            <div id="panel-customer_address" class="panel panel-default open">
                <div class="panel-heading">
                    <ul class="panel-actions list-inline pull-right">
                         <li ><span class="fas fa-plus text-blue dpib_add_contact_address_more" data-toggle="tooltip"  data-url="{{ route('addcustomeraddress',$customers->customId)}}" title="" data-original-title="Add address"></span></li>
                        
                    </ul>
<h3 class="panel-title">Customer addresses</h3>
                </div>
<div id="customer_address" class="panel-collapse panel-body">
    
    
    @if(count($addressDetails) >0)
            <table class="table table-bordered table-striped table-hovered color-table">
                <thead>
                   <tr> <th>ADDRESS</th><th class="nowrap">MODIFIED </th><th class="nowrap"> </th></tr> 
                    
                </thead>
                <tbody>
                    
                    
                    @foreach($addressDetails as $address) 
                    <tr>
                        
                        <td>{{ $address->building_no  }} {{ $address->	street_name  }} {{ $address->	district_name  }}<br />
                            {{ $address->city_name  }}  {{ $address->zip_code  }} {{ $address->additional_no  }}  <br />
                            {{ $address->unit_no  }}
                        </td>
                        <td>{{ $address->modifies_at  }} </td>
                        <td class="nowrap iconactions"><a  class="dpib_editcontactaddress" data-url="{{route('editcontactaddress',[$address->customer_id,$address->id])}}"><span class="fas fa-edit text-blue mr-right" data-toggle="tooltip" title="" data-original-title="Edit a contact address"></span></a><a class="dpib_deletecontactaddress" data-url="{{route('deletecontactaddressconfirm',[$address->customer_id,$address->id])}}"><span class="fas fa-archive text-blue" data-toggle="tooltip" title="" data-original-title="Delete contact person"></span></a></td>
                    </tr>
                     @endforeach

                        
                </tbody></table>
            @endif

   </div>
</div>

<div id="panel-customer_contact" class="panel panel-default open">
    <div class="panel-heading">
                                                                      <ul class="panel-actions list-inline pull-right">
                                                                          <li ><span class="fas fa-plus text-blue dpib_add_contact_person_more" data-toggle="tooltip" title="" data-original-title="Add a contact person"></span></li>
                                                                      </ul>
        <h3 class="panel-title">Contact persons</h3></div>
        <div id="customer_contact" class="panel-collapse panel-body">
            @if(count($contactpersonDetails) >0)
            <table class="table table-bordered table-striped table-hovered">
                <thead>
                   <tr> <th>PERSON</th><th>CONTACTS</th><th class="nowrap"> </th><th class="nowrap"> </th></tr> 
                    
                </thead>
                <tbody>
                    
                    
                    @foreach($contactpersonDetails as $contactperson) 
                    <tr>
                        <td>{{ $contactperson->person_name  }}<br /><small>{{ $contactperson->person_title  }}</small></td>
                        <td>Email: <a href="mailto:{{ $contactperson->email  }}">{{ $contactperson->email  }} </a><br />
                            Mobile: {{ $contactperson->mobile_phone  }} <br />
                            Phone: {{ $contactperson->phone  }}
                        </td>
                        <td>{{ $contactperson->updated_date  }} </td>
                        <td class="nowrap iconactions"><a class="dpib_editcontactperson" data-url="{{route('editcontactperson',[$contactperson->customer_id,$contactperson->id])}}"><span class="fas fa-edit text-blue mr-right" data-toggle="tooltip" title="" data-original-title="Edit a contact person"></span></a><a class="dpib_deletecontactperson" data-url="{{route('deletecontactpersonconfirm',[$contactperson->customer_id,$contactperson->id])}}"><span class="fas fa-archive text-blue" data-toggle="tooltip" title="" data-original-title="Delete contact person"></span></a></td>
                    </tr>
                     @endforeach

                        
                </tbody></table>
            @endif
        </div>
  </div>
<div id="panel-related_customer" class="panel panel-default open">
    <div class="panel-heading">
                                                                      <ul class="panel-actions list-inline pull-right">
                                                                          <li ><span class="fas fa-plus text-blue dpib_connect_customers" data-toggle="tooltip" title="" data-original-title="Connect customer" data-url="{{route('addcontactconnection',[$customers->customId])}}" ></span></li>
                                                                      </ul>
        <h3 class="panel-title">Related customers</h3></div>
        <div id="customer_contact" class="panel-collapse panel-body">
            @if(count($customerRelationdetails) >0)
            <table class="table table-bordered table-striped table-hovered">
                <thead>
                   <tr> <th>RELATED CUSTOMER</th><th>RELATION</th><th class="nowrap"> </th></tr> 
                    
                </thead>
                <tbody>
                    
                    
                    @foreach($customerRelationdetails as $relationdetails) 
                    <tr>
                        <td><a href="{{route('customeroverview',[$relationdetails->related_customer_id])}}"   target="_blank">{{ $relationdetails->name  }}</a></td>
                        <td> {{$relationdetails->relation_type}}</td>
                       
                        <td class="nowrap iconactions"><a  class="dpib_connect_customers_edit" data-url="{{route('editconnectiondetailsform',[$customers->customId, $relationdetails->mainId])}}"><span class="fas fa-edit text-blue mr-right" data-toggle="tooltip" title="" data-original-title="Edit a connection details"></span></a><a class="dpib_deletecustomerconnection" data-url="{{route('deletecustomerconnection',[$customers->customId,$relationdetails->mainId])}}"><span class="fas fa-archive text-blue" data-toggle="tooltip" title="" data-original-title="Delete customer connection"></span></a></td>
                    </tr>
                     @endforeach

                        
                </tbody></table>
            @endif
        </div>
  </div>



                
 </div>
                              <aside class="col-4 row">
                    @if($policyCount >0)

                    <div id="panel-customer_profile" class="panel panel-default open col-12">
                        <div class="panel-heading col-12">
                            <h3 class="panel-title">Policies</h3>
                        </div>
                        <div id="customer_profile" class="panel-collapse panel-body col-12">
                            @if(count($policyAmountDetails) > 0)
                            <table class="table table-sm table-bordered" style="font-size:smaller;">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Gross premium</th>
                                        <th>Customer payable</th>
                                        <th>Comm.</th>
                                    </tr>
                                </thead>
                                <tbody>
                            
                                @foreach($policyAmountDetails as $key => $amountDetails)
                                <tr>
                                    <td class="nowrap" style="color: #000;font-weight: bold">{{$key}}:</td>
                                    <td class="nowrap"><span style="color: #000;font-weight: bold"><b>{{(!empty($amountDetails)) ? number_format($amountDetails->grossAmount,2, '.', ',') :0.00  }}</b></span></td>
                                    <td class="nowrap"><span style="color: #000;font-weight: bold"><b>{{(!empty($amountDetails)) ? number_format($amountDetails->grossAmount + $amountDetails->endorsementAmount+$vatDetails[$key]->installmentVat+$amountDetails->additionAmount,2, '.', ',')  :0.00  }}</b></span></td>
                                    <td class="nowrap"><span style="color: #000;font-weight: bold"><b>{{(!empty($amountDetails)) ? number_format($amountDetails->commision ,2, '.', ',') :0.00  }}</b></span></td>
                                </tr>
                                @endforeach
                            </tbody>
                            </table>
                             @endif
                            

                        </div>
                    </div>
                    @endif
                    <div id="panel-customer_salesopportunities" class="panel panel-default open col-12" style="display:none">
                        <div class="panel-heading"><h3 class="panel-title">Sales opportunities</h3></div>
                        <div id="customer_salesopportunities" class="panel-collapse panel-body">

                        </div>
                    </div>
                    <div id="panel-entries-block" class="panel panel-default open col-12" style="display:none">
                        <div class="panel-heading">
                            <ul class="panel-actions list-inline pull-right">
                                <li><span class="fas fa-plus text-blue" data-toggle="tooltip" title="" data-original-title="Add a task"></span></li>
                            </ul><h3 class="panel-title">Tasks </h3></div>
                            <div id="entries-block" class="panel-collapse panel-body">

                            </div>
                    </div>
                    <div id="panel-customer_reminder" class="panel panel-default open col-12">
                        <div class="panel-heading">
                            <ul class="panel-actions list-inline pull-right">
                                <li ><span class="fas fa-plus text-blue dp_customer_note_add" data-toggle="tooltip" title="" data-original-title="Add"></span></li>
                            </ul><h3 class="panel-title">Notes</h3>
                        </div>
                        <div id="customer_reminder" class="panel-collapse panel-body">
                            <ul class="list-group list-notes" style="padding-left:29px">
                                @if ($notes->count() >0)
                                 @foreach ($notes as $note)
                                     <li style="padding-left: 8px">{{ $note->comment }}</li> 
                                  
                                 @endforeach
                                @else
                                 <li style="padding-left: 8px">No notes.</li>
                                @endif
                                
    <!-- ko if: _.size(notes()) == 0 -->
    
    <!-- /ko -->

    <!-- ko foreach:notes--><!-- /ko -->
</ul>
<div id="add_note_template_1" style="display:none;">
    <textarea class="note_add_entry full-width" name="note_add_entry" rows="10" wrap="soft" default_setting='{{route('newnote', $customers->customId)}}' overview_url="{{route('customeroverview', $customers->customId)}}" style="width:100%"></textarea>
</div>
                            
                            
                            
                            
<div id="add_note_template_2" style="display:none;">
    <textarea class="note_add_entry full-width" name="note_add_entry" rows="10" wrap="soft" data-bind="value: noteAddEntry"></textarea>
    <div class="well" data-bind="fileDrag: multiFileData">
        <div class="form-group row">
            <div class="col-md-6">
                <!-- ko foreach: {data: multiFileData().fileArray, as: 'file'} -->
                <span class="img-rounded thumb" data-bind="css: window.FileIcons.getClassWithColor(file.name), visible: file, text: file.name"></span><br>
                <!-- /ko -->
                <div data-bind="ifnot: multiFileData().fileArray().length">
                    <label class="drag-label">Drag files here</label>
                </div>
            </div>
            <div class="col-md-6">
                
            </div>
        </div>
    </div>
</div>

</div>
                        
</div>
                    
                </aside>
 </div>
 </div>
        
        
        
        
        
        
        
        
    <div id="content_policy" class="tabcontent col-12" rel="{{route('policylisting', $customers->customId)}}" style="display:none">
                Policy display area
                
            </div>

        <div id="content_quotes" class="tabcontent col-12" rel="" style="display:none">
            
            Offer display area
        </div>
        <div id="content_invoice" class="tabcontent col-12" rel="" style="display:none">
            
            invoice display area
        </div>
        <div id="content_document" class="tabcontent col-12" rel="" style="display:none">
            
           document display area 
        </div>
        
        <div id="content_crm" class="tabcontent col-12"  style="display:none">
            crm display area
        </div>

        <div id="content_log" class="tabcontent col-12"  style="display:none;">
           log display area 
            
        </div>
       <div id="content_timeline" class="tabcontent col-12"  style="display:none;" rel="{{route('customertimeline',[$customers->customId,date('Y')])}}">
<!--            timeline display area -->

        </div>
    
      <div id="content_users" class="tabcontent col-12"  style="display:none;" >
       <div class="card open">
            <div class="card-body"> 
               
                <h1 class="card-title col-3">Active users<small></small></h1> </div>
            <div class="table-responsive" style='width:100%;'>
                <table class="display nowrap table table-hover table-striped table-bordered dataTable dpib_client_user_list" width='100%'>
                    <thead>
                        <tr>
                            <th  class="nowrap">Name</th>
                            <th  class="nowrap">Email</th>                      
                            <th  class="nowrap" >Role</th>
                            <th  class="nowrap" >Status</th>
                            <th  class="nowrap" >Active/Deactive from</th>
                             @if ( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) ||  in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)  )
                              <th  class="nowrap" >Action</th>
                             @endif
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div> 

        </div>
                
   
      <div id="content_activity" class="tabcontent col-12"  style="display:none;" >
       <div class="card open">
            <div class="card-body"> 
                   <div class='panel-heading'>
        <ul class="panel-actions list-inline pull-right">
          <li class="dpib_customer_activity_add"><span class="panel-action-add large-size"  data-toggle="tooltip" title="Add activities"><span class="fas fa-plus text-blue large-size"></span></span></li>  
        </ul> 
        <h1 class="panel-title">Activities<small></small></h1>
        </div>
                <h1 class="card-title col-3"><small></small></h1> </div>
            <div class="table-responsive" style='width:100%;'>
                <table class="display nowrap table table-hover table-striped table-bordered dataTable dpib_activity_list" width='100%'>
                    <thead>
                        <tr>
                             <tr>
        
                            <th style="width: 5%" class="nowrap">Activity type</th>                      
                           
                            <th  class="nowrap" >Insurer</th>
                            <th  class="nowrap" >Crm Request</th>
                            <th  class="nowrap" >Endorsement Request</th>
                             <th  class="nowrap" >Claim Request</th>
                            <th  class="nowrap" >Start time</th>
                            <th  class="nowrap" >End time</th> 
                            <th  class="nowrap" >Description</th> 
                            <th  class="nowrap" >Created by</th> 
                        </tr>
                          
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
</div>
        </div> 

        </div>
    
     <div id="content_management" class="tabcontent col-12"  style="display:none;" >

         
         
         <div class="card">
                            <div class="card-body">
                              
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                               
                                                
                                                <th style="text-align:center">Role</th>
                                                <th style="text-align:center"> User</th>
                                                @if ( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) ||  in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)  )
                                                <th></th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr>
                                         
                                               
                                               
                                                <td><span class="label label-info">Customer relation officer:</span> </td>
                                                <td><span style="color:red">{{$customers->accountManager}}</span></td>
                                                 @if ( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) ||  in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles)  || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) )
                                                <td>
                                                    
                                                   <a  
   data-officerid="{{$customers->customId}}" 
   data-customerid="{{$customers->customer_management_user}}">
    <span class="fas fa-edit text-blue mr-right dib_edit_relationofficer" 
          data-toggle="tooltip" 
          title="" 
          data-original-title="Edit customer relation officer" 
          ></span>
</a>
 
                                                    
                                                </td>
                                                 @endif
                                            </tr>
                                            <tr>
                                               
                                               
                                                <td><span class="label label-warning">Policy admin:</span> </td>
                                                <td><span style="color:red">{{$customers->policyAdmin}}</span></td>
                                                 @if ( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) ||  in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)  )
                                                <td>
                                                     
                                                    
                                                    <a class="dpib_document_edit" data-policyadmin="{{$customers->customId}}" data-customerid="{{$customers->policy_admin}}">
                                                        <span class="fas fa-edit text-blue mr-right dib_edit_policyadmin" data-toggle="tooltip" title="" data-original-title="Edit policy admin" ></span>
                                                    </a>
                                                    
                                                </td>
                                                @endif
                                            </tr>
                                            <tr>
                                                
                                                
                                                <td><span class="label label-success">Renewal officer:</span> </td>
                                                <td><span style="color:red">{{$customers->accountManager}}</span></td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
         

        </div>
    
      <div id="content_emails" class="tabcontent col-12"  style="display:none;">
           <div class="card">
               

                            <div class="card-body">
                                <div class='panel-heading'>
                                    <ul class="panel-actions list-inline pull-right">
                                        <li class="dpib_customer_email_add"><span class="panel-action-add large-size"  data-toggle="tooltip" title="Add email"><span class="fas fa-plus text-blue large-size"></span></span></li>  
                                    </ul> 
                                    <h1 class="panel-title">Email <small></small></h1>
                                </div>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                               
                                                
                                                <th style="text-align:center">Email</th>
                                                <th style="text-align:center">Type</th>
                                                <th style="text-align:center"> Created by</th>
                                                <th style="text-align:center"> Last edited by</th>
                                                
                                                @if ( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) ||  in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles) )
                                                <th>Action</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if($customerdetails->crmemails->isNotEmpty())
                                                @php
                                                    $typeDescriptions = [
                                                        'operation' => 'Used for day-to-day operations and billing matters. Operational communications and service-related notifications will be sent to this email',
                                                        'renewal'   => 'Used for communication related to policy renewals. Renewal notifications and related correspondence will be sent to this email',
                                                        'finance'   => 'Used for financial matters and premium collection. Premium notifications and financial correspondence will be sent to this email',
                                                    ];
                                                @endphp
                                            @foreach($customerdetails->crmemails as $email)

                                            <tr>
                                                <td>{{ $email->email }} </td>
                                                <td style="text-align:center"> <span data-toggle="tooltip" title="{{ $typeDescriptions[$email->type] ?? ucfirst($email->type) }}"> {{ ucfirst($email->type) }}
                                                    </span></td>
                                                <td style="text-align:center">{{$email->createdBy->name}}</td>
                                                <td style="text-align:center">{{ optional($email->editedBy)->name }}</td>
                                                 @if ( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) ||  in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles) )
                                                <td>

                                                    <a>
                                                        <span class="fas fa-edit text-blue mr-right dib_edit_customeremail" 
                                                              data-toggle="tooltip" 
                                                              title="" 
                                                              data-original-title="Edit customer email" 
                                                              data-jsondata="{{$email}}"
                                                              data-officerid="{{$email->id}}" 
                                                              data-customerid="{{$email->customer_id}}"
                                                              ></span>
                                                    </a>

                                                    <a>
                                                        <span class="fas fa-trash text-danger dib_delete_customeremail"
                                                              data-toggle="tooltip"
                                                              data-original-title="Delete customer email"
                                                              data-id="{{$email->id}}">
                                                        </span>
                                                    </a>


                                                </td>
                                                @endif
                                            </tr>
                                            @endforeach
                                            @else
                                                @php
                                                $hasEditAccess = in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) ||
                                                in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || 
                                                in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) ||
                                                in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || 
                                                in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || 
                                                in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles);
                                                @endphp

                                            <tr>
                                                <td colspan="{{ $hasEditAccess ? 5 : 4 }}">No emails found</td>
                                            </tr>
                                            </tr>

                                            @endif

                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
            
        </div>           
   
        
</div>
<script id='activity_edit_template' type='text/template'>
    
 {{ Form::open(array('route' => array('saveactivity'), 'name' => 'form_activity','id'=>'form_activity','files'=>'true' )) }}

<div class="dialogform">
     <table class="insly-form">
                                <tbody>
                                   
                                   <tr id="field_attendees" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Title</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                 <input type="text" id="activity_title" name="activity_title" value="" autocomplete="off" maxlength="255" class='form-control'>
                                                   
                                            </div>
                                        </td>
                                    </tr>
             
                                    
                                    <tr id="field_addperson_name" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Activity with</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                               
                                             

                                               

                                              {{ Form::select('activity_with', array(''=>'--Select---',1 => 'Client',2=>'Insurer'),"",array('id' =>'activity_with','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'Type field is mandatory'))}}                                                    

                                            </div>
                                        </td>
                                    </tr> 
                                    
                               
                           <tr id="field_customer_oid" class="field hide"><td class=""><div class="label"><span class="title">Customer</span></div></td><td>
                                                <div class="element">
                                                    
                                               
                                                    <input type="hidden" name="customer_id" id="customer_id" value="{{$customers->customId}}"  />
                                                    
                                                </div>

                                            </td></tr>
                                    
                                    
                               <tr id="field_user" class="field hide dib_insurer">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Insurer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_insurer', [''=>'---- select user ----'] +$insurer, '',array('id' =>'activity_insurer','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>
                                         



                                    <tr id="field_user" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Activity type</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                               
                                                {{ Form::select('activity_type', array(1 => 'Meeting',2=>'Visit',3=>'call',4=>'Task'),"1",array('id' =>'activity_type','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                  


                                            </div>
                                        </td>
                                    </tr>
                                    
                                     <tr id="field_attendees" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Start date</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input type="datetime-local" id="activity_start_date" name="activity_start_date" value="" autocomplete="off" maxlength="255" class='form-control'>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                          <tr id="field_attendees" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">End date</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                 <input type="datetime-local" id="activity_end_date" name="activity_end_date" value="" autocomplete="off" maxlength="255" class='form-control'>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    
                                    <tr id="field_user" class="field hide dib_client">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Requests</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_request', [''=>'---- select request ----'] +$requestDetails, '',array('id' =>'activity_request','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>
                                    
                                    
                                    
                                    <tr id="field_user" class="field hide dib_client">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Endorsement request</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_endorsement', [''=>'---- select endorsement ----']+$endorsementReqDetails , '',array('id' =>'activity_endorsement','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>
                                    
                                    
                                    <tr id="field_user" class="field hide dib_client">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Claims</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_claim', [''=>'---- select claim ----']+$claimDetails , '',array('id' =>'activity_claim','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>
                                    
                                   <tr id="field_subject" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Assign to</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element" style="width:100%">
                                            
                                            
                                               <select name="assigne_employee[]" data-width="auto" class="selectpicker" multiple data-style="form-control btn-info" data-live-search="true">
                                                   
                                                   @foreach($employees as $key=>$emp)
                                            <option value='{{$key}}'>{{$emp}}</option>
                                            @endforeach
                                            
                                        </select>
                                            </div>
                                        </td>
                                    </tr>
                                    

                                    <tr id="field_subject" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Description</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <textarea class="note_add_entry full-width" name="activity_description" rows="10" wrap="soft" ></textarea>
                                            </div>
                                        </td>
                                    </tr>



                                </tbody>
                            </table>
</div>
    {{ Form::close() }}   
    
    
</script>


<script id='claim_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( claimDetails, function( name,key ){ 
        if(selectedreq == name.id) { %>
                
                     <option value=<%- name.id %> selected><%- name.title %></option>
            <% } else { %> 
              <option value=<%- name.id %>><%- name.title %></option>
      <% } %>
    <% }); %>
    

</script>
<script id='request_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( requestDetails, function( name,key ){              
               if(selectedreq == name.id) { %>
                
                     <option value=<%- name.id %> selected><%- name.title %></option>
            <% } else { %> 
              <option value=<%- name.id %>><%- name.title %></option>
      <% } %>
    <% }); %>
    

</script>
<script id='endorsement_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( endrequestDetails, function( name,key ){ 
            if(selectedreq == name.id) { %>
                
                     <option value=<%- name.id %> selected><%- name.title %></option>
            <% } else { %> 
              <option value=<%- name.id %>><%- name.title %></option>
      <% } %>
                        
             
    <% }); %>

</script>
<script id='customerofficer_edit_template' type='text/template'>
    
 {{ Form::open(array('route' => array('updatecustomermanagemetusers'), 'name' => 'form_customermanagement','id'=>'form_customermanagement','files'=>'true' )) }}

<div class="dialogform">
     <table class="insly-form">
                                <tbody>
                                   
                                   
             
                                    
                                    <tr id="field_addperson_name" class="field">
                                        <td style="width:40%">
                                            <div class="label">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Customer relation officer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                               
                                             
 <input type="hidden" name="management_type" value=1 />
  <input type="hidden" name="customer_id" value="{{$customers->customId}}" />                                             

                                              {{ Form::select('customer_officer', $officerslist,$customers->customer_management_user,array('id' =>'customer_officer','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'Type field is mandatory'))}}                                                    

                                            </div>
                                        </td>
                                    </tr> 
                                </tbody>
                            </table>
</div>
    {{ Form::close() }}   
    
    
</script>
    
    <script id='policy_admin_template' type='text/template'>
    
 {{ Form::open(array('route' => array('updatecustomermanagemetusers'), 'name' => 'form_customermanagement','id'=>'form_customermanagement','files'=>'true' )) }}

<div class="dialogform">
     <table class="insly-form">
                                <tbody>
                                   
                                    
                                    <tr id="field_addperson_name" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Policy admin</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                               
                                             
                                             <input type="hidden" name="management_type" value=2 />
                                             <input type="hidden" name="customer_id" value="{{$customers->customId}}" />
                                               

                                              {{ Form::select('policy_admin', $policyadminList,$customers->policy_admin,array('id' =>'policy_admin','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'Type field is mandatory'))}}                                                    

                                            </div>
                                        </td>
                                    </tr> 
                                </tbody>
                            </table>
</div>
    {{ Form::close() }}   
    
    
</script>
        
        <script id='customer_email_add_template' type='text/template'>
    
 {{ Form::open(array( 'name' => 'form_customeremailadd','id'=>'form_customeremailadd','novalidate'=>'novalidate' )) }}
@csrf  
<div class="dialogform">
     <table class="insly-form">
                                <tbody>
                                   
                                    
                                    <tr id="field_addperson_name" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Email</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                               
                                             
                                             
                                             <input type="hidden" name="customer_id" value="{{$customers->customId}}" />
                                                 <input type="hidden" name="customeremail_id" value="<%- customeremail_id  %>" />
                                               
<input type="email" id="contact_email" name="contact_email" value="<%- email %>" autocomplete="off"  class="required form-control" required error-message="Email field is mandatory">
                                                                     

                                            </div>
                                        </td>
                                    </tr> 
                                    
                                      <tr id="field_addperson_name" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Type</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                               
                                                                                                                                       

                                              {{ Form::select(
    'email_type',
    [
        ''=>'--Select type--',
        'operation'=>'Operation',
        'renewal'=>'Renewal',
        'finance'=>'Finance'
    ],
    null,
    [
        'id' =>'email_type',
        'class'=>"selectpicker form-control required", // ✅ IMPORTANT
        'data-container' => 'body', // ✅ for modal fix
        'data-live-search' => 'true', // optional
        'style'=>'width: 100%;',
        'required' =>"required",
        'error-message'=>'Type field is mandatory'
    ]
) }}                                          

                                            </div>
                                        </td>
                                    </tr> 
                                </tbody>
                            </table>
</div>
    {{ Form::close() }}   
    
    
</script>


@endsection
@section('customcss')

<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/dist/css/pages/ribbon-page.css') }} ">
<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }} ">
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}"> 
 <link href="{{asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.css')}}" rel="stylesheet" type="text/css"/>
     <style>

               #form_activity  .bootstrap-select:not([class*=col-]):not([class*=form-control]):not(.input-group-btn) {
                  width: 649px;
               }   

        
    </style>

@endsection
@section('customscript')

<script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('js/global/datatable/moment.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/global/datatable/datetime.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/dibcustom/dib-customer-overview.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/dibcustom/dib-quote-request.js') }}" type="text/javascript"></script>
<script src="{{asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.js')}}" type="text/javascript"></script>
<script  src="{{asset('elitedesign/assets/node_modules/multiselect/js/jquery.multi-select.js')}}" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
        


@endsection
@section('pagescript')
<script>
    var customerOverview ='';
 var ucolumnDefs = [];
  var acolumnDefs = [];
    var userTable = '';
    var activityTable ='';
   $(function() {
     //dp_customer_note_add 
     
//     @if (Session::get('overviewtabselected'))
//         var tabValue = "{!! Session::get('overviewtabselected') !!}";
//         $('#tab_'+tabValue).find('a').trigger('click');
//     @endif

     if (localStorage.getItem('customeroverviewtab') !=null) { var tabValue =localStorage.getItem('customeroverviewtab') ;
         $('#tab_'+tabValue).find('a').trigger('click');
       }
     
     
     
     
     var options ={'contactpersonAddUrl': '{!! route("addcontactperson",$customers->customId) !!}'}
     customerOverview = new Customeroverview(options);
     customerOverview.initialSettings();
     
     var options = {};
      var quoteRequest = new DibQuoterequest(options);
      quoteRequest.initialSetting();
      
      ucolumnDefs.push({"name": 'uname',  "targets": 0, data: function (row, type, val, meta) {
                
                           
                            
                             var subject =    row['name'];

                          
                            row.sortData = row['name'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        ucolumnDefs.push({"name": "username",  "targets": 1, "orderable": true,data: function (row, type, val, meta) {
                            var subject = row['email'];
                            row.sortData = row['email'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        ucolumnDefs.push({"name": 'role',  "targets": 2, "orderable": false, data: function (row, type, val, meta) {
                            var subject = createRoles(row['roles']); 
                            
                            row.sortData = subject;
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    
                   ucolumnDefs.push({
    "name": 'role',
    "targets": 3,
    "orderable": false,
    data: function (row, type, val, meta) {

        var subject = (row['status'] == '1') ? 'Active' : 'Inactive';

        row.sortData = row['status'];
        row.displayData = subject;

        return row;
    },
    render: {
        "_": 'sortData',
        "display": 'displayData',
        'filter': 'displayData'
    }
});
                    
          
        ucolumnDefs.push({"name": 'createdat',  "targets": 4, "orderable": true, data: function (row, type, val, meta) {
                            var subject = $.format.date( row['updated_at'], "dd.MM.yyyy");
                            row.sortData = $.format.date( row['updated_at'], "dd.MM.yyyy"); 
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});   
                    
                     @if ( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) ||  in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)  )
                   ucolumnDefs.push({
    "name": 'action',
    "targets": 5, // adjust index based on your table
    "orderable": false,
    "data": function (row, type, val, meta) {

       var icon = '';

        if (row['status'] == '1') {
            icon = '<i class="fa fa-ban text-danger deactivate-user" ' +
                   'data-id="'+row['id']+'" ' +
                   'style="cursor:pointer;" ' +
                   'title="Deactivate"></i>';
        } else {
            icon = '<i class="fa fa-check text-success activate-user" ' +
                   'data-id="'+row['id']+'" ' +
                   'style="cursor:pointer;" ' +
                   'title="Activate"></i>';
        }

        row.displayData = icon;
        row.sortData = '';


       
        return row;
    },
    "render": {
        "_": 'sortData',
        "display": 'displayData',
        "filter": 'sortData'
    }
}); 
                     @endif
                    
                  
                    
        
       
      userTable =   $('.dpib_client_user_list').DataTable( {
                data: {!! $details !!},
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
                order: [[3, "desc"]],
                pageLength: 10,
                displayLength: 10,
                autoFill: false,
                search: false,
                columnDefs:ucolumnDefs,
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
      
      
     acolumnDefs.push({"name": 'actype',  "targets": 0, data: function (row, type, val, meta) {
      
      
      
                             var subject =    row['activitytypestring'];

                          
                            row.sortData = row['activity_type'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        acolumnDefs.push({"name": "insurer",  "targets": 1, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['insurername'];
                            row.sortData = row['insurername'];
                            row.displayData = subject; 
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                        
         acolumnDefs.push({"name": "crmrequest",  "targets": 2, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['crmReq'];
                            row.sortData = row['crmReq'];
                            row.displayData = subject; 
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        acolumnDefs.push({"name": "endorsementrequest",  "targets": 3, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['endReq'];
                            row.sortData = row['endReq'];
                            row.displayData = subject; 
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        acolumnDefs.push({"name": "claimrequest",  "targets": 4, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['claim_id'];
                            row.sortData = row['claim_id'];
                            row.displayData = subject; 
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        acolumnDefs.push({"name": 'starttime',  "targets": 5, "orderable": false, data: function (row, type, val, meta) {
                             var subject = $.format.date( row['event_start_date'], "dd.MM.yyyy HH:MM");
                            row.sortData = $.format.date( row['event_start_date'], "dd.MM.yyyy HH:MM"); 
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
          
        acolumnDefs.push({"name": 'endtime',  "targets": 6, "orderable": true, data: function (row, type, val, meta) {
                            var subject = $.format.date( row['event_end_date'], "dd.MM.yyyy HH:MM");
                            row.sortData = $.format.date( row['event_end_date'], "dd.MM.yyyy HH:MM"); 
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
                        
      acolumnDefs.push({"name": 'description',  "targets": 7, "orderable": true, data: function (row, type, val, meta) {
                            var subject =  row['description'];
                            row.sortData = row['description'];
                            row.displayData = subject; 
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
     acolumnDefs.push({"name": 'description',  "targets": 8, "orderable": true, data: function (row, type, val, meta) {
                            var subject =  row['userName'];
                            row.sortData = row['userName'];
                            row.displayData = subject; 
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
    
    
    activityTable =   $('.dpib_activity_list').DataTable( {
                data: {!! $eventdetails !!},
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
                order: [[3, "desc"]],
                pageLength: 10,
                displayLength: 10,
                autoFill: false,
                search: false,
                columnDefs:acolumnDefs,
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
      
      
      $(document).on('click',".dpib_customer_activity_add",function(){
      $("#db_activity_editpopup").remove();
                    
                    
                        var template = _.template($("#activity_edit_template").html());      
                      
                        var result = template();
                    
                   
                    
                $('body').append('<div id="db_activity_editpopup" title="Create activity" style="display:none" >'+result+' </div>');
                    
                         var dialogElement = $("#db_activity_editpopup");

                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Edit": {
                            class: "primary btn waves-effect waves-light btn-rounded btn-success",
                            text:"Save",
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                 
                              $("form#form_activity").submit();

                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                            text:"cancel",
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    },
                    open: function (event, ui) {
                       
           
        $('.selectpicker').selectpicker();
        
       
        
                    }
   }); 
      });

      
       $(document).off('change', '#activity_with');
        $(document).on('change', '#activity_with', function () {
            $(".dib_client").hide();
            $(".dib_insurer").hide();
            $(".preloader").show();
            if ($(this).val() == 1) {
                $(".dib_client").show();
                
                //client
            }  else if($(this).val() == 2) {
                $(".dib_insurer").show();
                //insurer
            } else {
            $(".dib_client").hide();
            $(".dib_insurer").hide();
            }
            $(".preloader").hide();

        });
        
        /*****************************************************************LEAD BUTTON CLICK HANDLING AREA***********************************************************************************/
        
        $(document).off('click', '.leadbutton');
        $(document).on('click', '.leadbutton', function () {
         
            $(".preloader").show();
            
                 $.ajax({
                        url: "{!! route('changeleadstatus') !!}",
                        headers:{
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                        type: "post",
                        data:{actionvalue:$(this).data('action'),lead:"{{$customers->customId}}" }

                }).done(function (data) {
      
                          location.reload();

                    });
            

        });
        
      /*****************************************************************LEAD BUTTON CLICK HANDLING AREA***********************************************************************************/ 
      
       /*****************************************************************RELATION OFFICER EDIT BUTTON CLICK HANDLING AREA***********************************************************************************/ 
        
      $(document).off('click', '.dib_edit_relationofficer');
        $(document).on('click', '.dib_edit_relationofficer', function () {
         
            $("#db_customerofficer_editpopup").remove();
                    
                    
                var template = _.template($("#customerofficer_edit_template").html());
                var result = template();
                
                $('body').append('<div id="dib_customerofficer_editpopup" title="Edit customer relation officer" style="display:none" >'+result+' </div>');
                    
                         var dialogElement = $("#dib_customerofficer_editpopup");

                            dialogElement.dialog({
                                width: 900,
                                resizable: false,
                                bgiframe: true,
                                modal: true,
                                buttons: {
                                    "Edit": {
                                        class: "primary btn waves-effect waves-light btn-rounded btn-success",
                                        text:"Save",
                                        click: function () {
                                            DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                                          $("form#form_customermanagement").submit();

                                        }
                                    },
                                    "cancel": {
                                        class: "btn waves-effect waves-light btn-rounded btn-danger",
                                        text:"cancel",
                                        click: function () {
                                            dialogElement.dialog('close');
                                            dialogElement.remove();
                                        }
                                    }
                                },
                                open: function (event, ui) {

                                }
                            }); 
           
        });
        
       /*****************************************************************POLICY ADMIN EDIT BUTTON CLICK HANDLING AREA***********************************************************************************/  
            $(document).off('click', '.dib_edit_policyadmin');
               $(document).on('click', '.dib_edit_policyadmin', function () {

                       var template = _.template($("#policy_admin_template").html());      
                       var result = template();

                       $('body').append('<div id="dib_policyadmin_editpopup" title="Edit policy admin" style="display:none" >'+result+' </div>');

                                var dialogElement = $("#dib_policyadmin_editpopup");

                                   dialogElement.dialog({
                                       width: 900,
                                       resizable: false,
                                       bgiframe: true,
                                       modal: true,
                                       buttons: {
                                           "Edit": {
                                               class: "primary btn waves-effect waves-light btn-rounded btn-success",
                                               text:"Save",
                                               click: function () {
                                                   DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                                                 $("form#form_customermanagement").submit();

                                               }
                                           },
                                           "cancel": {
                                               class: "btn waves-effect waves-light btn-rounded btn-danger",
                                               text:"cancel",
                                               click: function () {
                                                   dialogElement.dialog('close');
                                                   dialogElement.remove();
                                               }
                                           }
                                       },
                                       open: function (event, ui) {

                                       }
                                   }); 




               });
      
      
   }); //end of $function
   
   /*****************************************************************CUSTOMER USER ACTIONS***********************************************************************************/
   $(document).on('click', '.deactivate-user', function () {
    var userId = $(this).data('id');

    if(confirm('Are you sure you want to deactivate this user?')) {
        $.post('/user/' + userId + '/deactivate', {_token: '{{ csrf_token() }}'}, function () {
            location.reload();
        });
    }
});

$(document).on('click', '.activate-user', function () {
    var userId = $(this).data('id');

    if(confirm('Are you sure you want to activate this user?')) {
        $.post('/user/' + userId + '/activate', {_token: '{{ csrf_token() }}'}, function () {
            location.reload();
        });
    }
});

 /*****************************************************************CUSTOMER EMAIL ACTIONS***********************************************************************************/
$(document).on('click',".dpib_customer_email_add",function(){
      $("#db_email_addpopup").remove();
                    
                    
                        var template = _.template($("#customer_email_add_template").html());      
                      
                        var result = template({'email':'','customeremail_id':''});
                    
                   
                    
                $('body').append('<div id="db_email_addpopup" title="Add email" style="display:none" >'+result+' </div>');
                    
                         var dialogElement = $("#db_email_addpopup");

                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Edit": {
                            class: "primary btn waves-effect waves-light btn-rounded btn-success",
                            text:"Save",
                            click: function () {
                                
                                 
                              
                              var form = $("#form_customeremailadd");

                                        if (!form.valid()) {
                                            return false;
                                        }

                                        var formData = form.serialize();

                                        DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                $.ajax({
                                    url: '{!! route("customer.emailadd",$customers->customId) !!}',
                                    type: 'POST',
                                    data: formData,
                                    success: function (response) {

                                        if (response.success) {
                                            
                                            dialogElement.dialog('close');
                                            dialogElement.remove();

                                            // reload table or refresh section
                                            location.reload(); // or your ajax reload
                                        }
                                    },
                                    error: function (xhr) {

                                        if (xhr.status === 422) {
                                            var errors = xhr.responseJSON.errors;

                                            // clear old errors
                                            $('.error-text').remove();

                                            $.each(errors, function (key, value) {
                                                var input = $('[name="' + key + '"]');

                                                input.after('<span class="error-text text-danger">' + value[0] + '</span>');
                                            });
                                        } else {
                                            alert('Something went wrong');
                                        }
                                    }
                                });
                              

                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                            text:"cancel",
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    },
                    open: function (event, ui) {
                       
           
                $('.selectpicker').selectpicker();
                $("#form_customeremailadd").validate({
                    ignore: ":hidden:not(.selectpicker)",
                    errorElement: 'span',
                    errorClass: 'text-danger',

                    rules: {
                        contact_email: {
                            required: true,
                            email: true
                        },
                        email_type: {
                            required: true
                        }
                    },

                    messages: {
                        contact_email: {
                            required: "Email is required",
                            email: "Enter a valid email"
                        },
                        email_type: {
                            required: "Type is required"
                        }
                    },

                    errorPlacement: function(error, element) {
                        if (element.hasClass("selectpicker")) {
                            error.insertAfter(element.parent());
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });
        
       
        
                    }
   }); 
      });
      
      $(document).on('click',".dib_edit_customeremail",function(){
     
        let emaildetails= $(this).data('jsondata');
        let email = emaildetails.email;
        let emailType = emaildetails.type;
        let emailId = emaildetails.id;
   
        $("#db_email_editpopup").remove();
                    
                    
                        var template = _.template($("#customer_email_add_template").html());      
                      
                        var result = template({'email':email,'customeremail_id':emailId});
                    
                   
                    
                $('body').append('<div id="db_email_editpopup" title="Edit email" style="display:none" >'+result+' </div>');
                    
                         var dialogElement = $("#db_email_editpopup");

                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Edit": {
                            class: "primary btn waves-effect waves-light btn-rounded btn-success",
                            text:"Update",
                            click: function () {
                              
                              var form = $("#form_customeremailadd");

                                        if (!form.valid()) {
                                            return false;
                                        }

                                        var formData = form.serialize();

                                        DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                $.ajax({
                                    url: '{!! route("customer.emailupdate",$customers->customId) !!}',
                                    type: 'POST',
                                    data: formData,
                                    success: function (response) {

                                        if (response.success) {
                                            
                                            dialogElement.dialog('close');
                                            dialogElement.remove();

                                            // reload table or refresh section
                                            location.reload(); // or your ajax reload
                                        }
                                    },
                                error: function (xhr) {

                                        $('.error-text').remove(); // clear old errors

                                        if (xhr.status === 422) {

                                            var errors = xhr.responseJSON.errors;

                                            $.each(errors, function (key, value) {

                                                var input = $('[name="' + key + '"]');

                                                if (input.hasClass('selectpicker')) {
                                                    input.parent().after(
                                                        '<span class="error-text text-danger">' + value[0] + '</span>'
                                                    );
                                                } else {
                                                    input.after(
                                                        '<span class="error-text text-danger">' + value[0] + '</span>'
                                                    );
                                                }

                                                input.addClass('is-invalid'); // highlight field
                                            });

                                        } else {
                                            alert('Something went wrong');
                                        }
}
                                });

                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                            text:"cancel",
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    },
                    open: function (event, ui) {
                       
           
                    $('.selectpicker').selectpicker();
        
                    // ✅ Set value
                    $('.selectpicker').val(emailType);

                        // 🔥 VERY IMPORTANT → refresh selectpicker
                    $('.selectpicker').selectpicker('refresh');
                    
                    $("#form_customeremailadd").validate({
                    ignore: ":hidden:not(.selectpicker)",
                    errorElement: 'span',
                    errorClass: 'text-danger',

                    rules: {
                        contact_email: {
                            required: true,
                            email: true
                        },
                        email_type: {
                            required: true
                        }
                    },

                    messages: {
                        contact_email: {
                            required: "Email is required",
                            email: "Enter a valid email"
                        },
                        email_type: {
                            required: "Type is required"
                        }
                    },

                    errorPlacement: function(error, element) {
                        if (element.hasClass("selectpicker")) {
                            error.insertAfter(element.parent());
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });
                    
        
                    }
   }); 
      });
      
        $(document).on('input change', '#form_customeremailadd input, #form_customeremailadd select', function () {
         $(this).removeClass('is-invalid');
         $(this).next('.error-text').remove();
     });   


        $(document).on('click', '.dib_delete_customeremail', function () {

            var id = $(this).data('id');

            if (!confirm('Are you sure you want to delete this email?')) {
                return;
            }

            $.ajax({
                url: '/customer/email/delete/' + id,
                type: 'POST',
                data: {
                  _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        

                        // remove row or reload
                        location.reload();
                    }
                },

                error: function () {
                    alert('Something went wrong');
                }
            });

        });

   
   

    $('a[data-toggle="tab"]').on("shown.bs.tab", function (e) {
        $($.fn.dataTable.tables(true)).DataTable()
        .columns.adjust()
        .responsive.recalc();
    });


   function createRoles(roles) {
        var objectString =''; 
       
      var jsonObj =JSON.parse(roles);


        $.each(jsonObj,function(key,value){
              if(value =='CUSTOMER_OFFICER') {
                objectString +=(value !==null) ? ' OFFICER'+"," : '';
  
              } else if(value =='CUSTOMER_MANAGER'){
                 objectString +=(value !==null) ? ' MANAGER'+"," : '';  
              } 
                
                               });
              objectString = objectString.substring(0, objectString.length - 1);                 
                               return objectString;
   
   }




   
</script>
@endsection