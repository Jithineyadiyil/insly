@extends('layouts.elite_fullwidth',['notificationCount'=>0 ] )
@section('content')
{{ Form::open(array('route' => array('savenewendorsementcrmrequest'), 'name' => 'form_endorsement_request_create','id'=>'form_endorsement_request_create','files'=>'true' )) }}
@csrf    
<div class="dialogform"><table class="insly_dialogform">
        <tbody>                    
            <tr id="field_request_type" class="field">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Type</span>
                    </div>
                </td>
                <td>

                    <div class="element">
                        {{ Form::select('request_type',  $typeArray, '',array('id' =>'request_type','required'=>'required','class'=>'required form-control','error-message' =>"Gender field is mandatory" ))}}  
                    </div>
                </td>
            </tr>

            <tr id="field_request_type" class="field">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Customer</span>
                    </div>
                </td>
                <td>

                    <div class="element">


                        <input type="text" id="customer_name" class='form-control customer_name' error-message="Please select valid customer" name="customer_name" value=""  placeholder="Type and search" class='required' required>
                        <input type="hidden" name="customer_select" class="required" id="customer_id" value=""  error-message="Please select valid customer"/>
                    </div>
                </td>
            </tr>


            <tr id="field_request_type" class="field">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Policy number</span>
                    </div>
                </td>
                <td>

                    <div class="element">
                        <select id="request_policy" name="request_policy" selected_id="" class="form-control required" required="required" error-message ="Policy number is mandatory">

                            <option value="" >--Select policy--</option>

                        </select>


                    </div>
                </td>
            </tr>

<!--            <tr class="field_payment">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Expected premium</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="text" id="expected_premium" class='form-control'  name="expected_premium" value=""  placeholder="Expected premium" >
                    </div>
                </td>
            </tr>-->


            <tr id="field_request_comment" class="field">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Description</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <textarea id="request_comment" name="request_comment"  autocomplete="off" maxlength="255" wrap="soft" rows="4" autocomplete="off" maxlength="255" class="form-control"></textarea>
                    </div>
                </td>
            </tr>

            <tr id="field_request_comment" class="field service">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Name of Service Provider</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="text" id="service_provider" class='form-control'  name="service_provider" value=""  placeholder="Name of service provider" >
                    </div>
                </td>
            </tr>


            <tr id="field_request_comment" class="field service">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Service Provided</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="text" id="service_provided" class='form-control'  name="service_provided" value=""  placeholder="Provided service"  >
                    </div>
                </td>
            </tr>

            <tr id="field_request_comment" class="field service">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Id/Iqama number</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="text" id="id_number" class='form-control'  name="id_number" value=""  placeholder="ID details"  >
                    </div>
                </td>
            </tr>

            <tr id="field_request_comment" class="field service">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Contact number</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="text" id="mobile_number" class='form-control'  name="mobile_number" value=""  placeholder="Contact number" >
                    </div>
                </td>
            </tr>


        </tbody>
    </table>
</div>

<div class="buttonbar pull-right">
    <div class="submit"><button type="submit" id="submit_save" name="submit_save" class="btn waves-effect waves-light btn-rounded btn-success" >Add</button><button type="button" id="submit_cancel" name="submit_cancel" onclick="FORM.cancel()" class="btn waves-effect waves-light btn-rounded btn-danger">Cancel</button></div>
</div>
{{ Form::close() }}
@endsection
@section('pagescript') 
<script>

    $(function () {
        $(".service").hide();
        $(".field_payment").show();
        $(document).off('change', '#customer_id');
        $(document).on('change', '#customer_id', function () {
            $("#request_policy").empty().html('');

            $.ajax({
                url: "{!! route('clientpolicies') !!}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "post",
                data: {'customer_id': $(this).val(), 'selectedoption': '', 'activeFlag': 1}

            }).done(function (data) {
                if (data.status) {
                    $("#request_policy").empty().html(data.optionstring);
                }

            });

        });




        $("#customer_name").autocomplete({
            autoFocus: true,
            minLength: 3,
            source: function (request, response) {
                // Fetch data
                $.ajax({
                    url: '{!! route("seachcustomer",["all"]) !!}',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'post',
                    dataType: "json",
                    data: {
                        search: request.term
                    },
                    success: function (data) {

                        response($.map(data, function (item)
                        {

                            return{
                                label: item.name,
                                value: item.id
                            }
                        }))


                    }

                });
            },
            select: function (event, ui) {
                // Set selection
                $('#customer_name').val(ui.item.label); // display the selected text
                $('#customer_id').val(ui.item.value); // save selected id to input
                $("#customer_id").trigger('change');
                return false;
            },
            response: function (event, ui) {

                $("#customer_id").val('');
            }
        });



        $(document).on('change', "#request_type", function () {
            $(".service").hide();
            $(".field_payment").hide();
            let paymentservice = ["1", "3", "4","9"];
            if ($(this).val() == 12) {
                $(".service").show();
            } else if ($.inArray($(this).val(), paymentservice) !== -1) {
                              $(".field_payment").show();
            }


        });




    });


    $("#form_endorsement_request_create").submit(function (event) {

        if ($("#request_policy").val() != '') {
            $("#submit_save").prop('disabled', true);
            $("#submit_save").hide();
            return true;
        }

        event.preventDefault();

    });



</script>

@endsection