$(function(){
    $('#btnIniciarSesion').click(function(e) {
        e.preventDefault();

        let correo = $('#correo').val().trim();
        let password = $('#password').val().trim();

        if(correo === '' || password === ''){
            alert('Por favor rellena todos los datos');
        }
        // else {
        //     alert(' Login exitoso. Bienvenido: ' + correo);
        // }

        $.ajax({
            url: 'login.php',
            type: 'POST',
            dataType: 'json',
            data: { email: correo, password: password },
            success: function(response) {
                if(response.Result == 1){
                    alert(response.Message + '\nBienvenido: ' + response.Nombre);
  
                } else {
                    alert(response.Message);
                }
            },
            error: function() {
                alert('Error en la conexión con el servidor.');
            }
        });
    });
});