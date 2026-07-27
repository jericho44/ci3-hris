let rekap ={

    previewPdf: () => {
       let params = {
            startdate: $("#startdate").val(),
            enddate: $("#enddate").val(),
            item: $("#check_item").is(":checked") ? 1 : $("#item").val(),
            user: $("#check_user").is(":checked") ? 1 : $("#user").val(),
        };
        // console.log(params)

        // Validasi kosong
        if (!params.item || !params.user) {
            toastr.warning("Form belum lengkap!");
            return;
        }


        $.ajax({
            url: 'rekap_reservasi/previewPdf',
            data: params,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                message.loadingProses("Proses generate pdf");
            },
            success: function(data) {
            //     message.closeLoading();
            //    $("#framepdf").attr("src", 'data:application/pdf;base64,' + data.pdf_base64)

                message.closeLoading();
                if (data && data.pdf_base64) {
                    $("#framepdf").attr("src", 'data:application/pdf;base64,' + data.pdf_base64);
                    toastr.success("PDF berhasil digenerate!");
                } else {
                    toastr.error("Gagal generate PDF. Data kosong.");
                }
            },
            
        });
    },

    configForm: (elm) => {
        const $area = $(elm).closest(".select-area");
        if ($(elm).is("select")) {
            if ($(elm).val()) {
                $area.find('input[type="checkbox"]').prop("checked", false);
            }
        } else if ($(elm).is(":checkbox")) {
            if ($(elm).is(":checked")) {
                $area.find(".select2").val(null).trigger("change");
            }
        }
    },
}