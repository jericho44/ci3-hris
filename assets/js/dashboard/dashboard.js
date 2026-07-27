let dashboard = {

    logout:(elm, e) =>{

        e.preventDefault()
        let base_url = $(elm).attr("base_url");
        $.ajax({
            url: base_url + 'dashboard/logout',
            type: 'POST',
            dataType: 'JSON',
            success: function(data) {
                window.location.assign(base_url + 'login'); 
            },
          
        });
    },
}