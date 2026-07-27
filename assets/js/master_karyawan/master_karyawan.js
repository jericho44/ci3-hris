let m_karyawan ={

    addKaryawan: () => {
        $.ajax({
            url: 'master_karyawan/addKaryawan',
            dataType: 'html',
            beforeSend: function() {
                // Tambahkan loader atau animasi jika diperlukan
            },
            success: function(html) {
                bootbox.dialog({
                    title: 'Tambah Karyawan',
                    message: html,
                    size: 'large',
                    onEscape: true,
                    backdrop: true,
                    buttons: {
                        simpan: {
                            label: 'Simpan',
                            className: 'btn-success',
                            callback: function() {
                                let params = {
                                    nik: $("#nik").val(),
                                    nama: $("#nama").val(),
                                    jabatan: $("#jabatan").val(),
                                    nama_jabatan: $("#jabatan").find("option:selected").attr("nama_jabatan"),
                                    departemen: $("#departemen").val(),
                                    divisi: $("#divisi").val(),
                                    atasan: $("#atasan").val(),
                                    nama_atasan: $("#atasan").find("option:selected").attr("nama_atasan"),
                                    kota: $("#kota").val(),
                                    username: $("#username").val(),
                                    password: $("#password").val(),
                                }

                                // console.log(params);
                                // return false;
                                m_karyawan.exec_addKaryawan(params);
                            }
                        },
                        batal: {
                            label: 'Batal',
                            className: 'btn-danger',
                            callback: function() {
                                
                            }
                        }
                    }
                });
    
                setTimeout(function() {
                    $('.select2').select2({
                        dropdownParent: $('.bootbox-body')
                    });
                    $('.select2').on('select2:open', function () {
                        setTimeout(function () {
                            document.querySelector('.select2-search__field').focus();
                        }, 50); 
                    });
                }, 300);
            }
        });
    },


    exec_addKaryawan: (params) => {

        $.ajax({
            url: 'master_karyawan/exec_addKaryawan',
            data: params,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
            },
            success: function(data) {
                console.log(data)
                toastr.success("Berhasil simpan data");
            },
        });

    },
    

}

$(document).ready(function () {
    $('#tb_karyawan').DataTable({
        lengthChange: false, 
        pageLength: 5, 
        info: false,  
    });
    
});