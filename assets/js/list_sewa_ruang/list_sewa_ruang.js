let list = {
    showDetailSewa: (elm, e) => {

        let params = {
            tanggal : $(elm).attr("data-tanggal"),
        }

        // console.log(params);
        
        $.ajax({
            url: 'list_sewa_ruang/getDataSewa',
            data: params,
            type: 'POST',
            dataType: 'html',
            beforeSend: function() {
                message.loadingProses("Sedang load view, harap tunggu ......");
            },
            success: function(html) {
                message.closeLoading();

                let dialog = bootbox.dialog({
                    title: 'Kegiatan pada tanggal ' + params.tanggal ,
                    message: html,
                    size: 'large',
                    buttons: {
                        pk: {
                            label: "Tutup",
                            className: 'btn-primary',
                            callback: function(){
                                // console.log('Custom cancel clicked');
                            }
                        },
                       
                    }
                });

            },
          
        });
    },

}