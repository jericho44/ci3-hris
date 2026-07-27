let user = {

    showHakAkses: (elm, e) => {

        let params = {
            akses : $(elm).attr('hak_akses'),
            id_user : $(elm).attr('id_user'),
        }

        $.ajax({
            url: 'master_user/showHakAkses',
            data: params,
            type: 'POST',
            dataType: 'html',
            beforeSend: function() {
                message.loadingProses("sedang menyiapkan data");
            },
            success: function(html) {
                message.closeLoading();
                
                bootbox.dialog({ 
                    title: 'Akses Fitur',
                    message: html,
                    size: 'extra-large',
                    onEscape: true,
                    backdrop: true,
                    buttons: {
                        simpan: {
                            label: 'Simpan',
                            className: 'btn-success',
                            callback: function(){
                                user.exec_simpanModule();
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

    selectedModule: (elm, e) => {
        const icon = $(elm).find('i.fas.fa-check');
        
        if (icon.length) {
            icon.remove();
            $(elm).parents('tr').removeClass('selected');
            $(elm).removeClass('pilih');
        } else {
            $(elm).append('<i class="fas fa-check" style="color:white;" aria-hidden="true"></i>');
            $(elm).parents('tr').addClass('selected');
            $(elm).addClass('pilih');
        }
    },

    seacrhMyModule:(elm) => {
        var searchText = $(elm).val().toLowerCase();

        $('#tb_modules_old .selected-module').each(function () {
            var moduleText = $(this).text().toLowerCase();
            if (moduleText.indexOf(searchText) === -1) {
                $(this).hide(); 
            } else {
                $(this).show(); 
            }
        });

        if ($('#tb_modules_old .selected-module:visible').length === 0) {
            $('#tb_modules_old').html('<div class="disabled-selected">Tidak ada modul yang cocok</div>');
        }
    },

    seacrhModule:(elm) => {
        var searchText = $(elm).val().toLowerCase();

        $('#tb_modules .selected-module').each(function () {
            var moduleText = $(this).text().toLowerCase();
            if (moduleText.indexOf(searchText) === -1) {
                $(this).hide(); 
            } else {
                $(this).show(); 
            }
        });

        if ($('#tb_modules_old .selected-module:visible').length === 0) {
            $('#tb_modules_old').html('<div class="disabled-selected">Tidak ada modul yang cocok</div>');
        }
    },

    // addModules: (elm, e) =>{

    //     let selected = [];
    //     $("#tb_modules").find(".pilih").each(function(){
    //         let modules = $(this).attr("id_modules");
    //         if(modules) {
    //             selected.push(modules);
    //         }
    //     });

    //     console.log(selected);
    //     return false;

    //   let mod_old = [];
    //     $("#tb_modules_old").find("tbody tr").each(function(){
    //         let old = $(this).attr("id_modules");
    //         if(old) {
    //             mod_old.push(old);
    //         }
    //     });


        
    //     if (selected.length  > 0){
    //         let merged =  selected.concat(mod_old);
    //         // console.log(merged);
    //         // return false;
    //         let params = {
    //             selected : merged,
    //             id_user      : $(elm).attr('id_user'),
    //         }


            
    
    //         $.ajax({
    //             url: 'master_user/addModules',
    //             data: params,
    //             type: 'POST',
    //             dataType: 'JSON',
    //             beforeSend: function() {
                    
    //             },
    //             success: function(data) {
    //                 if (data.is_valid == true) {
    //                     toastr.success("Berhasil simpan data");
    //                     window.location.reload();
    //                 } else {
    //                     toastr.error("Gagal simpan data");
    //                 }
    //             },
                
    //         });

    //     } else{
    //         toastr.info("tidak ada modules terpilih")
    //     }

    // },

    addModules: function(button, event) {
    
        let userId = button.getAttribute('id_user');
        const selectedModules = document.querySelectorAll('#tb_modules .pilih');
        selectedModules.forEach(function(module) {
            const moduleClone = module.cloneNode(true);
            document.getElementById('tb_modules_old').appendChild(moduleClone);
            module.remove();
        });
    },

    deleteModules: function(button, event) {
    
        const selectedModules = document.querySelectorAll('#tb_modules_old .pilih');

        selectedModules.forEach(function(module) {
           
            const moduleClone = module.cloneNode(true);
            document.getElementById('tb_modules').appendChild(moduleClone);
  
            module.remove();
        });
    },


    exec_simpanModule: (elm, e) => {

        let mod_old = [];
        $("#tb_modules_old").find(".selected-module").each(function(){
            let old = $(this).attr("id_modules");
            if(old) {
                mod_old.push(old);
            }
        });

        console.log(mod_old)

        $.ajax({
            url: 'master_user/addModules',
            data: {
                selected : mod_old,
                id_user  : $(".box-area").attr('id_user'),
            },
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                
            },
            success: function(data) {
                if (data.is_valid == true) {
                    toastr.success("Berhasil simpan data");
                    window.location.reload();
                } else {
                    toastr.error("Gagal simpan data");
                }
            },
            
        });


    },


    addUser: (elm, e)  =>{
        
        $.ajax({
            url: 'master_user/addUser',
            // data: params,
            dataType: 'html',
            beforeSend: function() {
                
            },
            success: function(html) {
                bootbox.dialog({ 
                    title: 'Tambah User',
                    message: html,
                    size: 'large',
                    onEscape: true,
                    backdrop: true,
                    buttons: {
                        simpan: {
                            label: 'Simpan',
                            className: 'btn-success',
                            callback: function(){
                                let params ={
                                    nama        : $("#nama").val(),
                                    nik         : $("#nik").val(),
                                    jabatan     : $("#jabatan").val(),
                                    departemen  : $("#departemen").val(),
                                    id_atasan   : $("#selectInput").attr('data-selected'),
                                    username    : $("#username").val(),
                                    password    : $("#password").val(),
                                }
                                
                                user.exec_addUser(params);

                                // console.log($("#selectInput").attr('data-selected'));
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

    exec_addUser: (data) =>{
        // console.log(data);
        $.ajax({
            url: 'master_user/exec_addUser',
            data: data,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                message.loadingProses("Proses menyimpan data");
            },
            success: function(data) {
                console.log(data);
                message.closeLoading();
                if (data.is_valid == true) {
                    toastr.success("Berhasil simpan data");
                    setTimeout(function(){
                        window.location.reload(true);
                    }, 2000);
                } else {
                    bootbox.alert('<b>ERROR : </b>' + data.error_message);
                }
            },
          
        });
    },

    activeUser: (elm, e, key) => {

        // console.log(key);
        // return false;

        $.ajax({
            url: 'master_user/activeUser',
            data: {
                key : key,
                id_user : $(elm).attr("id_user"),
            },
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                message.loadingProses("Proses menyimpan data");
            },
            success: function(data) {
                console.log(data);
                message.closeLoading();
                if (data.is_valid == true) {
                    toastr.success("Berhasil update user");
                    setTimeout(function(){
                        window.location.reload(true);
                    }, 2000);
                } else {
                    bootbox.alert('<b>ERROR : </b>' + data.error_message);
                }
            },
          
        });

    },


    deleteUser: (elm) => {

        $.ajax({
            url: 'master_user/deleteUser',
            data: {
                id_user : $(elm).attr("id_user"),
            },
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                message.loadingProses("Proses hapus data");
            },
            success: function(data) {
                // console.log(data);
                message.closeLoading();
                if (data.is_valid == true) {
                    toastr.success("Berhasil hapus ");
                    setTimeout(function(){
                        window.location.reload(true);
                    }, 2000);
                } else {
                    bootbox.alert('<b>ERROR : </b>' + data.error_message);
                }
            },
          
        });


    },

    cariModule: function(elm, e) {
        var searchText = $(elm).val().toLowerCase();
        $('#tb_modules tbody .module').each(function() {
            var moduleName = $(this).find('td').text().toLowerCase(); 
            if (moduleName.includes(searchText)) {
                $(this).show(); 
            } else {
                $(this).hide();
            }
        });
    },


    addUsername: (elm,e) =>{

        let html = `
            <input class="form form-control" placeholder="Username" id="username">
            <br>
            <input type="password "class="form form-control" placeholder="Password" id="password">
        `;

        bootbox.dialog({ 
            title: 'Tambah Userlogin',
            message: html,
            size: 'small',
            onEscape: true,
            backdrop: true,
            buttons: {
                simpan: {
                    label: 'Simpan',
                    className: 'btn-success',
                    callback: function(){
                        let params = {
                            username: $("#username").val(),
                            password: $("#password").val(),
                            user_id : $(elm).attr("id_user"),
                        }

                        // console.log(params)
                        // return false;
                        user.exec_addUsername(params);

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

    exec_addUsername: (params) =>{
        $.ajax({
            url: 'master_user/exec_addUsername',
            data: params,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                message.loadingProses("Proses simpan data");
            },
            success: function(data) {
                toastr.success("Username berhasil ditambahkan");
                window.location.reload();
                
            },
        });
    },

    showUserControl: (elm) => {

        let params = {
            user_id : $(elm).attr("id_user"),
        }

        $.ajax({
            url: 'master_user/showUserControl',
            data: params,
            type: 'POST',
            dataType: 'html',
            beforeSend: function() {
                
            },
            success: function(html) {
                
                bootbox.dialog({ 
                    title: 'User Control',
                    message: html,
                    size: 'large',
                    onEscape: true,
                    backdrop: true,
                    buttons: {
                       
                        batal: {
                            label: 'Tutup',
                            className: 'btn-danger',
                            callback: function(){
                                
                            }
                        }
                    }
                });

                $("#table_uc").attr("user_id", params.user_id);


                setTimeout(function() {
                    $('.select-module').select2({
                        dropdownParent: $('.bootbox-body')
                    });
                    $('.select-module').on('select-module:open', function () {
                        setTimeout(function () {
                            document.querySelector('.select-module-search__field').focus();
                        }, 50); 
                    });
                }, 300);
            },
            
        });
    },


    changeUserControl:(elm) => {
        let params = {
            user_id : $("#table_uc").attr("user_id"),
            key : $(elm).attr("key"),
            controller_id : $(elm).attr("controller_id"),
            checked: $(elm).is(":checked") ? 1 : 0
        }

        // console.log(params);

        $.ajax({
            url: 'master_user/changeUserControl',
            data: params,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                message.loadingProses("Proses ubah data");
            },
            success: function(resp) {
                message.closeLoading();
                toastr.success("Data berhasil diubah");

                // if (data.is_valid == true) {
                //     toastr.success("Berhasil Input Harga Kontrak");
                //     setTimeout(function(){
                //         window.location.reload(true);
                //     }, 3000);
                // } else {
                //     bootbox.alert('<b>ERROR : </b>' + data.error_message);
                // }
            },
            // error: function(xhr, status, error) {
            //     hideLoading();
            //     bootbox.alert('<b>ERROR : </b>' + error);
            // }
        });

    },
    
}

$(document).ready(function () {
    $('#tb_user').DataTable({
        lengthChange: false, 
        pageLength: 10, 
        info: false,  
    });


    $('#toRight').click(function() {
        $('#from option:selected').each(function() {
            $('#to').append($(this).clone());
            $(this).remove();
        });
    });

    // Pindah ke kiri
    $('#toLeft').click(function() {
        $('#to option:selected').each(function() {
            $('#from').append($(this).clone());
            $(this).remove();
        });
    });


    
});
