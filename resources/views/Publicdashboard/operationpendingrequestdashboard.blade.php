@extends('layouts.fullwidth' )

@section('content')


<div id="myCarousel" class="carousel slide row" data-bs-ride="carousel" >

    <div class="carousel-inner" >
        <div class="carousel-item active" style='height:1100px;' >
            <div class="row" style="margin:30px 50px">
                <div class="col-md-12" >
                    <table class="table color-table primary-table color-bordered-table" >
                        <tr>
                            <th style="width:100%"><h2>Operation Requests</h2></th>

                        </tr>
                        <tr>
                            <td style="height:100px">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4">
                                        <div class="card">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="social-widget">
                                                        <div class="soc-header box-twitter">Total pending</div>
                                                        <div class="soc-content">
                                                            <div class="col-12 b-r">
                                                                <h3 class="font-medium"><span class="counter"><a>{{$totalpending}}</a></span></h3>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-4">
                                        <div class="card">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="social-widget">
                                                        <div class="soc-header box-twitter">Today opened</div>
                                                        <div class="soc-content">
                                                            <div class="col-12 b-r">
                                                                <h3 class="font-medium"><span class="counter"><a>{{$todaycreated}}</a></span></h3>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-4">
                                        <div class="card">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="social-widget">
                                                        <div class="soc-header box-twitter">Today closed</div>
                                                        <div class="soc-content">
                                                            <div class="col-12 b-r">
                                                                <h3 class="font-medium"><span class="counter"><a>{{$closedtoday}}</a></span></h3>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </td>
                        </tr>

                        <!--                        SPLITING                      -->

                        <tr>
                            <td style="height:100px">
                                <div class="row">
                                    <div class="col-lg-3 col-md-3">
                                        <div class="card">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="social-widget">
                                                        <div class="soc-header box-twitter" style="background: #fb9678">Opened</div>
                                                        <div class="soc-content">
                                                            <div class="col-12 b-r">
                                                                <h3 class="font-medium"><span class="counter"><a>{{$countArray['Open']}}</a></span></h3>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-3">
                                        <div class="card">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="social-widget">
                                                        <div class="soc-header box-twitter" style="background: #fb9678">Under process</div>
                                                        <div class="soc-content">
                                                            <div class="col-12 b-r">
                                                                <h3 class="font-medium"><span class="counter"><a>{{$countArray['Underprocess']}}</a></span></h3>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-3">
                                        <div class="card">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="social-widget">
                                                        <div class="soc-header box-twitter" style="background: #fb9678">Pending with client</div>
                                                        <div class="soc-content">
                                                            <div class="col-12 b-r">
                                                                <h3 class="font-medium"><span class="counter"><a>{{$countArray['Pending with client']}}</a></span></h3>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-3">
                                        <div class="card">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="social-widget">
                                                        <div class="soc-header box-twitter" style="background: #fb9678">Pending with insurer</div>
                                                        <div class="soc-content">
                                                            <div class="col-12 b-r">
                                                                <h3 class="font-medium"><span class="counter"><a>{{$countArray['Pending with insurer']}}</a></span></h3>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </td>
                        </tr>


                    </table>

                </div> 


            </div>








        </div>





    </div>

</div>






















<!------------------------------------------------------------------------------------- OWN EVENENT DEAILS DISPLAY POPUP                                 -->


<!--------------------------------------------------------------------------------------------------------- OWN EVENENT DEAILS DISPLAY POPUP                                 -->








@endsection

@section('customcss')

<!--<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist-init.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css') }}" rel="stylesheet">-->


<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist-init.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/dist/css/pages/easy-pie-chart.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/dist/css/pages/easy-pie-chart.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/dist/css/carousel.css') }}" rel="stylesheet">
<style>
    @media (min-width: 1200px) {
        .container,.container-lg,.container-md,.container-sm,.container-xl {
            max-width: 1898px;
        }

    }



    .ui-widget-header,.ui-state-default, ui-button {
        background:#4AA8E4;
        border: 1px solid #b9cd6d;
        color: #FFFFFF;
        font-weight: bold;
    }


    .bor-graph .ct-series-b .ct-bar, .ct-series-b .ct-line, .ct-series-b .ct-point, .ct-series-b .ct-slice-donut {
        stroke: goldenrod !important;
    }
    .bor-graph .ct-series-a .ct-bar {
        /* Colour of your bars */
        stroke: green !important;
        /* The width of your bars */

    }
    .bor-table th, .table td {
        padding: 1rem;

    }
    .label-success {
        background-color: #00c292;
        color:#fff;
        width:100px;
    }
    .h3-size {
        font-size: 2.5rem;
    }
    #requestdashboard .card{
        height:250px;
    }
    #requestdashboard .social-widget .soc-content div {
        padding: 39px;
    }


</style>
@endsection


@section('customscript')
<!-- slimscrollbar scrollbar JavaScript -->
<script src="{{ asset('elitedesign/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>


<!-- This is data table -->

<script src="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.js') }}"></script>
<script src=" {{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.min.js') }}"></script>

<!--<script src="{{ asset('elitedesign/assets/node_modules/jquery.easy-pie-chart/dist/jquery.easypiechart.min.js') }}"></script>-->
<!--<script src="{{ asset('elitedesign/assets/node_modules/jquery.easy-pie-chart/easy-pie-chart.init.js') }}"></script>-->

<!--<script src="../assets/node_modules/jquery.easy-pie-chart/dist/jquery.easypiechart.min.js"></script>
<script src="../assets/node_modules/jquery.easy-pie-chart/easy-pie-chart.init.js"></script>-->

<script src="{{ asset('elitedesign/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>

<script src="{{ asset('elitedesign/assets/node_modules/Chart.js/Chart.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0"></script>


@endsection



@section('pagescript')
<script>






$(function () {
    $('#myCarousel').carousel({
        interval: 15000,
        wrap: true,

        pause: "false",
        ride: 'carousel'


    })




    //document.body.style.zoom = "55%";
    setInterval(function () {
        reload_page();
    }, 5 * 60000);
});




function reload_page()
{
    window.location.reload(true);
    // window.location.href = $("#nextUrl").val();


}

</script>





@endsection
