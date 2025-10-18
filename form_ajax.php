<!DOCTYPE html>
<html>
<head>
    <title>Form Input dengan Validasi</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h1>Form Input dengan Validasi</h1>
    <form id="myForm" method="post" action="proses_validasi.php">
        <label for="nama">Nama::</label>
        <input type="text" id="nama" name="nama">
        <span id="nama-error" style="color: red;"></span><br>

        <label for="email">Email::</label>
        <input type="text" id="email" name="email">
        <span id="email-error" style="color: red;"></span><br>

        <label for="password">Password::</label>
        <input type="password" id="password" name="password">
        <span id="password-error" style="color: red;"></span><br>
        
        <input type="submit" value="Submit">
    </form>

    <script>
        $(document).ready(function() {
            $("#myForm").submit(function(event) {
                // Mencegah submit form bawaan
                event.preventDefault(); 
                
                var nama = $("#nama").val();
                var email = $("#email").val();
                var password = $("#password").val(); // Ambil nilai password
                var valid = true;
                
                // 1. Validasi Nama
                if (nama === "") {
                    $("#nama-error").text("Nama harus diisi.");
                    valid = false;
                } else {
                    $("#nama-error").text("");
                }

                // 2. Validasi Email
                if (email === "") {
                    $("#email-error").text("Email harus diisi.");
                    valid = false;
                } else {
                    $("#email-error").text("");
                }

                // 3. Validasi Password (JQuery/Client-Side) - Soal 7.4
                if (password === "") {
                    $("#password-error").text("Password harus diisi.");
                    valid = false;
                } else if (password.length < 8) { // Cek minimal 8 karakter
                    $("#password-error").text("Password minimal 8 karakter.");
                    valid = false;
                } else {
                    $("#password-error").text("");
                }

                // Jika validasi berhasil, kirim data menggunakan AJAX
                if (valid) {
                    $.ajax({
                        type: "POST",
                        url: "proses_validasi.php",
                        data: {
                            nama: nama,
                            email: email,
                            password: password // Sertakan password dalam data
                        },
                        success: function(response) {
                            alert("Data berhasil dikirim (via AJAX)! Respons dari server: " + response);
                            $("#nama").val('');
                            $("#email").val('');
                            $("#password").val('');
                        },
                        error: function(xhr, status, error) {
                            alert("Terjadi kesalahan saat pengiriman data: " + error);
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>