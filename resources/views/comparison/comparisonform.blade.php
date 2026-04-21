@extends('layouts.elite_fullwidth',['sidemenustatus' => array(),'countDetails'=>array(),'notificationCount'=>array() ] )


@section('content')

<div class="row col-12 dpib-custom-form">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">

                {{ Form::open(array('route' => array('comparisonpdfdoc',$customerId, $crmId), 'name' => 'form_comparison_pdf_doc','id'=>'form_comparison_pdf_doc','class'=>'form_comparison_pdf_doc' ) ) }}

                @csrf

                <div class="insly-form">

                    <div class="panel panel-default panel-dark">
                        <div class="panel-heading" id="fieldgroup_title_contactinfo">
                            <!-- <div class="blocktitle"> -->
                            <h3 class="panel-title">Insurance Companies</h3>       
                            <!-- </div> -->
                        </div>
                        <div class="panel-body" id="fieldgroup_contactinfo">
                            <table class="insly_dialogform" id='brokenslip_creation_table'>
                                <tbody>
                                    <tr id="field_documenttype_oid" class="field dp_main_tr">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Insurance company</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('insurance_company',  $insuranceCompany, null,array('multiple'=>'multiple','name'=>'insurance_company[]','id' =>'insurance_company','required'=>'required','class'=>'required form-control','error-message' =>"Insurance company field is mandatory" ))}}  
                                            </div>
                                        </td>
                                    </tr>

                                    <tr id="field_documenttype_oid" class="field dp_main_tr">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Classes</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('insurance_classes',  $classvisibilityArray, null,array('multiple'=>'multiple','name'=>'insurance_classes[]','id' =>'insurance_classes','required'=>'required','class'=>'required form-control','error-message' =>"Class field is mandatory" ))}}  
                                            </div>
                                        </td>
                                    </tr>


                                </tbody></table> 
                        </div>
                    </div>












                    <div class="panel panel-default panel-dark">
                        <div class="panel-heading" id="fieldgroup_title_contactinfo">
                            <!-- <div class="blocktitle"> -->
                            <h3 class="panel-title">Category count info</h3>       
                            <!-- </div> -->
                        </div>
                        <div class="panel-body" id="fieldgroup_countinfo" >
                            <table class="insly-form panel-body mt-sm-2 mt-lg-4 mt-md-2" style="margin-top: 20px" id='dpib_installment_table'>
                                <tbody>

                                    <tr class="installmentschedulerow" style="height: 30px">
                                        <th style="font-weight: bold"></th>
                                        @foreach($categoryclasses as $category)
                                        <th style=" text-align: left; font-weight: bold">{{$category}}</th>
                                        @endforeach

                                    </tr>

                                    <tr class="field installmentschedulerow">
                                        <td>

                                            <div class="label">Employee:</div>
                                        </td>
                                        @foreach($categoryclasses as $category)
                                        <td class="element" style="text-align: center"><input type="text" autocomplete="off" class="form-control" maxlength="25" id="countDetails_employee_{{$category}}" name="countDetails[employee][{{$category}}]" value="0"></td>
                                        @endforeach



                                    </tr>


                                    <tr class="field installmentschedulerow">
                                        <td>

                                            <div class="label">Spouse:</div>
                                        </td>
                                        @foreach($categoryclasses as $category)
                                        <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control" maxlength="25" id="countDetails_spouse_{{$category}}" name="countDetails[spouse][{{$category}}]" value="0"></td>
                                        @endforeach



                                    </tr>

                                    <tr class="field installmentschedulerow">
                                        <td>
                                            <div class="label">Child:</div>
                                        </td>
                                        @foreach($categoryclasses as $category)
                                        <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control" maxlength="25" id="countDetails_child_{{$category}}" name="countDetails[child][{{$category}}]" value="0"></td>
                                        @endforeach


                                    </tr>

                                    <tr class="field installmentschedulerow">
                                        <td>

                                            <div class="label">Senior (65+):</div>
                                        </td>
                                        @foreach($categoryclasses as $category)
                                        <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control" maxlength="25" id="countDetails_senior_{{$category}}" name="countDetails[senior][{{$category}}]" value="0"></td>
                                        @endforeach

                                    </tr>


                                </tbody>
                            </table> 
                        </div>
                    </div>


                    <div id='company_category_premium_details'>



                    </div>   
                    
                       <div class="panel panel-default panel-dark" id='company_additional_benefit_div'>
                        <div class="panel-heading" id="fieldgroup_title_additionalinfo">
                            <!-- <div class="blocktitle"> -->
                             <button type="button" class="btn waves-effect waves-light btn-rounded btn-warning d-none d-lg-block m-l-15" style="float:right" id="addsadditionalbenefit"><i class="fa fa-plus-circle"></i> Add more</button> 
                             <button type="button" class="btn waves-effect waves-light btn-rounded btn-danger m-l-15" style="float:right" id="removesadditionalbenefit"><i class="fa fa-minus-circle"></i> Remove</button>
                            <h3 class="panel-title">Additional benefits</h3>
                            <!-- </div> -->
                        </div>
                           <div class="panel-body" id="fieldgroup_countinfo" >
                                 <table class="insly-form panel-body mt-sm-2 mt-lg-4 mt-md-2" style="margin-top: 20px" id="dpib_extra_benefit_table">
                                        <tbody>
                                            
                                            <tr class="field installmentschedulerow">
                                                <td style="width:50%">

                                                    <div class="label" style="text-align: center">Benefit (English text):</div>
                                                </td>
                                                <td>

                                                    <div class="label" style="text-align: center">Benefit (Arabic text):</div>
                                                </td>
                                          
                                            </tr>


<!--                                            <tr class="field installmentschedulerow">
                                               
                                                <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control"  id="additional_fields_0" name="extrabenefit[en][0]" value=""></td>
                               
                                                <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control"  id="additional_fields_0" name="extrabenefit[ar][0]" value=""></td>

                                            </tr>-->

                                         


                                        </tbody>
            </table>         
                           </div>
                       </div>
                    
  

                    <div class="buttonbar pull-right" style="margin-top: 75px">
                        <div class="submit"><button type="submit" id="submit_save" name="submit_save" class="btn waves-effect waves-light btn-rounded btn-success">Create</button><button type="button" id="submit_cancel" class="btn waves-effect waves-light btn-rounded btn-danger" name="submit_cancel" onclick="FORM.cancel()">Cancel</button></div>
                    </div>             




                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
    
    <script id='company_category_count_template' type='text/template'>
                <table class="insly-form panel-body mt-sm-2 mt-lg-4 mt-md-2" style="margin-top: 20px" id='dpib_installment_table'>
                                <tbody>

                                    <tr class="installmentschedulerow" style="height: 30px">
                                        <th style="font-weight: bold"></th>
                                              <% _.each(insuranceclass, function(visibleclass, vindex) { %>
                                                <th style=" text-align: left; font-weight: bold"><%= visibleclass  %></th>            
                                                                                    
                                                <%  }) %> 
                                            
                                       

                                    </tr>

                                    <tr class="field installmentschedulerow">
                                        <td>

                                            <div class="label">Employee:</div>
                                        </td>
                                        <% _.each(insuranceclass, function(visibleclass, vindex) { %>
                                        <td class="element" style="text-align: center"><input type="text" autocomplete="off" class="form-control" maxlength="25" id="countDetails_employee_<%= visibleclass  %>" name="countDetails[employee][<%= visibleclass  %>]" value="0"></td>
                                       <%  }) %> 



                                    </tr>


                                    <tr class="field installmentschedulerow">
                                        <td>

                                            <div class="label">Spouse:</div>
                                        </td>
                                       <% _.each(insuranceclass, function(visibleclass, vindex) { %>
                                        <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control" maxlength="25" id="countDetails_spouse_<%= visibleclass  %>" name="countDetails[spouse][<%= visibleclass  %>]" value="0"></td>
                                       <%  }) %> 



                                    </tr>

                                    <tr class="field installmentschedulerow">
                                        <td>
                                            <div class="label">Child:</div>
                                        </td>
                                        <% _.each(insuranceclass, function(visibleclass, vindex) { %>
                                        <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control" maxlength="25" id="countDetails_child_<%= visibleclass  %>" name="countDetails[child][<%= visibleclass  %>]" value="0"></td>
                                       <%  }) %> 


                                    </tr>

                                    <tr class="field installmentschedulerow">
                                        <td>

                                            <div class="label">Senior (65+):</div>
                                        </td>
                                       <% _.each(insuranceclass, function(visibleclass, vindex) { %>
                                        <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control" maxlength="25" id="countDetails_senior_<%= visibleclass  %>" name="countDetails[senior][<%= visibleclass  %>]" value="0"></td>
                                        <%  }) %> 

                                    </tr>


                                </tbody>
                </table> 
    
    </script>
    

    <script id='company_category_premium_template' type='text/template'>

 
        <% _.each(companies, function(result, index) { %>

     <div class="panel panel-default panel-dark">
                                <div class="panel-heading" id="fieldgroup_title_contactinfo">
                                    <!-- <div class="blocktitle"> -->
        <h3 class="panel-title">Category premium (<%= result  %>)</h3>       
                        <!-- </div> -->
                    </div>
                    <div class="panel-body" id="fieldgroup_contactinfo">
                        <table class="insly-form panel-body mt-sm-2 mt-lg-4 mt-md-2" style="margin-top: 20px" id='dpib_installment_table'>
                                        <tbody>
                                                <input type="hidden" name="company[<%= index %>]" value="<%= result %>">
                                            <tr class="installmentschedulerow" style="height: 30px">
                                                <th style="font-weight: bold"></th>
                                                                        
                                                                        
                                                <% _.each(insuranceclass, function(visibleclass, vindex) { %>
                                                <th style=" text-align: left; font-weight: bold"><%= visibleclass  %></th>            
                                                                                    
                                                <%  }) %>            
                                                                                                                                   
                                                                   
                                            </tr>
                                                            
                                            <tr class="field installmentschedulerow">
                                                <td>
                                                                       
                                                    <div class="label">Employee:</div>
                                                </td>
                                                <% _.each(insuranceclass, function(visibleclass, vindex) { %>
                                                <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control" maxlength="25" id="premium_employee_<%= index %>_<%= visibleclass  %>" name="premium[employee][<%= index %>][<%= visibleclass  %>]" value=""></td>
                                                                                                      <%  }) %>       

                                                                    </tr>


                                            <tr class="field installmentschedulerow">
                                                <td>
                                                                       
                                                    <div class="label">Spouse:</div>
                                                </td>
                                                <% _.each(insuranceclass, function(visibleclass, vindex) { %>
                                                <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control" maxlength="25" id="premium_spouse_<%= index %>_<%= visibleclass  %>" name="premium[spouse][<%= index %>][<%= visibleclass  %>]" value=""></td>
                                                                                                      <%  }) %>       

                                            </tr>

                                            <tr class="field installmentschedulerow">
                                                <td>
                                                                       
                                                    <div class="label">Child:</div>
                                                </td>
                                                <% _.each(insuranceclass, function(visibleclass, vindex) { %>
                                                <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control" maxlength="25" id="premium_child_<%= index %>_<%= visibleclass  %>" name="premium[child][<%= index %>][<%= visibleclass  %>]" value=""></td>
                                                <%  }) %>       

                                            </tr>

                                            <tr class="field installmentschedulerow">
                                                <td>
                                                                       
                                                    <div class="label">Senior (65+):</div>
                                                </td>
                                                <% _.each(insuranceclass, function(visibleclass, vindex) { %>
                                                <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control" maxlength="25" id="premium_senior_<%= index %>_<%= visibleclass  %>" name="premium[senior][<%= index %>][<%= visibleclass  %>]" value=""></td>
                                                                                                      <%  }) %>       

                                                                    </tr>
                                                            
                                                            
        </tbody>
                </table> 
                                </div>
                            </div>


                                                <% }); %>




                                                </script>
                                                
                                                
    <script id='company_extra_benefit' type='text/template'>
             


                                            <tr class="field extra_benefit_fields">
                                               
                                                <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control"  id="countDetails_spouse_<%= rand  %>" name="extrabenefit[en][<%= rand  %>]" value=""></td>
                               
                                                <td class="element" style="text-align: center"><input type="text" autocomplete="off" class=" form-control"  id="countDetails_spouse_<%= rand  %>" name="extrabenefit[ar][<%= rand  %>]" value=""></td>

                                            </tr>

                                         


                                        
    </script>             
                                                
                                                




                                                @endsection

                                                @section('pagescript')


                                                <script>
                                                    
                                                    


    $(function () {
        $("#removesadditionalbenefit").hide(); 
         $("#insurance_classes option").each(function() {
               
              $(this).prop('selected',true);
            });
       

     $(document).on('click','#insurance_company',function(){
             var template = _.template($("#company_category_premium_template").html());
             var data = {'companies':$(this).val(), 'insuranceclass': $('#insurance_classes').val()};
             
                if(_.size($('#insurance_classes').val()) > 0){

                var result = template(data);
                $("#company_category_premium_details").html("");
                $("#company_category_premium_details").html(result);

                }



        });

        $(document).on('click', '#insurance_classes', function () {
          //COUNT AREA REGENERATE
          var template = _.template($("#company_category_count_template").html());
            var data = { 'insuranceclass': $(this).val()};
            $("#fieldgroup_countinfo").html("");
            if(_.size($('#insurance_classes').val()) > 0){

                var result = template(data);
                $("#fieldgroup_countinfo").html("");
                $("#fieldgroup_countinfo").html(result);

             } else {

                    }
        
        //PREMIUM AREA REGENERATE
            var template = _.template($("#company_category_premium_template").html());
            var data = {'companies': $('#insurance_company').val(), 'insuranceclass': $(this).val()};
            $("#company_category_premium_details").html("");
            if(_.size($('#insurance_classes').val()) > 0){

                var result = template(data);
                $("#company_category_premium_details").html("");
                $("#company_category_premium_details").html(result);

             } else {

                    }



});

$(document).on('click', '#addsadditionalbenefit', function () {
        var template = _.template($("#company_extra_benefit").html());
        let  rndInt = Math.floor(Math.random() * 6) + 1
        var data = { 'rand': rndInt}; 
        var result = template(data);
        $("#dpib_extra_benefit_table").append(result);
        $("#removesadditionalbenefit").show(); 
});


$(document).on('click', '#removesadditionalbenefit', function () {
        
        $(".extra_benefit_fields").last().remove();        
        if(_.size($(".extra_benefit_fields")) ==0) {
           $("#removesadditionalbenefit").hide(); 
        } else {
            $("#removesadditionalbenefit").show();  
        }
    
});


    });


</script>
@endsection











