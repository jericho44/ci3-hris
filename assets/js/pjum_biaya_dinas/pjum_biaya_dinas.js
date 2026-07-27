var pbd = {
  approve: (button) => {
    if($(button).data('acc') != null)
    {
      bootbox.confirm({
        message: "Approve Pengajuan PJBD ?",
        buttons: {
            cancel: {
                label: "cancel",
                className: "btn-danger"
            },
            confirm: {
              label: "Approve",
              className: "btn-primary"
          }
        },
        callback: function(result) {
            if (result) {
                let formData = new FormData();

                    let file = null;
                    let cek = document.getElementById('userfile');
                    
                    if (cek && cek.files.length > 0) {  // Check if any files are selected
                        let files = cek.files;  // Get the FileList object
                        // Loop through all selected files
                        for (let i = 0; i < files.length; i++) {
                            let cekfile = files[i];  // Current file
                            
                            // Check the file size (maximum 500KB)
                            if (cekfile.size > 500 * 1024) {
                                alert("Ukuran file terlalu besar. Maksimal 500KB.");
                                return;
                            }
                            
                            // Validate file extension (allow only pdf, jpg, jpeg, png)
                            var validExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
                            var fileExtension = cekfile.name.split('.').pop().toLowerCase();
                            if (!validExtensions.includes(fileExtension)) {
                                alert("Tipe file tidak valid. Hanya file pdf, JPG, JPEG, atau PNG yang diperbolehkan.");
                                return;  // Stops the execution if file extension is invalid
                            }
                            
                            // Append the valid file to FormData (supporting multiple files)
                            formData.append('userfile[]', cekfile);  // 'userfile[]' allows multiple files in PHP
                        }   
                        
                    }
                formData.append('no_trans', $("#no_trans").val());
                formData.append('acc', $(button).data('acc'));
                formData.append('approve', 'T');
               
                $.ajax({
                    url: "approve", // Ubah dengan endpoint yang sesuai
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    processData: false,  // Jangan memproses data
                    contentType: false,  // Jangan menetapkan Content-Type
                    beforeSend: function() {
                        // showLoading("Sedang memproses ACC, harap tunggu...");
                    },
                    success: function(resp) {
                        toastr.success("Attachment berhasil!");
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
    }
  },
};

  