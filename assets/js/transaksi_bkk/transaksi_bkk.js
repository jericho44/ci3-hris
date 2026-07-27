let bkk = {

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
        } else {
            $(elm).append('<i class="fas fa-check" style="color:green;" aria-hidden="true"></i>');
            $(elm).parents('tr').addClass('selected');
        }
    },


    addModules: (elm, e) =>{

        let selected = [];
        $("#tb_modules").find("tbody .selected").each(function(){
            let modules = $(this).attr("id_modules");
            if(modules) {
                selected.push(modules);
            }
        });

        let mod_old = [];
        $("#tb_modules_old").find("tbody tr").each(function(){
            let old = $(this).attr("id_modules");
            if(old) {
                mod_old.push(old);
            }
        });

        if (selected.length  > 0){
            let merged =  selected.concat(mod_old);
            // console.log(merged);
            // return false;
            let params = {
                selected : merged,
                id_user      : $(elm).attr('id_user'),
            }
    
            $.ajax({
                url: 'master_user/addModules',
                data: params,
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

        } else{
            toastr.info("tidak ada modules terpilih")
        }

    },


    simpan: function() {
        var error = 0;

        $.each($('div#active-content').find('input:not([name=keterangan],[name=det_keterangan]), select'), function(k, v) {
            var vl = $(v).val();
            if ( vl === ""|| vl == 0 ) {
                $(v).parent().addClass('has-error');
                error++;
            } else {
                $(v).parent().removeClass('has-error');
            }
        });

        if (error > 0) {
            bootbox.alert('Data belum lengkap.');
        } else {
            bootbox.confirm('Apakah anda yakin ingin menyimpan data ?', function(result) {
                if ( result ) {
                    var data = $.map( $('table.bkk tbody tr'), function(tr) {
                        if ($(tr).find('input.det_jumlah').val() != 0){
                            var _data = {
                                'bank': $(tr).find('input.det_bank').val(),
                                'pjbd': $('select[name=select-pjbd] option:selected').val(),
                                'giro': $(tr).find('input.det_giro').val(),
                                'jumlah': $(tr).find('input.det_jumlah').val(),
                                'keterangan': $(tr).find('input.det_keterangan').val(),
                            };
                            return _data;
                        }
                    });
                    var header = {
                        'tanggal': $('input[name=tgl_start]').val(),
                        'no_bkk': $('input[name=no_bkk]').val(),
                        'nik': $('select[name=select-nik] option:selected').val(),
                        'nama': $('select[name=select-nik] option:selected').data('nama'),
                        'keterangan': $('input[name=keterangan]').val(),
                        'total': $('input[name=total_bkk]').val(),
                    }
                    // console.log(data);
                    // console.log(header);

                    $.ajax({
                        url : 'add_bkk/simpan',
                        data : {
                            'params': data,
                            'header': header
                        },
                        dataType : 'JSON',
                        type : 'POST',
                        beforeSend : function(){
                            message.loadingProses("Proses menyimpan data");
                        },
                        success : function(data){
                            message.closeLoading();
                            if ( data.status == 1 ) {
                                toastr.success("Berhasil simpan data");
                                setTimeout(function(){
                                    window.location.reload(true);
                                }, 2000);
                            } else {
                                bootbox.alert( data.message );
                            };
                        }
                    });
                };
            });
        }
    }, // end - save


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
    
    add_nik: function (elm) {
        var nik = $('select[name=select-nik]').val();
        $('.select-pjbd').select2({
            templateResult: function(option) {
                if ($(option.element).data('nik') !== nik){ 
                    return null;
                  }
          
                  return option.text;
             }
        });
    },

    add_jumlah: function (elm) {
        var tr = $(elm).closest('tr');
        var get_jumlah =  $(elm).find("option:selected").data('jumlah');
        tr.find(".det_jumlah").val(parseInt(get_jumlah)).trigger('change');
        /* tambah total bkk */
        var total = 0;
        var data = $.map( $('table.bkk tbody tr'), function(tr) {
            console.log($(tr).find('input.det_jumlah').val());
            if ($(tr).find('input.det_jumlah').val() != 0){
                    total = parseInt(total) + parseInt($(tr).find('input.det_jumlah').val());
            }
        });
        $('#total_bkk').val(parseInt(total)).trigger('change');
    },

    cekPJBDCreate: () => {
        var pjbd = $('select[name=select-pjbd] option:selected').val();
        var nik = $('select[name=select-pjbd] option:selected').data('nik');
        var periode = $('select[name=select-pjbd] option:selected').data('periode');

        if (!pjbd || pjbd.length === 0 || pjbd == '') {
            bootbox.alert('Belum memilih pjbd.');
        } else {
            bkk.getPJBD(pjbd,nik,periode);
        }
    },

    cekPJBDIndex: (elm) => {
        var pjbd = $(elm).data('pjbd');
        var nik = $(elm).data('nik');
        var periode = $(elm).data('periode');

        if (!pjbd || pjbd.length === 0 || pjbd == '') {
            bootbox.alert('Belum memilih pjbd.');
        } else {
            bkk.getPJBD(pjbd,nik,periode);
        }
    },

    cekPJBDDetail: (elm) => {
        var pjbd = $(elm).data('pjbd');
        var nik = $(elm).data('nik');
        var periode = $(elm).data('periode');
        var url = '../add_bkk/cekPJBD';

        if (!pjbd || pjbd.length === 0 || pjbd == '') {
            bootbox.alert('Belum memilih pjbd.');
        } else {
            bkk.getPJBD(pjbd,nik,periode,url);
        }
    },

    getPJBD: (pjbd,nik,periode, url = 'add_bkk/cekPJBD') => {
        $.ajax({
            url: url,
            data: {
                pjbd : pjbd,
                nik : nik,
                periode : periode,
            },
            type: 'POST',
            dataType: 'html',
            beforeSend: function() {
                // Tambahkan loader atau animasi jika diperlukan
            },
            success: function(html) {
                bootbox.dialog({
                    title: 'Cek PJBD',
                    message: html,
                    size: 'extra-large',
                    onEscape: true,
                    backdrop: true,
                    buttons: {
                        // simpan: {
                        //     label: 'Simpan',
                        //     className: 'btn-success',
                        //     callback: function() {
                        //         let params = {
                        //             nama: $("#nama").val(),
                        //             alamat: $("#alamat").val(),
                        //             username: $("#username").val(),
                        //             password: $("#password").val(),
                        //         }
                        //         user.exec_addUser(params);
                        //     }
                        // },
                        batal: {
                            label: 'Tutup',
                            className: 'btn-danger',
                            callback: function() {
                                
                            }
                        }
                    }
                });
            }
        });
    },

    approve: (elm) => {
          bootbox.confirm({
            message: "Approve pengajuan BKK ?",
            buttons: {
                confirm: {
                    label: "Approve",
                    className: "btn-primary"
                },
                cancel: {
                    label: "Cancel",
                    className: "btn-danger"
                }
            },
            callback: function(result) {
                if (result) {
                    // Jika pengguna mengonfirmasi
                    let params = {     
                        id: $(elm).data("id"),
                    };
                    // Mengirim data ke server
                    $.ajax({
                        url: "approve", // Ubah dengan endpoint yang sesuai
                        type: "POST",
                        data: params,
                        dataType: "json",
                        beforeSend: function() {
                            // showLoading("Sedang memproses ACC, harap tunggu...");
                        },
                        success: function(resp) {
                            toastr.success("Proses berhasil!");
                            // Refresh halaman atau lakukan aksi lain jika diperlukan
                            setTimeout(function() {
                                window.location.reload(true);
                            }, 2000);
                        },
                        error: function() {
                            toastr.error("Terjadi kesalahan saat approve.");
                        }
                    });
                }
            }
        });
      },
}

$(document).ready(function () {
    $('#tb_user').DataTable({
        lengthChange: false, 
        pageLength: 10, 
        info: false,  
    });

    $('.select-nik').select2({
    });

    $('.select-pjbd').select2({
    });


   
});