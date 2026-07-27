let track = {


    showFileExample: (elm ,e) => {

        let file = $(elm).attr("attachment");
        // console.log(file);

        $.ajax({
            url: 'tracking_pengajuan_sewa/showFileExample',
            data : {
                file:file,
            },
            type: 'POST',
            dataType: 'html',
            beforeSend: function() {
                message.loadingProses("sedang menyiapkan file");
            },
            success: function(html) {
                message.closeLoading();
                bootbox.dialog({
                    title: 'File Example',
                    message: html,
                    size: 'large',
                });
            },
            
        });
    },

    showDetailSewa: (elm, e) => {

        let params = {
            nik_atasan : $(elm).attr("nik_atasan"),
            pengajuan_header_id : $(elm).attr("pengajuan_header_id"),
            kode_pengajuan: $(elm).attr("kode_pengajuan"),
            nik : $(elm).attr("nik"),
        }

        $.ajax({
            url: 'tracking_pengajuan_sewa/showDetailSewa',
            data : params,
            type: 'POST',
            dataType: 'html',
            beforeSend: function() {
                // message.loadingProses("sedang menyiapkan file");
            },
            success: function(html) {
                message.closeLoading();
                bootbox.dialog({
                    title: 'Detail Sewa',
                    message: html,
                    size: 'large',
                    // buttons: {
                    //     cancel: {
                    //         label: "Reject",
                    //         className: 'btn-danger',
                    //         callback: function(){
                    //             track.exec_pengajuan_sewa()
                    //         }
                    //     },
                    //     ok: {
                    //         label: "Approve",
                    //         className: 'btn-success',
                    //         callback: function(){
                    //             // console.log('Custom OK clicked');
                    //             track.exec_pengajuan_sewa()
                    //         }
                    //     }
                    // }
                });
            },
            
        });

    },


    // exec_pengajuan_sewa: (elm, e) => {

    //     let status =$(elm).attr("status");
    //     if (status == 'R'){
    //         bootbox.dialog({
    //             title: 'Keterangan',
    //             message: '<input class="form form-control" id="keterangan"></input>',
    //             size: 'large',
    //         })
    //     }
    //     let params = {
    //         kode_pengajuan :$(elm).attr("kode_pengajuan"),
    //         nik_atasan :$(elm).attr("nik_atasan"),
    //         status :$(elm).attr("status"),
    //         keterangan :$("#keterangan").val(),
    //     }

    //     console.log(params)
    //     return false;

    //     $.ajax({
    //         url: 'tracking_pengajuan_sewa/exec_pengajuan_sewa',
    //         data: params,
    //         type: 'POST',
    //         dataType: 'JSON',
    //         beforeSend: function() {
    //             message.loadingProses("Sedang proses simpan");
    //         },
    //         success: function(data) {
    //             message.closeLoading();
    //             if (data.is_valid == true) {
    //                 toastr.success("Berhasil disimpan");
    //                 setTimeout(function(){
    //                     window.location.reload(true);
    //                 }, 3000);
    //             } 
    //         },
    //     });
    // },


    exec_pengajuan_sewa: (elm, e) => {
        let status = $(elm).attr("status");
        
        if (status == 'R') {
            bootbox.hideAll();

            bootbox.dialog({
                title: 'Keterangan',
                message: '<input class="form form-control" id="keterangan" placeholder="Masukkan keterangan..."></input>',
                size: 'small',
                buttons: {
                    cancel: {
                        label: 'Batal',
                        className: 'btn-secondary',
                    },
                    confirm: {
                        label: 'Kirim',
                        className: 'btn-primary',
                        callback: function () {
                            let keterangan = $("#keterangan").val();
    
                            let params = {
                                kode_pengajuan: $(elm).attr("kode_pengajuan"),
                                nik_atasan: $(elm).attr("nik_atasan"),
                                status: $(elm).attr("status"),
                                keterangan: keterangan,
                            };
    
                            // console.log(params);
                            $.ajax({
                                url: 'tracking_pengajuan_sewa/exec_pengajuan_sewa',
                                data: params,
                                type: 'POST',
                                dataType: 'JSON',
                                beforeSend: function() {
                                    message.loadingProses("Sedang proses simpan");
                                },
                                success: function(data) {
                                    message.closeLoading();
                                    if (data.is_valid == true) {
                                        toastr.success("Berhasil disimpan");
                                        setTimeout(function(){
                                            window.location.reload(true);
                                        }, 3000);
                                    } 
                                },
                            });
                        }
                    }
                }
            });
        } else {
            let params = {
                kode_pengajuan: $(elm).attr("kode_pengajuan"),
                nik_atasan: $(elm).attr("nik_atasan"),
                status: $(elm).attr("status"),
                keterangan: null, 
            };
    
            // console.log(params);
            $.ajax({
                url: 'tracking_pengajuan_sewa/exec_pengajuan_sewa',
                data: params,
                type: 'POST',
                dataType: 'JSON',
                beforeSend: function() {
                    message.loadingProses("Sedang proses simpan");
                },
                success: function(data) {
                    message.closeLoading();
                    if (data.is_valid == true) {
                        toastr.success("Berhasil disimpan");
                        setTimeout(function(){
                            window.location.reload(true);
                        }, 3000);
                    } 
                },
            });
        }
    
        return false; 
    },
    

}