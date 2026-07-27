let route ={

    addModules: ()=> {
        $.ajax({
            url: 'master_route/addModules',
            dataType: 'html',
            success: function(html) {
                bootbox.dialog({ 
                    title: 'Tambah Modules',
                    message: html,
                    size: 'medium',
                    onEscape: true,
                    backdrop: true,
                    buttons: {
                        simpan: {
                            label: 'Simpan',
                            className: 'btn-success',
                            callback: function(){
                                let params ={
                                    modules_name : $("#modules_name").val(),
                                    controller_name : $("#controller_name").val(),
                                    modules_type: $("#modules_type").val(),
                                }
                                route.exec_add_module(params)
                            }
                        },
                        batal: {
                            label: 'Batal',
                            className: 'btn-danger',
                            callback: function(){
                                
                            }
                        }
                    }
                });
            },
            
        });
    },

    exec_add_module: (params) => {

        $.ajax({
            url: 'master_route/exec_add_module',
            data: params ,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                message.loadingProses("Proses simpan data");
            },
            success: function(data) {
                console.log(data);
                message.closeLoading();
                if (data.is_valid == true) {
                    toastr.success("Berhasil simpan route");
                    setTimeout(function(){
                        window.location.reload(true);
                    }, 2000);
                } else {
                    bootbox.alert('<b>ERROR : </b>' + data.message);
                }
            },
           
        });

    }
}