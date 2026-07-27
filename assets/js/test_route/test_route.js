let tr = {
    
    uploadMultiple: (elm, e) => {
        e.preventDefault(); 
        const files = $("#files")[0].files;
    
        const fileData = $.map(files, function (file) {
            return {
                name: file.name,           
                size: file.size,           
                type: file.type,         
                lastModified: file.lastModified 
            };
        });
    
        if (fileData.length >= 2) {
            let params = {
                attachment1: fileData[0], 
                attachment2: fileData[1] 
            };
    
            console.log("Params:", JSON.stringify(params, null, 2));
    
           $.ajax({
               url: 'test_route/uploadMultiple',
               data: params,
               type: 'POST',
               dataType: 'JSON',
              
               success: function(data) {
                   
               },
               
           });
        }
    }
}