/// <reference path="../directives/jquery.d.ts" />
/// <reference path="../directives/underscore.d.ts" />
/// <reference path="../directives/jqueryui.d.ts" />
class FgTeamSettings {

    defaultSettings: Object = {
        parent: '',
        template: '#teamSettingPageTemplate',
        savepath:'',
        teamImage:'',
        uploadPath:''
    };
    settings: Object;
    constructor(options) {
        this.settings = $.extend(true, {}, this.defaultSettings, options);
        this.bindData();
    }

    public bindData() {
        let _that = this;
        let htmlData = this.generateHtml(_that.settings.template, {
                  existingDatas:{teamelementPlaceholderPic:_that.settings.teamImage,teamelementPlaceholderPath:_that.settings.uploadPath                   
                  }});
        $(_that.settings.parent).html(htmlData);
        //upload plugin init
        FgFileUpload.init($('#image-uploader'), teamPlaceholderImgOptions);
        //dirty field init
        FgDirtyFields.init(teamSettingPageSelector, {
                saveChangeSelector: "#save_changes, #save_bac", setInitialHtml: false, discardChangesCallback: function() { 
                FgTeamSetting.bindData();
                FgTeamSidebar.handleSidebarMenu();                }
            });
        
        $("body").off('click', "#triggerTeamPlaceholderUpload");
        $("body").on('click', "#triggerTeamPlaceholderUpload", function(e) {
            e.stopImmediatePropagation();
            e.stopPropagation();
            if (e.target === this) {
                $('#image-uploader').trigger('click');
            }
        });
        //remove uploaded image
        $(document).off('click', '.fg-del-close');
        $(document).on('click', '.fg-del-close', function() {
            var rowId = $(".imagefield-req").val();
            $(this).parents().children(".imagefield-req").val("");
            if ($(this).parents().children(".imagefield-file").length > 0) {
                $(this).parents().children(".imagefield-file").val("");
            }
            $(this).parent().parent().remove();
            FgDirtyFields.updateFormState();
            return false;
        });
        
        //save action
        $(document).off('click', '#save_changes');
        $(document).on('click', '#save_changes', function() {
            var objectGraph = FgInternalParseFormField.fieldParse();                
                stringifyData = JSON.stringify(objectGraph); 
                FgInternal.pageLoaderOverlayStart();               
              $.ajax({
                method: 'post',
                url: _that.settings.savepath, 
                data: {saveData: stringifyData,  teamId :teamId},               
                success: function (data, status, object) {
                    if (data.status) {
                          _that.reRenderData();                         
                       FgInternal.showToastr(data.flash);  
                    }
                    
                }
                
            }); 

            return false;
        });
        
          
        

    }


    public generateHtml(templateId, dataJson) {
        var template = $(templateId).html();
        var htmlFinal = _.template(template, dataJson);
        return htmlFinal;
    }

    //set placeholder thumbnail
    public setThumbnail(uploadObj, data, settings) {
        // add new image preview
        var rowId = data.fileid;
        var tempUrl = '/uploads/temp/';
        let _that = this;
        if (rowId) {
            var icon = "<img class='fg-thumb' src='" + tempUrl + data.formData.title + "'/>";
            $('#' + rowId).find('.fg-thumb-wrapper').html(icon);
            $('#' + rowId).parents().children('.imagefield-req').val(data.formData.title);
            $('#' + rowId).parents().children('.imagefield-file').val(data.files[0].name);
            FgDirtyFields.updateFormState();

        }
        return false;
    };

    //handling place holder image
    public removePreviousImg(uploadObj, data, settings) {
        //remove previous image in case of drag images
        if ($(teamPlaceholderImgOptions.dropZoneElement).find('.fg-dev-dropzone-preview').length > 0) {
            $(teamPlaceholderImgOptions.dropZoneElement).find('.fg-dev-dropzone-preview').remove();
        }
        let _that=this;         
        
              
      
    };
    
    public reRenderData() {
        let _that = this;
             $.ajax({
                method: 'post',
                url: _that.settings.detailCollectPath,                
                success: function (response, status, object) {
                    if (response.success) {                                            
                         $.fn.dirtyFields.markContainerFieldsClean($("#"+teamSettingPageSelector));
                         _that.settings.teamImage = response.data.teamImage;
                         _that.bindData();
                         FgInternal.pageLoaderOverlayStop();                         
                         Layout.fixContentHeight(); 
                         
                    }
                    
                }
                
            }); 
    }
    
    


}