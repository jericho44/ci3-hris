let pu = {

    changePhoto: (elm, e) => {
        e.preventDefault()
		var uploader = $('<input type="file" id="fileInput" accept="*" />');
		uploader.click();
		uploader.on("change", function () {
		var reader = new FileReader();
		reader.onload = function (event) {
			var files = $(uploader).get(0).files[0];
            
			filename = files.name;
			var data_from_file = filename.split("."); //pecah nama file dan format
			var type_file = $.trim(data_from_file[data_from_file.length - 1]); // get format file
			if (type_file.toUpperCase().trim() == "JPG" || type_file.toUpperCase().trim() == "PNG" ||  type_file.toUpperCase().trim() == "JPEG") {
                var data = event.target.result; // get base64
                // console.log(data);
                
                // $("#upload").html("<a id='getFileUpload'>"+ filename+ "</a>")
                // $("#namafile").text(filename); // ganti nama
                // $("#getFileUpload").attr("href", data);
                
                let filedata = data.split(";");

                $('#upload').attr('src', data);
                $("#getFileUpload").attr("doc_type", filedata[0]);
                $("#getFileUpload").attr("doc_encrypt", filedata[1]);

            } else {

                toastr.info('Gagal, Photo file format ".PNG dan .JPG"');

                // $("#getFileUpload").removeAttr("href");
                // $("#getFileUpload").removeAttr("extensions");
                // $("#getFileUpload").removeAttr("namefile");
                // $("#namafile").text("");

                return false;
                }
            };

		    reader.readAsDataURL(uploader[0].files[0]);
		});
    },

    editUserData: (elm, e) =>{

        let params = {
            nama : $("#nama").val(),
            alamat : $("#alamat").val(),
            gender : $("#gender").val(),
            username : $("#username").val(),
            doc_type : $("#getFileUpload").attr("doc_type"),
            doc_encrypt : $("#getFileUpload").attr("doc_encrypt"),
        }

        // console.log(params)

        $.ajax({
            url: 'profile_user/editUserData',
            data: params,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                message.loadingProses("Sedang proses simpan, harap tunggu ......");
            },
            success: function(data) {
                message.closeLoading();
                if (data.is_valid == true) {
                    toastr.success("Berhasil simpan data");
                    setTimeout(function(){
                        window.location.reload(true);
                    }, 3000);
                } else {
                    bootbox.alert('<b>ERROR : </b>' + data.error_message);
                }
            },
            
        });

    },
}