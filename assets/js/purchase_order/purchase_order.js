let po = {
    
    addRow : (elm, e) => {
        e.preventDefault();
      
        let tableBody = elm.closest('table').querySelector('tbody');
        
        let optionsHTML = elm.closest('table').querySelector('select').innerHTML;
      
        let newRow = document.createElement('tr');

        newRow.innerHTML = `
            <td>
                <select class="select-barang form form-select form-select-sm" style="width: 100%"; onchange="po.getGarga(this, event)">
                    ${optionsHTML}
                </select>
            </td>
            <td><input type="text" style="font-size: 12px;" class="form form-control" onchange="po.getJumlahTotal(this, event)"></td>
            <td><input type="text" style="font-size: 12px;" class="form form-control"></td>
            <td><input type="text" style="font-size: 12px;" class="form form-control"></td>
            <td style="text-align:center">
                <button class="btn btn-sm btn-danger" onclick="po.removeRow(this, event)">Hapus Row</button>
            </td>
        `;

        // Tambahkan baris baru ke tbody
        tableBody.appendChild(newRow);
        $('.select-barang').select2();
    },

    removeRow: (elm, e) => {
        e.preventDefault();
        let row = elm.closest('tr');
        row.remove();

        po.getTotalKeseluruhan();
    },

    getGarga: (elm, e) => {
        $(elm).parents("tr").each(function(){
            $(this).find('input').val(0);
            po.getTotalKeseluruhan();
        })
        let harga = $(elm).find('option:selected').attr("harga");
        let rupiah = formatRupiah(harga);
        $(elm).parents('tr').find('td:eq(2)').find('input').val(rupiah);
        $(elm).parents('tr').find('td:eq(1)').find('input').attr('harga_real', harga);
    },

    getJumlahTotal: (elm, e) => {
        let harga = parseFloat($(elm).attr("harga_real")) || 0; 
        let qty = parseFloat($(elm).val()) || 0; 
        let total = harga * qty;
    
        $(elm).parents('tr').find('td:eq(3)').find('input').val(formatRupiah(total));
        $(elm).parents('tr').find('td:eq(3)').find('input').attr('total', total);

        po.getTotalKeseluruhan();
        
    },

    getTotalKeseluruhan: () => {
        let totalKeseluruhan = 0; 
    
        $("#tb_barang").find("tbody tr").each(function () {
            let totalPerRow = parseFloat($(this).find("td:eq(3)").find("input").attr('total')) || 0; 
            totalKeseluruhan += totalPerRow; 
        });

        $("#grand_total").val(formatRupiah(totalKeseluruhan));
        $("#grand_total").attr('grand_total', totalKeseluruhan);
    },

    simpanData: (elm, e) => {
        bootbox.confirm('Apakah data sudah valid?', function(result){

            let params_header = {
                no_po : $("#nopo").val(),
                supplier : $("#supplier").val(),
                due_date : $("#due_date").val(),
                total : $("#grand_total").attr("grand_total"),
            }

            let params_detail = [];
            $("#tb_barang").find("tbody tr").each(function () {
                let barang = {
                    item_id : $(this).find("td:eq(0)").find("option:selected").val(),
                    item_qty : $(this).find("td:eq(1)").find("input").val(),
                    item_price : $(this).find("td:eq(1)").find("input").attr('harga_real'),
                    item_total : $(this).find("td:eq(4)").find("input").attr("total"),
                }
                params_detail.push(barang);
            });

            let params = {
                header : params_header,
                detail : params_detail,
            }

            $.ajax({
                url: 'purchase_order/simpanData',
                data: params,
                type: 'POST',
                dataType: 'JSON',
                beforeSend: function() {

                },
                success: function(data) {
                    toastr.success("Berhasil disimpan");
                },
             
            });
        });
    },
    
    
}

function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(number);
}

$(document).ready(function() {
    $('.select-supplier').select2();
    $('.select-barang').select2();
});