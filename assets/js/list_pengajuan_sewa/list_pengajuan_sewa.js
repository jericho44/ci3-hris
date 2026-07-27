let lps = {

    filterData: () => {
        
        let params = {
            startdate : $("#startdate").val(),
            enddate : $("#enddate").val(),
            jenis : $("#jenis").val(),
        }

        $.ajax({
            url: 'list_pengajuan_sewa/filterData',
            data: params,
            type: 'POST',
            dataType: 'html',
            beforeSend: function() {
                message.loadingProses("Proses menyimpan data");
            },
            success: function(data) {
                message.closeLoading(); 
                $(".table-area").html(data)
            },
           
        });
    }

}