let login = {
    module: () => {
        return "login";
    },
    checkDataLogin: (elm, e) => {
        e.preventDefault(); // Prevent default form submission
        elm.disabled = true; // Disable the button

        let username = $("#username").val();
        let password = $("#password").val();

        $.ajax({
            type: "POST",
            dataType: "json",
            data: {
                username: username,
                password: password,
            },
            url: "login/ChekDataLogin",
            beforeSend: function () {
                message.loadingProses("Proses Login");
            },
            error: function () {
                toastr.error("gagal");
                message.closeLoading();
            },
            success: function (resp) {
                if (resp == 1) {
                    toastr.success("Login Berhasil");
                    setTimeout(function () {
                        window.location.assign("dashboard");
                    }, 3000);
                    message.closeLoading();
                } else {
                    toastr.error("Data Tidak Valid");
                    message.closeLoading();
                    elm.disabled = false; 
                }
                // console.log(resp);
            },
        });
    },
};


document.addEventListener('keydown', function(event) {
    if (event.key === 'Enter') {
        const button = document.getElementById('btn-login');
        if (button && !button.disabled) {
            event.preventDefault(); 
            login.checkDataLogin(button, event); 
            button.disabled = true;

            setTimeout(() => {
                button.disabled = false; 
            }, 1000);
        }
    }
    
});






    




