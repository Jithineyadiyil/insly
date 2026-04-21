declare var nrequire: any
/// <reference path="../directives/jquery.d.ts" />
/// <reference path="../directives/underscore.d.ts" />
/// <reference path="../directives/jqueryui.d.ts" />
class Dashboard {

    defaultSettings: Object = {
       graphdata:'',
       labels :'',
       lineColors :'',
       ykeys:'',
       lineWidth:0,
       fillOpacity: 0.4,
       pointSize: 0

        
    };
    settings: Object;
   monthNames = ["", "Jan", "Feb", "Mar", "Apr", "May", "Jun",
        "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
    ];
    constructor(options) {
        this.settings = $.extend(true, {}, this.defaultSettings, options);
        
    }

 public initialSetting() {
   
    this.salesGraph();
    this.sendReminderNotification();
  }



    public salesGraph(){
               //lineColors: ['#a5d9c7'],
                var _that= this;
        "use strict";
        Morris.Area({
            element: 'leadsgraph',
            data: _that.settings.graphdata,            
            lineColors: _that.settings.lineColors,
            xkey: 'y',
            ykeys: _that.settings.ykeys,
            parseTime: false,
            xLabelFormat: function (x) {
                var index = parseInt(x.src.y);
               
                return _that.monthNames[index];
            },
            xLabels: "month",
            labels: _that.settings.labels,
            pointSize: _that.settings.pointSize,
            lineWidth: _that.settings.lineWidth,
            fillOpacity: _that.settings.fillOpacity,
            resize: true,
            behaveLikeLine: true,
            gridLineColor: '#e0e0e0',
            hideHover: 'auto',
            smooth: false,
            pointStrokeColors:['#b4becb', '#009efb']
        });
   
   
   //Count column graphs
   let sparklineLogin = function () {
  
        $('#sparklinedash').sparkline([0, 5, 6, 10, 9, 12, 4, 9], {
            type: 'bar'
            , height: '30'
            , barWidth: '4'
            , resize: true
            , barSpacing: '5'
            , barColor: '#4caf50'
        });
        $('#sparklinedash2').sparkline([0, 5, 6, 10, 9, 12, 4, 9], {
            type: 'bar'
            , height: '30'
            , barWidth: '4'
            , resize: true
            , barSpacing: '5'
            , barColor: '#9675ce'
        });
        $('#sparklinedash3').sparkline([0, 5, 6, 10, 9, 12, 4, 9], {
            type: 'bar'
            , height: '30'
            , barWidth: '4'
            , resize: true
            , barSpacing: '5'
            , barColor: '#03a9f3'
        });
        $('#sparklinedash4').sparkline([0, 5, 6, 10, 9, 12, 4, 9], {
            type: 'bar'
            , height: '30'
            , barWidth: '4'
            , resize: true
            , barSpacing: '5'
            , barColor: '#f96262'
        });
    }
    var sparkResize;
    $(window).resize(function (e) {
        clearTimeout(sparkResize);
        sparkResize = setTimeout(sparklineLogin, 500);
    });
    sparklineLogin(); 
}

public sendReminderNotification() {
    let _that = this;
    $(document).off('click', '.dpib_brokingslip_sendmail');
    $(document).on('click', '.dpib_brokingslip_sendmail', function() {
      let title = $(this).attr('data-title');

      $.ajax({
        url: $(this).attr('openUrl'),
        type: "GET"

      }).done(function(data) {
        $("#db_brokenslip_send_popup").remove();
        $('body').append('<div id="db_brokenslip_send_popup" title="' + title + '" style="display:none" >' + data.content + '</div>');
        var dialogElement = $("#db_brokenslip_send_popup");
        dialogElement.dialog({
          width: 900,          
          modal: true,
          buttons: {
            "Send": {
              class: "btn waves-effect waves-light btn-rounded btn-success",
              text:'Send',
              click: function() {
                // dialogElement.dialog('close');
                //   dialogElement.remove();  

                var isValid = true;
                var errorMessage = "";
                var i = 0;
                $("#form_reminder_sendmail .required:visible").each(function() {
                  if ($(this).val() == '' || $(this).val() == null) {
                    isValid = false;
                    $(this).addClass('error');
                    if (i == 0) {
                      errorMessage += "<b>The following errors occurred while validating data:" + "</b><br/>";
                      i++;
                    }
                    errorMessage += "<b>" + $(this).attr('error-message') + "</b><br/>"

                  } else if ($(this).attr('type') == 'email' && (/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/.test($(this).val()) == false)) {
                    isValid = false;
                    $(this).addClass('error');
                    if (i == 0) {
                      errorMessage += "<b>The following errors occurred while validating data:" + "</b><br/>";
                      i++;
                    }
                    errorMessage += "<b>Please enter valid email address</b><br/>"
                  } else {
                    $(this).removeClass('error');
                  }
                });


                if (isValid) {
                  $("form#form_reminder_sendmail").submit();
                } else {
                  DIB.alert(errorMessage, 'Error!!!!');
                }
              }
            },

          }
        });


        DIB.centerDialog();
      });

      DIB.centerDialog();
    });

  }
}