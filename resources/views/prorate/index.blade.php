<div class="card open">
     <h4 class="card-title">Prorata<small></small></h4> </div>
     <div class="card-body"> 
         <div class="panel-heading" style="border:1px solid lightblue">
            
            <div class="table-responsive" style='width:100%;'>
                
                @if($settingFlag)
                   @if(in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) )
                <div id="row_1">
                    <button class="btn waves-effect waves-light btn-rounded btn-success" id="dib_initial_data_setting" data-id="1"> Initial setting</button>
                </div> 
                @else 
                
                 <div class="alert alert-warning alert-block">
	              	
	               <strong>Initial prorata has not been set. </strong>
                  </div>
                   <div class="">
                    
                </div> 
                 @endif
                
                
               {{ Form::open(array('route' => array('saveprorateinitialsetting'), 'name' => 'form_prorate_save','id'=>'form_prorate_save' )) }}
               <input type="hidden" name="policyId" value="{{$policyId}}" />
               
                <table id="table_prorate"  class="form-body" style='width:100%;'>
                    <tbody>
                        
                                             
                        
                        
                    </tbody> 
                    
                    
                    
                    
                </table>
                @else
                    <div>
                        
        @if(in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) )
                <div class="d-flex justify-content-end w-100 p-2">
                    <button type="button" 
                            class="btn btn-warning btn-rounded dpib_prorata_class_new dib-cursor-style"
                            id ="dpib_prorata_class_new"
                            data-toggle="tooltip" 
                            data-original-title="Add new class"
                           >
                        <i class="fas fa-plus"></i>&nbsp;&nbsp;Add new class
                    </button>
                </div>

    @endif

                        <table id="table_prorate_values"  class="form-body" style='width:100%;'>
                            <thead>
                                <tr>
                                    
                                    <th colspan="{{ in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) ? 9 : 8 }}">
                                        
                                    </th> 
                                    
                                    <th>
                                        <b>Date of Upgrade</b>  
                                    </th>
                                    <th>
                                      <b>Expiry date</b>  
                                    </th>
                                    <th>
                                      <b>Remaining days</b>  
                                    </th>
                                </tr>
                                
                                <tr>
                                    @if(in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) )
                                    <th>
                                      <b>Action</b>  
                                    </th>
                                    @endif
                                    <th>
                                      <b>Class</b>  
                                    </th>
                                    <th>
                                       <b>Member Type</b> 
                                    </th>
                                    <th>
                                       <b>Yearly Rate</b> 
                                    </th>
                                    <th>
                                       <b>Daily rate </b>
                                    </th>
                                    <th>
                                       <b>Remaining days </b>
                                    </th>
                                    <th>
                                        <b>Pro Rata Rate</b>
                                    </th>
                                    <th>
                                       <b>No. Members</b> 
                                    </th>
                                    <th>
                                       <b>Total Pro Rata Rate</b> 
                                    </th>
                                    <th>
                                        <span style="color:red;font-size: 14px;"><b> {{date('d-m-Y')}}</b></span>
                                    </th>
                                    <th>
                                        <span style="color:red;font-size: 14px;"><b> {{ date('d-m-Y', strtotime($settingDetails[0]->end_date)) }}</b></span>

                                    </th>
                                    <th>
                                        <span style="color:red;font-size: 14px;"> <b> {{ $settingDetails[0]->remainingdays}} </b></span>
                                    </th>
                                    
                                </tr>
                                
                            </thead>
                    <tbody>
                        

                       @foreach($settingDetails as $key=>$settings) 
                       
                       <tr>
                           @if(in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) )
                                <td>
                                    <a class="dpib_prorata_edit" docid="{{$settings->id}}" data-proid="{{$settings->id}}"  data-projson="{{ json_encode($settings)}}"><span class="fas fa-edit text-blue mr-right" data-toggle="tooltip" title="" data-original-title="Edit prorata"></span></a>
                                    <a class="dpib_prorata_delete" docid="{{$settings->id}}" data-proid="{{$settings->id}}"><span class="fas fa-archive text-blue" data-toggle="tooltip" title="" data-original-title="Delete prorata"></span></a>
                                </td>
                           @endif
                           <td>
                             {{$settings->class_name}}  
                           </td> 
                           <td>
                              {{$settings->member_type}} 
                           </td> 
                           <td>
                             SAR  {{$settings->yearly_rate}}
                           </td> 
                           <td>
                             SAR  {{$settings->daily_rate}} 
                             <input type="hidden" name="daily_rate_{{$settings->id}}" id="daily_rate_{{$settings->id}}" value="{{$settings->daily_rate}}" />
                           </td> 
                           <td>
                             {{$settings->remainingdays}}
                             <input type="hidden" name="remainingdays_{{$settings->id}}" id="remainingdays_{{$settings->id}}" value="{{$settings->remainingdays}}" />
                           </td> 
                           <td>
                               <b>SAR {{ round($settings->remainingdays * $settings->daily_rate,2) }}</b>
                               <input type="hidden" name="proratadata_{{$settings->id}}" id="proratadata_{{$settings->id}}" value="{{ round($settings->remainingdays * $settings->daily_rate,2) }}" />
                           </td> 
                           <td>
                              <input type="text"  name="classmembers_{{$settings->id}}" id="classmembers_{{$settings->id}}" value="" class="form-control membernumber" style="width:50%" data-rowid="{{$settings->id}}"/> 
                              
                           </td>
                           <td>
                               <input type="text"  name="proratatoal" id="proratatoal_{{$settings->id}}" value="" class="form-control proratatotal" style="width:70%" readonly/>
                           </td> 
                           <td>
                             @if($key ==0)
                             <span style="color:red;font-size: 14px;">As per Today</span>
                             @endif
                           </td> 
                           <td>
                              @if($key ==0)
                             <span style="color:red;font-size: 14px;">As Per Policy</span>
                             @endif
                           </td> 
                           <td>
                               
                           </td> 
                          
                       </tr>
                       
                       
                       @endforeach
                                             
                        
                        
                    </tbody> 
                    
                    @if(count($settingDetails) >0)
                        <tfoot>
                            <tr>
                                <td colspan="{{ in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) ? 12 : 11 }}" ></td>
                            </tr>
                            <tr>
                                <td  colspan="{{ in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) ? 6 : 5 }}"></td>
                                <td><span style="color:green"><b>Total</b></span></td>
                                <td><span style="color:green" id="totalmembers"></span></td>
                                <td><span style="color:green" id="totalproratarate"></span></td>
                                <td colspan="3"></td>
                            </tr>


                        </tfoot>
                        @endif
                    
                    
                </table>

                    </div>
                @endif
                
                
                {{Form::close()}}
                
     
            </div>
        </div> 

</div>

<script id='policy_prorate_template' type='text/template'>
            <tr class="dib-prosetting-class class_<%- rowid %>">
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_class"><b>Class</b></label>
                                                    <input type="text"  value="" name="setting_class[]"  placeholder="Class name" class="form-control mainclass" data-rowid="<%- rowid %>">
                                                    <small class="form-control-feedback hide"> Class name is empty. </small>    
                                                </div>
                                            </div>
                   
                </td>
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_member"><b>Member type</b></label>
                                                    <input type="text" value="Employee" class="form-control" name="setting_member[]"  readonly/>
                                                </div>
                                            </div>                    
                  
                </td>
                <td>
                                             <div class="col-md-6">
                                                <div class="form-group">
                                                   <label class="control-label" for="setting_yearlyrate"><b>Yearly rate</b></label>
                                                   <input type="text" value="" class="form-control" name="setting_yearlyrate[]"  />
                                                </div>
                                            </div>    
                </td>
            </tr>
            
            <tr class="dib-prosetting-class class_<%- rowid %>">
                 <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_class"></label>
                                                    <input type="text"  value="" class="form-control subclass" name="setting_class[]"  placeholder="Class name" readonly>
                                                </div>
                                            </div>
                </td>
                <td>
                    
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_member"></label>
                                                    <input type="text" value="Spouse" class="form-control" name="setting_member[]"  readonly/>
                                                </div>
                                            </div>     
                  
                </td>
                <td>
                                            <div class="col-md-6">                       
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_yearlyrate"></label>
                                                   <input type="text" value="" class="form-control" name="setting_yearlyrate[]"  />
                                                   </div>
                                            </div>   
                    </td>
            </tr>
            
            <tr class="dib-prosetting-class class_<%- rowid %>">
                 <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_class"></label>
                                                    <input type="text"  class="form-control subclass" value="" name="setting_class[]"  placeholder="Class name" readonly>
                                                </div>
                                            </div>
                </td>
                <td>
                        
                  
                    
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_member"></label>
                                                    <input type="text" value="Child" class="form-control" name="setting_member[]"  readonly/>
                                                </div>
                                            </div>   
                    
                    </td>
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_yearlyrate"></label>
                                                   <input type="text" value="" class="form-control" name="setting_yearlyrate[]"  />
                                                </div>
                                            </div>   
                    </td>
            </tr>
            
            <tr class="dib-prosetting-class class_<%- rowid %>">
                 <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_class"></label>
                                                    <input type="text"  class="form-control subclass" value="" name="setting_class[]"  placeholder="Class name" readonly>
                                                </div>
                                            </div>
                </td>
                <td>
                    
                                             <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_member"></label>
                                                     <input type="text" value="Senior" class="form-control" name="setting_member[]"  readonly/>
                                                </div>
                                            </div>   
                    
                    </td>
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_yearlyrate"></label>
                                                   <input type="text" value="" class="form-control" name="setting_yearlyrate[]"  />
                                                </div>
                                            </div>   
                    </td>
            </tr>
            
            <tr class="dib-prosetting-class class_<%- rowid %>" >
                 <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_class"></label>
                                                    <input type="text"  class="form-control subclass" value="" name="setting_class[]"  placeholder="Class name" readonly>
                                                </div>
                                            </div>
                </td>
                <td>
                   
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_member"></label>
                                                    <input type="text" value="Parents" class="form-control" name="setting_member[]"  readonly/>
                                                </div>
                                            </div>   
                    
                    </td>
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_yearlyrate"></label>
                                                   <input type="text" value="" class="form-control" name="setting_yearlyrate[]"  />
                                                </div>
                                            </div>   
                    </td>
            </tr>
            
            <tr class="dib-prosetting-class class_<%- rowid %>"  style="border-bottom: 2px solid darkgray;">
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_class"></label>
                                                    <input type="text"  class="form-control subclass" value="" name="setting_class[]"  placeholder="Class name" readonly>
                                                </div>
                                            </div>
                </td>
                <td>
                   
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_member"></label>
                                                    <input type="text" class="form-control" value="Others" name="setting_member[]"  readonly/>
                                                </div>
                                            </div>   
                    
                    </td>
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="setting_yearlyrate"></label>
                                                    <input type="text" class="form-control" value="" name="setting_yearlyrate[]"  />
                                                </div>
                                            </div>   
                    </td>
            </tr>
            
       
            
            <tr class="class_<%- rowid %> classbutton" >
    <td colspan="3">
        <button type="button" class="btn btn-success dib_initial_data_remove" data-id="<%- rowid %>">Remove</button>
        <button type="button" class="btn btn-success" id="dib_initial_data_setting" data-id="<%- rowid %>">Add more</button>
        <button type="button" class="btn btn-success" id="dib_prorate_initial_data_submit" data-id="<%- rowid %>">Save</button>
    </td>
</tr>

</script>

<script id='edit_prorate_template' type='text/template'>
        
        
        {{ Form::open(array('route' => array("editprorata"), 'name' => 'form_prorata_edit','id'=>'form_prorata_edit' )) }}

    <div class="dialogform">
        <table class="insly_dialogform">
                <tbody> 
                    
                    <tr class="dib-prosetting-class class_<%- rowid %>">
                                <td>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="control-label" style="background:none" for="setting_class"><b>Class</b></label>
                                                                    <input type="text"  value="<%- prodata.class_name %>" name="setting_class"  placeholder="Class name" class="form-control mainclass" data-rowid="<%- rowid %>">
                                                                    <small class="form-control-feedback hide"> Class name is empty. </small>   
                                                                    <input type="hidden" name="prorata_id" value="<%- prodata.id %>" />   
                                                                </div>
                                                            </div>

                                </td>
                                <td>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="control-label" style="background:none" for="setting_member"><b>Member type</b></label>
                                                                    <input type="text" value="<%- prodata.member_type %>" class="form-control" name="setting_member"  readonly/>
                                                                </div>
                                                            </div>                    

                                </td>
                                <td>
                                                             <div class="col-md-6">
                                                                <div class="form-group">
                                                                   <label class="control-label" style="background:none" for="setting_yearlyrate"><b>Yearly rate</b></label>
                                                                   <input type="text" value="<%- prodata.yearly_rate %>" class="form-control" name="setting_yearlyrate"  />
                                                                </div>
                                                            </div>    
                                </td>
                    </tr>
                  
                </tbody>
                </table>
    </div>
    {{ Form::close() }}   
        
        
            
            

</script>
    <script id='delete_prorate_template' type='text/template'>
        
        
        {{ Form::open(array('route' => array("removeprorata"), 'name' => 'form_prorata_delete','id'=>'form_prorata_delete' )) }}

    <div class="dialogform">
       
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label class="control-label" style="background:none"><b>Are you sure you want to remove the prorata?</b></label>
                                                                    <input type="hidden" name="prorata_id" value="<%- rowid %>" />
                                                                </div>
                                                            </div>


    </div>
    {{ Form::close() }}   
        
        
            
            

</script>

        <script id='policy_prorate_newclass_template' type='text/template'>
    {{ Form::open(array('route' => array('saveproratenewclass'), 'name' => 'form_prorate_newclass_save','id'=>'form_prorate_newclass_save' )) }}
        
     <input type="hidden" name="policyId" value="{{$policyId}}" />
     <div class="dialogform">
        <table class="insly_dialogform">
                <tbody> 
            <tr class="dib-prosetting-class class_<%- rowid %>">
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_class" style="background:none"><b>Class</b></label>
                                                    <input type="text"  value="" name="new_class[]"  placeholder="Class name" class="form-control mainclass" data-rowid="<%- rowid %>">
                                                    <small class="form-control-feedback hide"> Class name is empty. </small>    
                                                </div>
                                            </div>
                   
                </td>
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_member" style="background:none"><b>Member type</b></label>
                                                    <input type="text" value="Employee" class="form-control" name="new_member[]"  readonly/>
                                                </div>
                                            </div>                    
                  
                </td>
                <td>
                                             <div class="col-md-6">
                                                <div class="form-group">
                                                   <label class="control-label" for="new_yearlyrate" style="background:none"><b>Yearly rate</b></label>
                                                   <input type="text" value="" class="form-control" name="new_yearlyrate[]"  />
                                                </div>
                                            </div>    
                </td>
            </tr>
            
            <tr class="dib-prosetting-class class_<%- rowid %>">
                 <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_class"></label>
                                                    <input type="text"  value="" class="form-control subclass" name="new_class[]"  placeholder="Class name" readonly>
                                                </div>
                                            </div>
                </td>
                <td>
                    
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_member"></label>
                                                    <input type="text" value="Spouse" class="form-control" name="new_member[]"  readonly/>
                                                </div>
                                            </div>     
                  
                </td>
                <td>
                                            <div class="col-md-6">                       
                                                <div class="form-group">
                                                    <label class="control-label" for="new_yearlyrate"></label>
                                                   <input type="text" value="" class="form-control" name="new_yearlyrate[]"  />
                                                   </div>
                                            </div>   
                    </td>
            </tr>
            
            <tr class="dib-prosetting-class class_<%- rowid %>">
                 <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_class"></label>
                                                    <input type="text"  class="form-control subclass" value="" name="new_class[]"  placeholder="Class name" readonly>
                                                </div>
                                            </div>
                </td>
                <td>
                        
                  
                    
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_member"></label>
                                                    <input type="text" value="Child" class="form-control" name="new_member[]"  readonly/>
                                                </div>
                                            </div>   
                    
                    </td>
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_yearlyrate"></label>
                                                   <input type="text" value="" class="form-control" name="new_yearlyrate[]"  />
                                                </div>
                                            </div>   
                    </td>
            </tr>
            
            <tr class="dib-prosetting-class class_<%- rowid %>">
                 <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_class"></label>
                                                    <input type="text"  class="form-control subclass" value="" name="new_class[]"  placeholder="Class name" readonly>
                                                </div>
                                            </div>
                </td>
                <td>
                    
                                             <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_member"></label>
                                                     <input type="text" value="Senior" class="form-control" name="new_member[]"  readonly/>
                                                </div>
                                            </div>   
                    
                    </td>
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_yearlyrate"></label>
                                                   <input type="text" value="" class="form-control" name="new_yearlyrate[]"  />
                                                </div>
                                            </div>   
                    </td>
            </tr>
            
            <tr class="dib-prosetting-class class_<%- rowid %>" >
                 <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_class"></label>
                                                    <input type="text"  class="form-control subclass" value="" name="new_class[]"  placeholder="Class name" readonly>
                                                </div>
                                            </div>
                </td>
                <td>
                   
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_member"></label>
                                                    <input type="text" value="Parents" class="form-control" name="new_member[]"  readonly/>
                                                </div>
                                            </div>   
                    
                    </td>
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_yearlyrate"></label>
                                                   <input type="text" value="" class="form-control" name="new_yearlyrate[]"  />
                                                </div>
                                            </div>   
                    </td>
            </tr>
            
            <tr class="dib-prosetting-class class_<%- rowid %>"  style="border-bottom: 2px solid darkgray;">
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_class"></label>
                                                    <input type="text"  class="form-control subclass" value="" name="new_class[]"  placeholder="Class name" readonly>
                                                </div>
                                            </div>
                </td>
                <td>
                   
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_member"></label>
                                                    <input type="text" class="form-control" value="Others" name="new_member[]"  readonly/>
                                                </div>
                                            </div>   
                    
                    </td>
                <td>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label" for="new_yearlyrate["></label>
                                                    <input type="text" class="form-control" value="" name="new_yearlyrate[]"  />
                                                </div>
                                            </div>   
                    </td>
            </tr>
            
       </tbody>
                </table>
    </div>
{{Form::close()}}

</script>

        

<script src="{{ asset('js/global/datatable/moment.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/global/datatable/datetime.js') }}" type="text/javascript"></script>
<script>
  
   $(function(){
                    
                $(document).on("click","#dib_initial_data_setting",function(){
                let currentId = $(this).data('id');
                let rowId = currentId+1;
                $("#row_1").hide();
                    if(currentId !=1) {
                       //$(this).hide();   
                    }

                var template = _.template($("#policy_prorate_template").html());
                 var data = {rowid:rowId};
                 var result = template(data);
                $("#table_prorate tbody").append(result);
                $("#table_prorate tbody").find('.classbutton').hide();
                $("#table_prorate tbody tr:last").show();

                
               });        
       
   
   
                $(document).on("click",".dib_initial_data_remove",function(){
                let rowid = $(this).data("id");
                $(".class_" + rowid).remove();
                if($(".dib-prosetting-class").length ==0)  {
                 $("#row_1").show();  
                } else {
                        $("#table_prorate tbody tr:last").show();
                }
                
               }); 
               
               
                  
                $(document).on("input",".mainclass",function(){
            
                    let rowid = $(this).data("rowid");
                    let classname = '.class_'+rowid;
                    let value = $(this).val();
                    $(classname).find('.subclass').val(value);
                
               }); 
               
               
               
                $(document).on('click','#dib_prorate_initial_data_submit',function(){
                        let emptyFound = false;

                        $('input[name="setting_class[]"]').each(function() {
                            $(this).parent().removeClass('has-danger');
                            $(this).removeClass('form-control-danger');
                            $('.form-control-feedback').removeClass('hide').addClass('hide');

                            if ($.trim($(this).val()) === '') {
                                emptyFound = true;
                                $(this).parent().addClass('has-danger');
                                $(this).addClass('form-control-danger'); 
                                $('.form-control-feedback').removeClass('hide').addClass('show');
                                return false; // exit the loop early
                            }
                        });

                        if (!emptyFound) {
                           $("form#form_prorate_save").submit(); 
                        }
                    

              }); 
              
           
                $(document).on("input",".membernumber",function(){
            
                    let rowid = $(this).data("rowid");

                    let proratavalue = $("#proratadata_"+rowid).val();
                    let fieldId = '#proratatoal_'+rowid;
                    let value = $(this).val();
                    let amountvalue = proratavalue*value;
                    $(fieldId).val(amountvalue.toFixed(2));

                    //update total member count and totalprorata approximately
                    let totalMembers = 0;
                    let totalProRata = 0;

                    $('.membernumber').each(function() {
                        let val = parseFloat($(this).val());
                        if (!isNaN(val)) {
                            totalMembers += val;
                        }
                    });

                    $('.proratatotal').each(function() {
                        let val = parseFloat($(this).val());
                        if (!isNaN(val)) {
                            totalProRata += val;
                        }
                    });

                    // Optionally display it in the page
                    $('#totalmembers').html("<b>"+totalMembers+"</b>");
                    $('#totalproratarate').html("<b> SAR <i>"+totalProRata.toFixed(2)+"</i></b>");
                
                
                
                
               }); 
               /************************************************************************************ START For edit individual prorata    *******************************************************************************************/
                $(document).on("click",".dpib_prorata_edit",function(){
            
                        let proid = $(this).data("proid");

                        let prodata = $(this).data("projson");
                        var template = _.template($("#edit_prorate_template").html());

                        var data = {prodata:prodata,rowid:proid};
                        var dialogElement =$("#db_salesperson_add_popup");
                        var result = template(data);

                        $("#db_prorata_edit").remove();
                        $('body').append('<div id="db_prorata_edit" title="Edit prorata" class="col-lg-12" >' + result + '</div>');

                        $("#db_prorata_edit").dialog({
                                                                    minWidth: 900,                                                            
                                                                    modal:true,
                                                                    height: 300,
                                                                    buttons: {
                                                                            "Edit": {
                                                                                        class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                                        text: "Edit",                            
                                                                                        click: function () {                               
                                                                                         let emptyFound = false;

                                                                                            $('input[name="setting_class"]').each(function() {
                                                                                                $(this).parent().removeClass('has-danger');
                                                                                                $(this).removeClass('form-control-danger');
                                                                                                $('.form-control-feedback').removeClass('hide').addClass('hide');

                                                                                                if ($.trim($(this).val()) === '') {
                                                                                                    emptyFound = true;
                                                                                                    $(this).parent().addClass('has-danger');
                                                                                                    $(this).addClass('form-control-danger'); 
                                                                                                    $('.form-control-feedback').removeClass('hide').addClass('show');
                                                                                                    return false; // exit the loop early
                                                                                                }
                                                                                            });

                                                                                            if (!emptyFound) {
                                                                                               $("form#form_prorata_edit").submit();
                                                                                            }
                                                                                        }
                                                                                       },
                                                                                "cancel": {
                                                                                    class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                                            text: "Cancel",
                                                                                   click:function(){  $(this).dialog("close"); }

                                                                                }
                                                                    },
                                                                    open:function() {

                                                                    }
        });
               
                
               }); 
               
               /************************************************************************************ END edit individual prorata    *******************************************************************************************/
               
               /************************************************************************************ START For delete individual prorata    *******************************************************************************************/ 
                $(document).on("click",".dpib_prorata_delete",function(){
            
                        let proid = $(this).data("proid");


                        var template = _.template($("#delete_prorate_template").html());

                        var data = {rowid:proid};
                        var dialogElement =$("#db_salesperson_delete_popup");
                        var result = template(data);

                        $("#db_salesperson_delete_popup").remove();
                        $('body').append('<div id="db_salesperson_delete_popup" title="Remove prorata" class="col-lg-12" >' + result + '</div>');

                        $("#db_salesperson_delete_popup").dialog({
                                                                    minWidth: 900,                                                            
                                                                    modal:true,
                                                                    height: 200,
                                                                    buttons: {
                                                                            "Remove": {
                                                                                        class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                                        text: "Remove",                            
                                                                                        click: function () {                               
                                                                                               $("form#form_prorata_delete").submit();
                                                                                        }
                                                                                       },
                                                                                "cancel": {
                                                                                    class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                                            text: "Cancel",
                                                                                   click:function(){  $(this).dialog("close"); }

                                                                                }
                                                                    },
                                                                    open:function() {

                                                                    }
        });
               
                
               }); 

               /************************************************************************************ END delete individual prorata    *******************************************************************************************/
   /************************************************************************************ START  New class data add    *******************************************************************************************/ 
     
     
                     $(document).on("click","#dpib_prorata_class_new",function(){
            
                                        let rowId = 1;


                                        var template = _.template($("#policy_prorate_newclass_template").html());
                                        var data = {rowid:rowId};
                                        var result = template(data);
                                        var dialogElement =$("#db_prorata_add_new_class_popup");
                                        var result = template(data);

                                        $("#db_prorata_add_new_class_popup").remove();
                                        $('body').append('<div id="db_prorata_add_new_class_popup" title="Remove prorata" class="col-lg-12" >' + result + '</div>');

                                        $("#db_prorata_add_new_class_popup").dialog({
                                                                                        minWidth: 900,                                                            
                                                                                        modal:true,                                                                                      
                                                                                        minHeight:700,
                                                                                        buttons: {
                                                                                                "Remove": {
                                                                                                            class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                                                            text: "Add",                            
                                                                                                            click: function () {                               
                                                                                                                   let emptyFound = false;

                                                                                                                                        $('input[name="new_class[]"]').each(function() {
                                                                                                                                            $(this).parent().removeClass('has-danger');
                                                                                                                                            $(this).removeClass('form-control-danger');
                                                                                                                                            $('.form-control-feedback').removeClass('hide').addClass('hide');

                                                                                                                                            if ($.trim($(this).val()) === '') {
                                                                                                                                                emptyFound = true;
                                                                                                                                                $(this).parent().addClass('has-danger');
                                                                                                                                                $(this).addClass('form-control-danger'); 
                                                                                                                                                $('.form-control-feedback').removeClass('hide').addClass('show');
                                                                                                                                                return false; // exit the loop early
                                                                                                                                            }
                                                                                                                                        });

                                                                                                                                        if (!emptyFound) {
                                                                                                                                           $("form#form_prorate_newclass_save").submit(); 
                                                                                                                                        }
                                                                                                            }
                                                                                                           },
                                                                                                "cancel": {
                                                                                                        class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                                                        text: "Cancel",
                                                                                                        click:function() { 
                                                                                                            $(this).dialog("close");
                                                                                                        }

                                                                                                    }
                                                                                        },
                                                                                        open:function() {

                                                                                        }
                                        });
               
                
               }); 
     
     
     
     
     
     
   /************************************************************************************ END New class data add   *******************************************************************************************/
   });
   
   

</script>
<style>
    #table_prorate_values thead {
         background-color: #f0f0f0; /* light gray, adjust as needed */
         border-spacing:0px 0px !important; 
    }
    #table_prorate_values thead tr:nth-last-child(1) {
              height: 50px;
              
             
    }
    
    #table_prorate_values thead th {
        padding: 4px 8px; /* reduce top/bottom padding */
        line-height: 1.2; /* tighter text spacing */
        font-size: 18px; /* optionally reduce font size */
    }

    #table_prorate_values thead tr {
      height: auto; /* ensures it doesn't force extra height */
    }
    #table_prorate_values tbody tr {
      height: 50px; /* ensures it doesn't force extra height */
      border-spacing:0px 20px !important;
      border-collapse: separate;
    }
    #table_prorate_values tbody td {
        padding: 4px 8px; /* reduce top/bottom padding */
        line-height: 1.2; /* tighter text spacing */
        font-size:15px; /* optionally reduce font size */
    }
   

</style>
   