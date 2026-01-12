(function ()
{ 
    $("#super").change(function() {
        if($(this).val() == 'N') {
            $("#manager_id").removeAttr("disabled");
        }
        else {
            $("#manager_id").val("");
            $("#manager_id").change();
            $("#manager_id").attr("disabled", "disabled");
        }
    });
})();